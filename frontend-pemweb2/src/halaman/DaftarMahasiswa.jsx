import { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import { ambilDaftarMahasiswa, hapusMahasiswa } from '../api/layananMahasiswa'

export default function DaftarMahasiswa() {
  const [daftar, setDaftar] = useState([])
  const [meta, setMeta] = useState(null)
  const [halaman, setHalaman] = useState(1)
  const [cari, setCari] = useState('')
  const [sedangMemuat, setSedangMemuat] = useState(false)
  const [pesanGalat, setPesanGalat] = useState('')
  const [muatUlang, setMuatUlang] = useState(0)

  useEffect(() => {
    let dibatalkan = false
    async function muatData() {
      setSedangMemuat(true)
      setPesanGalat('')
      try {
        const hasil = await ambilDaftarMahasiswa({
          page: halaman,
          halaman: halaman,
          cari: cari,
          per_halaman: 10,
        })
        if (dibatalkan === false) {
          setDaftar(hasil.data || [])
          setMeta(hasil.meta)
        }
      } catch {
        if (dibatalkan === false) setPesanGalat('Gagal memuat data mahasiswa')
      } finally {
        if (dibatalkan === false) setSedangMemuat(false)
      }
    }
    const penunda = setTimeout(muatData, 400)
    return () => {
      dibatalkan = true
      clearTimeout(penunda)
    }
  }, [halaman, cari, muatUlang])

  // Tugas 2: hapus dengan konfirmasi
  async function tanganiHapus(mahasiswa) {
    if (!window.confirm(`Hapus data ${mahasiswa.nama}?`)) return
    try {
      await hapusMahasiswa(mahasiswa.id)
      if (daftar.length === 1 && halaman > 1) setHalaman(halaman - 1)
      else setMuatUlang((n) => n + 1)
    } catch (galat) {
      const data = galat.response?.data
      setPesanGalat(data?.pesan || data?.message || 'Gagal menghapus data')
    }
  }

  return (
    <div style={{ maxWidth: 900, margin: '40px auto' }}>
      <h1>Daftar Mahasiswa</h1>
      <p><Link to="/mahasiswa/tambah">+ Tambah Mahasiswa</Link></p>
      <input type="search" placeholder="Cari nama atau NIM" value={cari}
        onChange={(e) => { setHalaman(1); setCari(e.target.value) }} />
      {sedangMemuat && <p>Memuat data</p>}
      {pesanGalat && <p style={{ color: 'crimson' }}>{pesanGalat}</p>}
      {sedangMemuat === false && daftar.length === 0 && <p>Data tidak ditemukan</p>}
      <table border="1" cellPadding="8" style={{ width: '100%', marginTop: 16 }}>
        <thead>
          <tr><th>NIM</th><th>Nama</th><th>Angkatan</th><th>IPK</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          {daftar.map((mahasiswa) => (
            <tr key={mahasiswa.id}>
              <td>{mahasiswa.nim}</td>
              <td>{mahasiswa.nama}</td>
              <td>{mahasiswa.angkatan}</td>
              <td>{mahasiswa.ipk}</td>
              <td><button onClick={() => tanganiHapus(mahasiswa)}>Hapus</button></td>
            </tr>
          ))}
        </tbody>
      </table>
      {meta && (
        <div style={{ marginTop: 16 }}>
          <button onClick={() => setHalaman(halaman - 1)} disabled={halaman <= 1}>
            Sebelumnya
          </button>
          <span style={{ margin: '0 12px' }}>
            Halaman {meta.current_page} dari {meta.last_page}
          </span>
          <button onClick={() => setHalaman(halaman + 1)}
            disabled={meta.current_page >= meta.last_page}>
            Berikutnya
          </button>
        </div>
      )}
    </div>
  )
}
