// Command push mengirim notifikasi FCM (HTTP v1) memakai service account
// Firebase, tanpa dependency tambahan.
//
// Contoh:
//
//	go run ./cmd/push -credentials=C:/path/service-account.json \
//	  -token=<device-token> -title="Tagihan SPP" -body="Jatuh tempo 10 November"
package main

import (
	"bytes"
	"context"
	"crypto"
	"crypto/rand"
	"crypto/rsa"
	"crypto/sha256"
	"crypto/x509"
	"encoding/base64"
	"encoding/json"
	"encoding/pem"
	"flag"
	"fmt"
	"io"
	"net/http"
	"net/url"
	"os"
	"strings"
	"time"
)

type serviceAccount struct {
	ProjectID   string `json:"project_id"`
	ClientEmail string `json:"client_email"`
	PrivateKey  string `json:"private_key"`
}

func main() {
	credentials := flag.String("credentials", "", "Path file service account Firebase (JSON)")
	deviceToken := flag.String("token", "", "FCM device token tujuan")
	topic := flag.String("topic", "", "FCM topic tujuan (alternatif token)")
	title := flag.String("title", "E-SPP Sekolah", "Judul notifikasi")
	body := flag.String("body", "", "Isi notifikasi")
	route := flag.String("route", "/tagihan", "Route aplikasi yang dibuka saat notifikasi diketuk")
	channel := flag.String("channel", "espp_spp_reminders", "Android notification channel")
	flag.Parse()

	if *credentials == "" {
		fail("flag -credentials wajib diisi")
	}
	if *deviceToken == "" && *topic == "" {
		fail("isi -token atau -topic")
	}
	if *body == "" {
		fail("flag -body wajib diisi")
	}

	sa, err := loadServiceAccount(*credentials)
	if err != nil {
		fail("gagal membaca service account: %v", err)
	}

	ctx, cancel := context.WithTimeout(context.Background(), 30*time.Second)
	defer cancel()

	accessToken, err := fetchAccessToken(ctx, sa)
	if err != nil {
		fail("gagal mengambil access token: %v", err)
	}

	message := map[string]any{
		"notification": map[string]string{
			"title": *title,
			"body":  *body,
		},
		"data": map[string]string{
			"route": *route,
		},
		"android": map[string]any{
			"priority": "HIGH",
			"notification": map[string]string{
				"channel_id": *channel,
				"sound":      "default",
			},
		},
	}
	if *deviceToken != "" {
		message["token"] = *deviceToken
	} else {
		message["topic"] = *topic
	}

	payload, _ := json.Marshal(map[string]any{"message": message})
	endpoint := fmt.Sprintf("https://fcm.googleapis.com/v1/projects/%s/messages:send", sa.ProjectID)

	req, err := http.NewRequestWithContext(ctx, http.MethodPost, endpoint, bytes.NewReader(payload))
	if err != nil {
		fail("gagal membuat request: %v", err)
	}
	req.Header.Set("Authorization", "Bearer "+accessToken)
	req.Header.Set("Content-Type", "application/json")

	resp, err := http.DefaultClient.Do(req)
	if err != nil {
		fail("gagal mengirim: %v", err)
	}
	defer resp.Body.Close()
	respBody, _ := io.ReadAll(resp.Body)

	if resp.StatusCode >= 300 {
		fail("FCM menolak (%d): %s", resp.StatusCode, strings.TrimSpace(string(respBody)))
	}

	fmt.Printf("OK %d: %s\n", resp.StatusCode, strings.TrimSpace(string(respBody)))
}

func loadServiceAccount(path string) (*serviceAccount, error) {
	raw, err := os.ReadFile(path)
	if err != nil {
		return nil, err
	}

	var sa serviceAccount
	if err := json.Unmarshal(raw, &sa); err != nil {
		return nil, err
	}
	if sa.ProjectID == "" || sa.ClientEmail == "" || sa.PrivateKey == "" {
		return nil, fmt.Errorf("file bukan service account Firebase yang valid")
	}

	return &sa, nil
}

func fetchAccessToken(ctx context.Context, sa *serviceAccount) (string, error) {
	key, err := parsePrivateKey(sa.PrivateKey)
	if err != nil {
		return "", err
	}

	now := time.Now()
	header := map[string]string{"alg": "RS256", "typ": "JWT"}
	claims := map[string]any{
		"iss":   sa.ClientEmail,
		"scope": "https://www.googleapis.com/auth/firebase.messaging",
		"aud":   "https://oauth2.googleapis.com/token",
		"iat":   now.Unix(),
		"exp":   now.Add(time.Hour).Unix(),
	}

	headerJSON, _ := json.Marshal(header)
	claimsJSON, _ := json.Marshal(claims)
	signingInput := base64.RawURLEncoding.EncodeToString(headerJSON) + "." +
		base64.RawURLEncoding.EncodeToString(claimsJSON)

	digest := sha256.Sum256([]byte(signingInput))
	signature, err := rsa.SignPKCS1v15(rand.Reader, key, crypto.SHA256, digest[:])
	if err != nil {
		return "", err
	}
	assertion := signingInput + "." + base64.RawURLEncoding.EncodeToString(signature)

	form := url.Values{}
	form.Set("grant_type", "urn:ietf:params:oauth:grant-type:jwt-bearer")
	form.Set("assertion", assertion)

	req, err := http.NewRequestWithContext(ctx, http.MethodPost,
		"https://oauth2.googleapis.com/token", strings.NewReader(form.Encode()))
	if err != nil {
		return "", err
	}
	req.Header.Set("Content-Type", "application/x-www-form-urlencoded")

	resp, err := http.DefaultClient.Do(req)
	if err != nil {
		return "", err
	}
	defer resp.Body.Close()

	body, _ := io.ReadAll(resp.Body)
	if resp.StatusCode >= 300 {
		return "", fmt.Errorf("oauth ditolak (%d): %s", resp.StatusCode, strings.TrimSpace(string(body)))
	}

	var tokenResp struct {
		AccessToken string `json:"access_token"`
	}
	if err := json.Unmarshal(body, &tokenResp); err != nil {
		return "", err
	}
	if tokenResp.AccessToken == "" {
		return "", fmt.Errorf("access token kosong")
	}

	return tokenResp.AccessToken, nil
}

func parsePrivateKey(pemKey string) (*rsa.PrivateKey, error) {
	block, _ := pem.Decode([]byte(pemKey))
	if block == nil {
		return nil, fmt.Errorf("private key bukan PEM")
	}

	if key, err := x509.ParsePKCS8PrivateKey(block.Bytes); err == nil {
		rsaKey, ok := key.(*rsa.PrivateKey)
		if !ok {
			return nil, fmt.Errorf("private key bukan RSA")
		}
		return rsaKey, nil
	}

	return x509.ParsePKCS1PrivateKey(block.Bytes)
}

func fail(format string, args ...any) {
	fmt.Fprintf(os.Stderr, format+"\n", args...)
	os.Exit(1)
}
