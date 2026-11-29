package handler

import (
	"github.com/gofiber/fiber/v3"
	"latihan-fiber-api/internal/model"
	"latihan-fiber-api/internal/repository"
	"strconv"
)

func PulihkanMahasiswa(c fiber.Ctx) error {
	id, err := strconv.Atoi(c.Params("id"))
	if err != nil {
		return fiber.NewError(400, "ID harus berupa angka")
	}
	n, err := repository.Pulihkan(uint(id))
	if err != nil {
		return fiber.NewError(500, "Gagal memulihkan data")
	}
	if n == 0 {
		return fiber.NewError(404, "Data terhapus tidak ditemukan")
	}
	return c.JSON(fiber.Map{"sukses": true, "pesan": "Data mahasiswa berhasil dipulihkan"})
}
func cariMatakuliah(c fiber.Ctx) (model.Matakuliah, error) {
	id, err := strconv.Atoi(c.Params("id"))
	if err != nil {
		return model.Matakuliah{}, fiber.NewError(400, "ID harus berupa angka")
	}
	m, err := repository.AmbilMatakuliahPerId(uint(id))
	if err != nil {
		return m, fiber.NewError(404, "Matakuliah tidak ditemukan")
	}
	return m, nil
}
func DaftarMatakuliah(c fiber.Ctx) error {
	d, err := repository.AmbilMatakuliah()
	if err != nil {
		return fiber.NewError(500, "Gagal mengambil data")
	}
	return c.JSON(fiber.Map{"sukses": true, "data": d})
}
func DetailMatakuliah(c fiber.Ctx) error {
	m, err := cariMatakuliah(c)
	if err != nil {
		return err
	}
	return c.JSON(fiber.Map{"sukses": true, "data": m})
}
func BuatMatakuliah(c fiber.Ctx) error {
	var m model.Matakuliah
	if err := c.Bind().Body(&m); err != nil {
		return fiber.NewError(400, "Format body tidak valid")
	}
	m.ID = 0
	if err := repository.SimpanMatakuliah(&m); err != nil {
		return fiber.NewError(422, "Gagal menyimpan data, periksa keunikan kode")
	}
	return c.Status(201).JSON(fiber.Map{"sukses": true, "data": m})
}
func PerbaruiMatakuliah(c fiber.Ctx) error {
	m, err := cariMatakuliah(c)
	if err != nil {
		return err
	}
	id := m.ID
	if err := c.Bind().Body(&m); err != nil {
		return fiber.NewError(400, "Format body tidak valid")
	}
	m.ID = id
	if err := repository.PerbaruiMatakuliah(&m); err != nil {
		return fiber.NewError(422, "Gagal memperbarui data")
	}
	return c.JSON(fiber.Map{"sukses": true, "data": m})
}
func HapusMatakuliah(c fiber.Ctx) error {
	m, err := cariMatakuliah(c)
	if err != nil {
		return err
	}
	if err := repository.HapusMatakuliah(&m); err != nil {
		return fiber.NewError(500, "Gagal menghapus data")
	}
	return c.JSON(fiber.Map{"sukses": true, "pesan": "Data matakuliah berhasil dihapus"})
}
func DaftarProgramStudi(c fiber.Ctx) error {
	d, err := repository.AmbilProgramStudi()
	if err != nil {
		return fiber.NewError(500, "Gagal mengambil data")
	}
	return c.JSON(fiber.Map{"sukses": true, "data": d})
}
