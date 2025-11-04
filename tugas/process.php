<?php
// form_process.php

header('Content-Type: application/json');

// Ambil data dari form (POST)
$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm'] ?? '';
$dob      = $_POST['dob'] ?? '';
$phone    = trim($_POST['phone'] ?? '');

// Fungsi hitung umur
function calculateAge($dob) {
    $today = new DateTime();
    $birthDate = new DateTime($dob);
    $age = $today->diff($birthDate)->y;
    return $age;
}

// Validasi email dan nomor telepon
$emailRegex = "/^[^\s@]+@[^\s@]+\.[^\s@]+$/";
$phoneRegex = "/^(?:\+62|62|0)8[1-9][0-9]{6,9}$/";

// Array untuk menampung error
$errors = [];

// Validasi nama
if (strlen($name) < 2) {
    $errors['nameError'] = "Nama minimal 2 karakter";
}

// Validasi email
if (!preg_match($emailRegex, $email)) {
    $errors['emailError'] = "Format email tidak valid";
}

// Validasi password
if (strlen($password) < 6) {
    $errors['passwordError'] = "Password minimal 6 karakter";
}

// Konfirmasi password
if ($password !== $confirm) {
    $errors['confirmError'] = "Konfirmasi password tidak cocok";
}

// Validasi tanggal lahir
if (empty($dob)) {
    $errors['dobError'] = "Tanggal lahir wajib diisi";
} else {
    $age = calculateAge($dob);
    if ($age < 17) {
        $errors['dobError'] = "Usia minimal 17 tahun";
    }
}

// Validasi nomor telepon
if (!preg_match($phoneRegex, $phone)) {
    $errors['phoneError'] = "Format nomor telepon Indonesia tidak valid";
}

// Jika ada error, kirim respon gagal
if (!empty($errors)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Periksa kembali data yang salah!',
        'errors' => $errors
    ]);
    exit;
}

// Jika valid, lanjutkan (misal: simpan ke database)
// Untuk demo ini, hanya kirim respon sukses
$response = [
    'status' => 'success',
    'message' => 'Pendaftaran berhasil!',
    'data' => [
        'name' => $name,
        'email' => $email,
        'dob' => $dob,
        'phone' => $phone
    ]
];

echo json_encode($response);
