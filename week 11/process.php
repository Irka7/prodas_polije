<?php
// Mengambil input dari form dan memberikan nilai default jika kosong
$text = $_POST['text'] ?? '';

// Memastikan input tidak kosong
if (empty($text)) {
    echo '<link rel="stylesheet" href="style.css">';
    echo '<div class="container error">';
    echo '<h2>Error!</h2>';
    echo '<p>Mohon masukkan teks untuk dianalisis.</p>';
    echo '<a href="index.html" class="back-button">Kembali</a>';
    echo '</div>';
    exit;
}

// Fungsi untuk mendapatkan 5 kata pertama
function getFirstFiveWords($text) {
    $words = explode(' ', $text);
    $first_five = array_slice($words, 0, 5);
    return implode(' ', $first_five);
}

// Melakukan analisis teks
$results = [
    'jumlah_karakter' => strlen($text),
    'uppercase' => strtoupper($text),
    'lowercase' => strtolower($text),
    'lima_kata' => getFirstFiveWords($text),
    'posisi_php' => stripos($text, 'PHP'),
    'ganti_a_o' => str_replace('a', 'o', str_replace('A', 'o', $text))
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Analisis Text</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Hasil Analisis Text</h1>
        
        <div class="original-text">
            <h3>Teks Original:</h3>
            <p><?php echo htmlspecialchars($text); ?></p>
        </div>

        <div class="results">
            <h3>Hasil Analisis:</h3>
            <ul>
                <li><strong>Jumlah Karakter:</strong> <?php echo $results['jumlah_karakter']; ?></li>
                <li><strong>Huruf Besar:</strong> <?php echo htmlspecialchars($results['uppercase']); ?></li>
                <li><strong>Huruf Kecil:</strong> <?php echo htmlspecialchars($results['lowercase']); ?></li>
                <li><strong>5 Kata Pertama:</strong> <?php echo htmlspecialchars($results['lima_kata']); ?></li>
                <li><strong>Posisi kata "PHP":</strong> 
                    <?php echo $results['posisi_php'] !== false ? "Ditemukan pada posisi " . ($results['posisi_php'] + 1) : "Tidak ditemukan"; ?>
                </li>
                <li><strong>Huruf 'a' diganti 'o':</strong> <?php echo htmlspecialchars($results['ganti_a_o']); ?></li>
            </ul>
        </div>

        <a href="index.html" class="back-button">Analisis Text Lain</a>
    </div>
</body>
</html>