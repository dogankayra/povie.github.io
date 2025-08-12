<?php
include('baglanti.php');
session_start();

// Hata raporlamayı etkinleştir
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_GET['id'])) {
    $film_id = $_GET['id'];

    // SQL sorgusunu hazırla
    $sql = "DELETE FROM filmler WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("SQL hazırlama hatası: " . $conn->error);
    }

    // Parametreleri bağla ve sorguyu çalıştır
    $stmt->bind_param("i", $film_id);

    if ($stmt->execute()) {

        $target_url = 'admin.php?action=liste';
        echo "<meta http-equiv='refresh' content='1;url=$target_url'>";
        echo "Film başarıyla silindi!";
    } else {
        echo "Film silme başarısız: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Silinecek film ID'si belirtilmedi.";
}

$conn->close();
?>