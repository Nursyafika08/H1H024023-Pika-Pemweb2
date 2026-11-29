package config

import (
	"fmt"
	"gorm.io/driver/mysql"
	"gorm.io/gorm"
	gormLogger "gorm.io/gorm/logger"
	"log"
)

var DB *gorm.DB

func HubungkanBasisData(k Konfigurasi) {
	dsn := fmt.Sprintf("%s:%s@tcp(%s:%s)/%s?charset=utf8mb4&parseTime=True&loc=Local", k.DbUser, k.DbSandi, k.DbHost, k.DbPort, k.DbNama)
	koneksi, err := gorm.Open(mysql.Open(dsn), &gorm.Config{Logger: gormLogger.Default.LogMode(gormLogger.Info)})
	if err != nil {
		log.Fatal("Gagal terhubung ke basis data: ", err)
	}
	DB = koneksi
	log.Println("Koneksi basis data berhasil")
}
