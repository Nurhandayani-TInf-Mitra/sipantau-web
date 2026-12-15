<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman utama dan autentikasi
$routes->get('/', 'Home::index');
$routes->get('/login', 'Login::index');
$routes->post('/login/authenticate', 'Login::authenticate');
$routes->get('/logout', 'Login::logout');


// ==========================================
// ROLE ORANG TUA
// ==========================================

$routes->get('/orang-tua/dashboard', 'OrangTua::dashboard');
$routes->get('/orang-tua/profil', 'OrangTua::profil');
$routes->get('/orang-tua/tugas', 'OrangTua::tugas');
$routes->get('/orang-tua/nilai', 'OrangTua::nilai');
$routes->get('/orang-tua/nilai/(:num)', 'OrangTua::nilaiDetail/$1');
$routes->get('/orang-tua/absensi', 'OrangTua::absensi');
$routes->get('/orang-tua/perilaku', 'OrangTua::perilaku');
$routes->get('/orang-tua/ganti-password', 'OrangTua::gantiPassword');
$routes->post('/orang-tua/ganti-password/proses', 'OrangTua::prosesGantiPassword');

// ==========================================
// ROLE ADMIN
// ==========================================

$routes->get('/admin/dashboard', 'Admin::dashboard');
$routes->get('/admin/profil', 'Admin::profil');

// Data Pengguna
$routes->get('/admin/pengguna', 'Admin::pengguna');
$routes->get('/admin/pengguna/tambah', 'Admin::tambahPengguna');
$routes->post('/admin/pengguna/simpan', 'Admin::simpanPengguna');

$routes->get('/admin/pengguna/edit/(:num)', 'Admin::editPengguna/$1');
$routes->post('/admin/pengguna/update/(:num)', 'Admin::updatePengguna/$1');

$routes->post('/admin/pengguna/reset-password/(:num)', 'Admin::resetPassword/$1');
$routes->post('/admin/pengguna/hapus/(:num)', 'Admin::hapusPengguna/$1');

$routes->get('/admin/ganti-password', 'Admin::gantiPassword');
$routes->post('/admin/ganti-password/proses', 'Admin::prosesGantiPassword');

// Data Siswa
$routes->get('/admin/siswa', 'Admin::siswa');
$routes->get('/admin/siswa/tambah', 'Admin::tambahSiswa');
$routes->get('admin/siswa/detail/(:segment)', 'Admin::detailSiswa/$1');
$routes->post('/admin/siswa/simpan', 'Admin::simpanSiswa');

$routes->get('/admin/siswa/edit/(:segment)', 'Admin::editSiswa/$1');
$routes->post('/admin/siswa/update/(:segment)', 'Admin::updateSiswa/$1');
$routes->post('/admin/siswa/hapus/(:segment)', 'Admin::hapusSiswa/$1');

// Data Guru
$routes->get('/admin/guru', 'Admin::guru');
$routes->get('/admin/guru/tambah', 'Admin::tambahGuru');
$routes->post('/admin/guru/simpan', 'Admin::simpanGuru');

$routes->get('/admin/guru/detail/(:num)', 'Admin::detailGuru/$1');
$routes->get('/admin/guru/edit/(:num)', 'Admin::editGuru/$1');
$routes->post('/admin/guru/update/(:num)', 'Admin::updateGuru/$1');
$routes->post('/admin/guru/hapus/(:num)', 'Admin::hapusGuru/$1');

// Data Orang Tua
$routes->get('/admin/orang-tua', 'Admin::orangTua');

$routes->get('/admin/orang-tua/detail/(:num)', 'Admin::detailOrangTua/$1');

$routes->get('/admin/orang-tua/tambah', 'Admin::tambahOrangTua');
$routes->post('/admin/orang-tua/simpan', 'Admin::simpanOrangTua');
$routes->get('/admin/orang-tua/edit/(:num)', 'Admin::editOrangTua/$1');
$routes->post('/admin/orang-tua/update/(:num)', 'Admin::updateOrangTua/$1');
$routes->post('/admin/orang-tua/hapus/(:num)', 'Admin::hapusOrangTua/$1');

// Data Kelas
$routes->get('/admin/kelas', 'Admin::kelas');
$routes->get('/admin/kelas/detail/(:num)', 'Admin::detailKelas/$1');
$routes->get('/admin/kelas/tambah', 'Admin::tambahKelas');
$routes->post('/admin/kelas/simpan', 'Admin::simpanKelas');
$routes->get('/admin/kelas/edit/(:num)', 'Admin::editKelas/$1');
$routes->post('/admin/kelas/update/(:num)', 'Admin::updateKelas/$1');
$routes->post('/admin/kelas/hapus/(:num)', 'Admin::hapusKelas/$1');

// Data Mata Pelajaran
$routes->get('/admin/mata-pelajaran', 'Admin::mataPelajaran');
$routes->get('/admin/mata-pelajaran/tambah', 'Admin::tambahMataPelajaran');
$routes->post('/admin/mata-pelajaran/simpan', 'Admin::simpanMataPelajaran');
$routes->get('/admin/mata-pelajaran/detail/(:num)', 'Admin::detailMataPelajaran/$1');
$routes->get('/admin/mata-pelajaran/edit/(:num)', 'Admin::editMataPelajaran/$1');
$routes->post('/admin/mata-pelajaran/update/(:num)', 'Admin::updateMataPelajaran/$1');
$routes->post('/admin/mata-pelajaran/hapus/(:num)', 'Admin::hapusMataPelajaran/$1');

// Guru Pengampu Mata Pelajaran
$routes->get('/admin/mata-pelajaran/guru-pengampu/tambah/(:num)', 'Admin::tambahGuruPengampu/$1');
$routes->post('/admin/mata-pelajaran/guru-pengampu/simpan/(:num)', 'Admin::simpanGuruPengampu/$1');
$routes->get('/admin/mata-pelajaran/guru-pengampu/edit/(:num)', 'Admin::editGuruPengampu/$1');
$routes->post('/admin/mata-pelajaran/guru-pengampu/update/(:num)', 'Admin::updateGuruPengampu/$1');
$routes->post('/admin/mata-pelajaran/guru-pengampu/hapus/(:num)', 'Admin::hapusGuruPengampu/$1');

// Jadwal
$routes->get('/admin/jadwal', 'Admin::jadwal');

$routes->get('/admin/jadwal/tambah', 'Admin::tambahJadwal');
$routes->post('/admin/jadwal/simpan', 'Admin::simpanJadwal');

$routes->get('/admin/jadwal/edit/(:num)', 'Admin::editJadwal/$1');
$routes->post('/admin/jadwal/update/(:num)', 'Admin::updateJadwal/$1');

$routes->post('/admin/jadwal/hapus/(:num)', 'Admin::hapusJadwal/$1');

// TUGAS
$routes->get('admin/tugas', 'Admin::tugas');
$routes->get('admin/tugas/tambah', 'Admin::tambahTugas');
$routes->post('admin/tugas/simpan', 'Admin::simpanTugas');
$routes->get('admin/tugas/detail/(:num)', 'Admin::detailTugas/$1');
$routes->get('admin/tugas/edit/(:num)', 'Admin::editTugas/$1');
$routes->post('admin/tugas/update/(:num)', 'Admin::updateTugas/$1');
$routes->post('admin/tugas/hapus/(:num)', 'Admin::hapusTugas/$1');

// Nilai
$routes->get('admin/nilai', 'Admin::nilai');
$routes->get('admin/nilai/tambah', 'Admin::tambahNilai');
$routes->post('admin/nilai/simpan', 'Admin::simpanNilai');
$routes->get('admin/nilai/detail/(:num)', 'Admin::detailNilai/$1');
$routes->get('admin/nilai/edit/(:num)', 'Admin::editNilai/$1');
$routes->post('admin/nilai/update/(:num)', 'Admin::updateNilai/$1');
$routes->post('admin/nilai/hapus/(:num)', 'Admin::hapusNilai/$1');

// DATA ABSENSI ADMIN
$routes->get('admin/absensi', 'Admin::absensi');
$routes->get('admin/absensi/tambah', 'Admin::tambahAbsensi');
$routes->post('admin/absensi/simpan', 'Admin::simpanAbsensi');
$routes->get('admin/absensi/detail/(:num)', 'Admin::detailAbsensi/$1');
$routes->get('admin/absensi/edit/(:num)', 'Admin::editAbsensi/$1');
$routes->post('admin/absensi/update/(:num)', 'Admin::updateAbsensi/$1');
$routes->post('admin/absensi/hapus/(:num)', 'Admin::hapusAbsensi/$1');

// PERILAKU ADMIN
$routes->get('admin/perilaku', 'Admin::perilaku');
$routes->get('admin/perilaku/tambah', 'Admin::tambahPerilaku');
$routes->get('admin/perilaku/detail/([0-9]+)', 'Admin::detailPerilaku/$1');
$routes->get('admin/perilaku/edit/([0-9]+)', 'Admin::editPerilaku/$1');

$routes->post('admin/perilaku/simpan', 'Admin::simpanPerilaku');
$routes->post('admin/perilaku/update/([0-9]+)', 'Admin::updatePerilaku/$1');
$routes->post('admin/perilaku/hapus/([0-9]+)', 'Admin::hapusPerilaku/$1');

// ==========================================
// ROLE GURU
// ==========================================

$routes->get('/guru/dashboard', 'Guru::dashboard');
$routes->get('/guru/profil', 'Guru::profil');
$routes->get('/guru/jadwal', 'Guru::jadwal');
$routes->get('/guru/kelas', 'Guru::kelas');
$routes->get('/guru/kelas/(:num)', 'Guru::detailKelas/$1');
$routes->get('/guru/siswa', 'Guru::siswa');
$routes->get('/guru/siswa/detail/(:segment)', 'Guru::detailSiswa/$1');

// DATA TUGAS GURU
$routes->get('/guru/tugas', 'Guru::tugas');
$routes->get('/guru/tugas/tambah', 'Guru::tambahTugas');
$routes->post('/guru/tugas/simpan', 'Guru::simpanTugas');
$routes->get('/guru/tugas/detail/(:num)', 'Guru::detailTugas/$1');
$routes->get('/guru/tugas/edit/(:num)', 'Guru::editTugas/$1');
$routes->post('/guru/tugas/update/(:num)', 'Guru::updateTugas/$1');
$routes->post('/guru/tugas/hapus/(:num)', 'Guru::hapusTugas/$1');

// ==========================================
// DATA NILAI GURU
// ==========================================

$routes->get('/guru/nilai', 'Guru::nilai');
$routes->get('/guru/nilai/tambah', 'Guru::tambahNilai');
$routes->post('/guru/nilai/simpan', 'Guru::simpanNilai');
$routes->get('/guru/nilai/detail/(:num)', 'Guru::detailNilai/$1');
$routes->get('/guru/nilai/edit/(:num)', 'Guru::editNilai/$1');
$routes->post('/guru/nilai/update/(:num)', 'Guru::updateNilai/$1');
$routes->post('/guru/nilai/hapus/(:num)', 'Guru::hapusNilai/$1');

$routes->get('/guru/ganti-password', 'Guru::gantiPassword');
$routes->post('/guru/ganti-password/proses', 'Guru::prosesGantiPassword');

// ====================
// DATA ABSENSI
// ====================

$routes->get('/guru/absensi', 'Guru::absensi');
$routes->post('/guru/absensi/simpan', 'Guru::simpanAbsensi');

// =========================
// DATA PERILAKU
// =========================

$routes->get('/guru/perilaku', 'Guru::perilaku');
$routes->get('/guru/perilaku/tambah', 'Guru::tambahPerilaku');
$routes->post('/guru/perilaku/simpan', 'Guru::simpanPerilaku');
$routes->post('/guru/perilaku/update/(:num)', 'Guru::updatePerilaku/$1');
$routes->post('/guru/perilaku/hapus/(:num)', 'Guru::hapusPerilaku/$1');