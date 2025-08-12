<?php
include('baglanti.php'); // Veritabanı bağlantısı

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Yorumları silme sorgusu
    $sql = "DELETE FROM haberler_yorum WHERE haber_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // Haber silme sorgusu
    $sql = "DELETE FROM haberler WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $target_url = 'admin.php?action=haber_liste';
        echo "<meta http-equiv='refresh' content='1;url=$target_url'>";
        echo "Haber başarıyla silindi.";
    } else {
        echo "Haber silinirken bir hata oluştu: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "Geçersiz haber ID.";
}

$conn->close();
?>