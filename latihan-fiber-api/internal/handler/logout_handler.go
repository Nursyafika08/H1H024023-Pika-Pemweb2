package handler

import (
	"time"

	"github.com/gofiber/fiber/v3"
	"latihan-fiber-api/internal/config"
	"latihan-fiber-api/internal/model"
)

func Logout(c fiber.Ctx) error {
	err := config.DB.Create(&model.TokenDaftarHitam{
		Token:           c.Locals("token").(string),
		KedaluwarsaPada: c.Locals("exp").(time.Time),
	}).Error
	if err != nil {
		return fiber.NewError(fiber.StatusInternalServerError, "Gagal logout")
	}
	return c.JSON(fiber.Map{"sukses": true, "pesan": "Logout berhasil"})
}