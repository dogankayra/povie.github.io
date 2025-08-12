<?php
include('baglanti.php');
session_start();

// Hata raporlamayı etkinleştir
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Kullanıcı silme SQL sorgusu
    $sql = "DELETE FROM kullanici WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $target_url = 'admin.php?action=kullanici';
        echo "<meta http-equiv='refresh' content='1;url=$target_url'>";
                echo "Kullanıcı başarıyla silindi!";


    } else {
        echo "Hata: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Silinecek kullanıcı ID'si belirtilmedi.";
}

$conn->close();
?>