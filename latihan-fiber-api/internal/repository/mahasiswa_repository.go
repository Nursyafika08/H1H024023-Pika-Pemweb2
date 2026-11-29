package repository

import (
	"latihan-fiber-api/internal/config"
	"latihan-fiber-api/internal/model"
)

type FilterMahasiswa struct {
	Cari                          string
	Angkatan, Halaman, PerHalaman int
}

func Ambil(f FilterMahasiswa) ([]model.Mahasiswa, int64, error) {
	var daftar []model.Mahasiswa
	var total int64
	kueri := config.DB.Model(&model.Mahasiswa{})
	if f.Cari != "" {
		pola := "%" + f.Cari + "%"
		kueri = kueri.Where("nama LIKE ? OR nim LIKE ?", pola, pola)
	}
	if f.Angkatan > 0 {
		kueri = kueri.Where("angkatan = ?", f.Angkatan)
	}
	if err := kueri.Count(&total).Error; err != nil {
		return nil, 0, err
	}
	err := kueri.Preload("ProgramStudi").Order("nama ASC").Limit(f.PerHalaman).Offset((f.Halaman - 1) * f.PerHalaman).Find(&daftar).Error
	return daftar, total, err
}
func AmbilPerId(id uint) (model.Mahasiswa, error) {
	var m model.Mahasiswa
	err := config.DB.Preload("ProgramStudi").First(&m, id).Error
	return m, err
}
func Simpan(m *model.Mahasiswa) error   { return config.DB.Create(m).Error }
func Perbarui(m *model.Mahasiswa) error { return config.DB.Save(m).Error }
func Hapus(m *model.Mahasiswa) error    { return config.DB.Delete(m).Error }


