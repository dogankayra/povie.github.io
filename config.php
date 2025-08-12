<?php
$servername = "localhost";
$username = "root"; // Doğru kullanıcı adını buraya girin
$password = ""; // Doğru şifreyi buraya girin
$dbname = "imdb"; // Doğru veritabanı adını buraya girin

// Veritabanı bağlantısı oluşturma
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantıyı kontrol etme
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}
?>
