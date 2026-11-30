package handler

import (
	"errors"
	"strconv"

	"github.com/gofiber/fiber/v3"
	"gorm.io/gorm"
	"latihan-fiber-api/internal/model"
	"latihan-fiber-api/internal/repository"
	"latihan-fiber-api/internal/validasi"
)

func DaftarMahasiswa(c fiber.Ctx) error {
	halaman, _ := strconv.Atoi(c.Query("halaman", "1"))
	per, _ := strconv.Atoi(c.Query("per_halaman", "10"))
	angkatan, _ := strconv.Atoi(c.Query("angkatan", "0"))
	if halaman < 1 {
		halaman = 1
	}
	if per < 1 || per > 100 {
		per = 10
	}
	daftar, total, err := repository.Ambil(repository.FilterMahasiswa{Cari: c.Query("cari", ""), Angkatan: angkatan, Halaman: halaman, PerHalaman: per})
	if err != nil {
		return fiber.NewError(500, "Gagal mengambil data")
	}
	totalHalaman := (int(total) + per - 1) / per
	return c.JSON(fiber.Map{"sukses": true, "data": daftar, "meta": fiber.Map{"halaman": halaman, "per_halaman": per, "total": total, "total_halaman": totalHalaman}})
}

func cariMahasiswa(c fiber.Ctx) (model.Mahasiswa, error) {
	id, err := strconv.Atoi(c.Params("id"))
	if err != nil {
		return model.Mahasiswa{}, fiber.NewError(400, "ID harus berupa angka")
	}
	m, err := repository.AmbilPerId(uint(id))
	if errors.Is(err, gorm.ErrRecordNotFound) {
		return m, fiber.NewError(404, "Mahasiswa tidak ditemukan")
	}
	if err != nil {
		return m, fiber.NewError(500, "Gagal mengambil data")
	}
	return m, nil
}

func DetailMahasiswa(c fiber.Ctx) error {
	m, err := cariMahasiswa(c)
	if err != nil {
		return err
	}
	return c.JSON(fiber.Map{"sukses": true, "data": m})
}

func BuatMahasiswa(c fiber.Ctx) error {
	var p PermintaanMahasiswa
	if err := c.Bind().Body(&p); err != nil {
		return fiber.NewError(400, "Format body tidak valid")
	}
	galat := validasi.Periksa(p)
	if galat != nil {
		return c.Status(fiber.StatusUnprocessableEntity).JSON(fiber.Map{
			"sukses": false,
			"pesan":  "Data yang dikirim tidak valid",
			"galat":  galat,
		})
	}
	aktif := true
	if p.Aktif != nil {
		aktif = *p.Aktif
	}
	m := model.Mahasiswa{ProgramStudiID: p.ProgramStudiID, Nim: p.Nim, Nama: p.Nama, Email: p.Email, Angkatan: p.Angkatan, Ipk: p.Ipk, Aktif: aktif}
	if err := repository.Simpan(&m); err != nil {
		return fiber.NewError(422, "Gagal menyimpan data, periksa keunikan NIM dan email")
	}
	return c.Status(201).JSON(fiber.Map{"sukses": true, "pesan": "Data mahasiswa berhasil dibuat", "data": m})
}

func PerbaruiMahasiswa(c fiber.Ctx) error {
	m, err := cariMahasiswa(c)
	if err != nil {
		return err
	}
	var p PermintaanMahasiswa
	if err := c.Bind().Body(&p); err != nil {
		return fiber.NewError(400, "Format body tidak valid")
	}
	if p.Nama != "" {
		m.Nama = p.Nama
	}
	if p.Email != "" {
		m.Email = p.Email
	}
	if p.Angkatan > 0 {
		m.Angkatan = p.Angkatan
	}
	if p.Ipk > 0 {
		m.Ipk = p.Ipk
	}
	if p.ProgramStudiID > 0 {
		m.ProgramStudiID = p.ProgramStudiID
		m.ProgramStudi = nil
	}
	if p.Aktif != nil {
		m.Aktif = *p.Aktif
	}
	if err := repository.Perbarui(&m); err != nil {
		return fiber.NewError(422, "Gagal memperbarui data")
	}
	return c.JSON(fiber.Map{"sukses": true, "pesan": "Data mahasiswa berhasil diperbarui", "data": m})
}

func HapusMahasiswa(c fiber.Ctx) error {
	m, err := cariMahasiswa(c)
	if err != nil {
		return err
	}
	if err := repository.Hapus(&m); err != nil {
		return fiber.NewError(500, "Gagal menghapus data")
	}
	return c.JSON(fiber.Map{"sukses": true, "pesan": "Data mahasiswa berhasil dihapus"})
}