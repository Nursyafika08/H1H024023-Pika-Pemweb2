// Tugas 1: formulir tambah + pesan validasi server
import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { simpanMahasiswa } from '../api/layananMahasiswa'

const kolom = [
  ['program_studi_id', 'ID Program Studi', 'number'],
  ['nim', 'NIM', 'text'],
  ['nama', 'Nama', 'text'],
  ['email', 'Email', 'email'],
  ['angkatan', 'Angkatan', 'number'],
  ['ipk', 'IPK', 'number'],
]
const kolomAngka = ['program_studi_id', 'angkatan', 'ipk']

export default function TambahMahasiswa() {
  const [isian, setIsian] = useState({})
  const [pesanGalat, setPesanGalat] = useState('')
  const [rincian, setRincian] = useState([])
  const [sedangMemuat, setSedangMemuat] = useState(false)
  const navigasi = useNavigate()

  async function tanganiKirim(peristiwa) {
    peristiwa.preventDefault()
    setPesanGalat('')
    setRincian([])
    setSedangMemuat(true)
    const data = {}
    Object.entries(isian).forEach(([kunci, nilai]) => {
      if (nilai !== '') data[kunci] = kolomAngka.includes(kunci) ? Number(nilai) : nilai
    })
    try {
      await simpanMahasiswa(data)
      navigasi('/mahasiswa')
    } catch (galat) {
      const isi = galat.response?.data
      setPesanGalat(isi?.pesan || isi?.message || 'Gagal menyimpan data')
      const daftarGalat = isi?.errors || isi?.galat || isi?.kesalahan || {}
      setRincian(Object.entries(daftarGalat).map(([kunci, nilai]) => {
        const teks = [].concat(nilai)
          .map((n) => (typeof n === 'string' ? n : Object.values(n).join(': ')))
          .join(', ')
        return Array.isArray(daftarGalat) ? teks : `${kunci}: ${teks}`
      }))
    } finally {
      setSedangMemuat(false)
    }
  }

  return (
    <div style={{ maxWidth: 420, margin: '40px auto' }}>
      <h1>Tambah Mahasiswa</h1>
      {pesanGalat && <p style={{ color: 'crimson' }}>{pesanGalat}</p>}
      <ul style={{ color: 'crimson' }}>
        {rincian.map((r) => <li key={r}>{r}</li>)}
      </ul>
      <form onSubmit={tanganiKirim} noValidate>
        {kolom.map(([nama, label, tipe]) => (
          <div key={nama} style={{ marginBottom: 8 }}>
            <label htmlFor={nama}>{label} </label>
            <input id={nama} type={tipe} step={nama === 'ipk' ? '0.01' : undefined}
              value={isian[nama] || ''}
              onChange={(e) => setIsian({ ...isian, [nama]: e.target.value })} />
          </div>
        ))}
        <button type="submit" disabled={sedangMemuat}>
          {sedangMemuat ? 'Menyimpan' : 'Simpan'}
        </button>
      </form>
      <p><Link to="/mahasiswa">Kembali</Link></p>
    </div>
  )
}
