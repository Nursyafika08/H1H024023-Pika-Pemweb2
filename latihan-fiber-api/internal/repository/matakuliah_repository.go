package repository

import (
	"latihan-fiber-api/internal/config"
	"latihan-fiber-api/internal/model"
)

func Pulihkan(id uint) (int64, error) {
	h := config.DB.Unscoped().Model(&model.Mahasiswa{}).Where("id = ? AND deleted_at IS NOT NULL", id).Update("deleted_at", nil)
	return h.RowsAffected, h.Error
}
func AmbilMatakuliah() ([]model.Matakuliah, error) {
	d := []model.Matakuliah{}
	err := config.DB.Order("kode ASC").Find(&d).Error
	return d, err
}
func AmbilMatakuliahPerId(id uint) (model.Matakuliah, error) {
	var m model.Matakuliah
	err := config.DB.First(&m, id).Error
	return m, err
}
func SimpanMatakuliah(m *model.Matakuliah) error   { return config.DB.Create(m).Error }
func PerbaruiMatakuliah(m *model.Matakuliah) error { return config.DB.Save(m).Error }
func HapusMatakuliah(m *model.Matakuliah) error    { return config.DB.Delete(m).Error }

type RingkasanProgramStudi struct {
	ID              uint   `json:"id"`
	Kode            string `json:"kode"`
	Nama            string `json:"nama"`
	JumlahMahasiswa int64  `json:"jumlah_mahasiswa"`
}

func AmbilProgramStudi() ([]RingkasanProgramStudi, error) {
	d := []RingkasanProgramStudi{}
	err := config.DB.Model(&model.ProgramStudi{}).Select("program_studis.id, program_studis.kode, program_studis.nama, COUNT(mahasiswas.id) AS jumlah_mahasiswa").Joins("LEFT JOIN mahasiswas ON mahasiswas.program_studi_id = program_studis.id AND mahasiswas.deleted_at IS NULL").Group("program_studis.id, program_studis.kode, program_studis.nama").Scan(&d).Error
	return d, err
}
