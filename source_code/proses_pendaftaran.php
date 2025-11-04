<?php
// === Koneksi ke Database ===
$host = "localhost";
$dbname = "tugas_form";   // ganti sesuai nama database kamu
$user = "root";           // default XAMPP
$pass = "";               // biasanya kosong

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("Koneksi ke database gagal: " . $e->getMessage());
}

// === Ambil data dari form ===
$nama = trim($_POST['nama_lengkap'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$program_studi = $_POST['program_studi'] ?? '';

$errors = [];

// === Validasi ===
if ($nama === '') $errors[] = "Nama wajib diisi.";
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid.";
if (strlen($password) < 6) $errors[] = "Kata sandi minimal 6 karakter.";
if ($jenis_kelamin === '') $errors[] = "Pilih jenis kelamin.";
if ($program_studi === '' || $program_studi === '-') $errors[] = "Pilih program studi.";

if ($errors) {
    $msg = urlencode(implode(' ', $errors));
    header("Location: form_pendaftaran.html?error=$msg");
    exit;
}

// === Cek email sudah ada ===
$stmt = $pdo->prepare("SELECT id FROM pendaftar WHERE email = :email LIMIT 1");
$stmt->execute([':email' => $email]);
if ($stmt->fetch()) {
    $msg = urlencode("Email sudah terdaftar.");
    header("Location: form_pendaftaran.html?error=$msg");
    exit;
}

// === Hash password & simpan ===
$kata_sandi = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("
    INSERT INTO pendaftar (nama, email, kata_sandi, jk, prodi)
    VALUES (:n, :e, :k, :j, :p)
");
$stmt->execute([
    ':n' => $nama,
    ':e' => $email,
    ':k' => $kata_sandi,
    ':j' => $jenis_kelamin,
    ':p' => $program_studi
]);

header("Location: form_pendaftaran.html?success=" . urlencode("Pendaftaran berhasil!"));
exit;
