package model

import "time"

type TokenDaftarHitam struct {
	ID              uint      `gorm:"primaryKey"`
	Token           string    `gorm:"size:512;uniqueIndex"`
	KedaluwarsaPada time.Time
	CreatedAt       time.Time
}