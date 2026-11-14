import 'dart:async';

import 'package:firebase_core/firebase_core.dart';
import 'package:firebase_messaging/firebase_messaging.dart';
import 'package:flutter/foundation.dart';

import 'push_service.dart';

/// Handler pesan FCM saat aplikasi di background/terminated.
@pragma('vm:entry-point')
Future<void> firebaseMessagingBackgroundHandler(RemoteMessage message) async {
  await Firebase.initializeApp();
  debugPrint('FCM background: ${message.messageId}');
}

/// Transport push berbasis Firebase Cloud Messaging.
///
/// Android/iOS memakai `google-services.json` / `GoogleService-Info.plist`.
/// Web membutuhkan opsi Firebase + VAPID melalui `--dart-define`:
/// `FIREBASE_API_KEY`, `FIREBASE_APP_ID`, `FIREBASE_MESSAGING_SENDER_ID`,
/// `FIREBASE_PROJECT_ID`, `FIREBASE_VAPID_KEY`.
class FcmPushTransport implements PushTransport {
  FcmPushTransport({FirebaseOptions? options}) : _options = options;

  final FirebaseOptions? _options;
  final _messages = StreamController<PushMessage>.broadcast();
  String? _token;

  static const _vapidKey = String.fromEnvironment('FIREBASE_VAPID_KEY');

  /// Opsi Firebase untuk web dari `--dart-define` (null bila belum diisi).
  static FirebaseOptions? webOptions() {
    const apiKey = String.fromEnvironment('FIREBASE_API_KEY');
    const appId = String.fromEnvironment('FIREBASE_APP_ID');
    const senderId = String.fromEnvironment('FIREBASE_MESSAGING_SENDER_ID');
    const projectId = String.fromEnvironment('FIREBASE_PROJECT_ID');

    if (apiKey.isEmpty || appId.isEmpty || senderId.isEmpty) {
      return null;
    }

    return const FirebaseOptions(
      apiKey: apiKey,
      appId: appId,
      messagingSenderId: senderId,
      projectId: projectId,
    );
  }

  @override
  Future<String?> initialize() async {
    try {
      if (Firebase.apps.isEmpty) {
        final options = _options ?? webOptions();
        if (options != null) {
          await Firebase.initializeApp(options: options);
        } else {
          await Firebase.initializeApp();
        }
      }

      final messaging = FirebaseMessaging.instance;
      await messaging.requestPermission(
        alert: true,
        badge: true,
        sound: true,
      );

      FirebaseMessaging.onBackgroundMessage(
        firebaseMessagingBackgroundHandler,
      );
      FirebaseMessaging.onMessage.listen(_emit);
      FirebaseMessaging.onMessageOpenedApp.listen(_emit);

      _token = await messaging.getToken(
        vapidKey: _vapidKey.isEmpty ? null : _vapidKey,
      );
      messaging.onTokenRefresh.listen((token) => _token = token);
      return _token;
    } catch (error) {
      debugPrint('FCM tidak dapat diinisialisasi: $error');
      return null;
    }
  }

  void _emit(RemoteMessage message) {
    final payload = <String, dynamic>{...message.data};
    payload['title'] ??= message.notification?.title;
    payload['body'] ??= message.notification?.body;
    if ((payload['title'] ?? '').toString().isEmpty &&
        (payload['body'] ?? '').toString().isEmpty) {
      return;
    }
    _messages.add(PushMessage.fromData(payload));
  }

  @override
  Stream<PushMessage> get messages => _messages.stream;

  @override
  Future<void> subscribeToTopic(String topic) async {
    try {
      await FirebaseMessaging.instance.subscribeToTopic(topic);
    } catch (error) {
      debugPrint('Gagal berlangganan topik $topic: $error');
    }
  }
}
