package model

import "time"

// DeviceToken menyimpan token FCM perangkat milik pengguna.
type DeviceToken struct {
	ID        uint   `gorm:"primaryKey"`
	UserID    uint   `gorm:"index;not null"`
	Token     string `gorm:"uniqueIndex;size:255;not null"`
	Platform  string `gorm:"size:20"`
	CreatedAt time.Time
	UpdatedAt time.Time
}

// TableName mengikuti konvensi Laravel/GORM.
func (DeviceToken) TableName() string { return "device_tokens" }
