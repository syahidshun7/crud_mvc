<?php
// Memuat file controller SiswaController.php
// Fungsi require_once memastikan file hanya dimuat satu kali.
// __DIR__ digunakan agar path relatif tetap benar meskipun file dijalankan dari lokasi berbeda.
require_once __DIR__ . '/../app/Controllers/SiswaController.php';

// Membuat objek dari kelas SiswaController
// Objek ini digunakan untuk memanggil fungsi (method) yang ada di controller.
$controller = new SiswaController();

// Mengambil parameter 'action' dari URL (misalnya ?action=create)
// Jika tidak ada parameter 'action', maka nilai default adalah 'index'.
// Contoh: jika URL = index.php?action=edit, maka $action = 'edit'
$action = $_GET['action'] ?? 'index';

// Mengambil parameter 'id' dari URL (misalnya ?id=3)
// Jika tidak ada parameter 'id', maka nilainya null.
// Digunakan untuk mengedit atau menghapus data berdasarkan ID.
$id = $_GET['id'] ?? null;

// Struktur kontrol switch digunakan untuk menentukan tindakan (aksi) apa yang harus dijalankan
// berdasarkan nilai dari $action yang diambil dari URL.
switch ($action) {

    // Jika action = 'create', maka panggil method create() di controller.
    // Method ini biasanya menampilkan form input atau menyimpan data baru.
    case 'create':
        $controller->create();
        break;

    // Jika action = 'edit', maka panggil method edit() di controller.
    // Method ini menerima parameter $id untuk menentukan data mana yang akan diedit.
    case 'edit':
        $controller->edit($id);
        break;

    // Jika action = 'delete', maka panggil method delete() di controller.
    // Method ini juga menerima parameter $id untuk menentukan data mana yang akan dihapus.
    case 'delete':
        $controller->delete($id);
        break;

    // Jika tidak ada action (default), maka jalankan method index().
    // Biasanya digunakan untuk menampilkan daftar data (halaman utama).
    default:
        $controller->index();
        break;
}