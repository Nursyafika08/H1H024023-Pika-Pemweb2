// Tugas 3: cukup ubah VITE_BACKEND di .env (laravel / fiber)
const daftarBackend = {
  laravel: {
    baseURL: import.meta.env.VITE_API_LARAVEL,
    fieldSandi: 'password',
    bacaMeta: (meta) => ({ current_page: meta.current_page, last_page: meta.last_page }),
  },
  fiber: {
    baseURL: import.meta.env.VITE_API_FIBER,
    fieldSandi: 'kata_sandi',
    bacaMeta: (meta) => ({ current_page: meta.halaman, last_page: meta.total_halaman }),
  },
}

const backend = daftarBackend[import.meta.env.VITE_BACKEND] || daftarBackend.laravel

export default backend
