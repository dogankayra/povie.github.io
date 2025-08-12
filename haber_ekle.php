<?php
session_start();
include('baglanti.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['haber_ekle'])) {
    // Haber bilgilerini al
    $haber_ismi = $_POST['haber_ismi'];
    $haber_konusu = $_POST['haber_konusu'];
    $video_link = !empty($_POST['video_link']) ? $_POST['video_link'] : NULL;
    $resim = '';

    // Resim dosyasını işleme
    if (isset($_FILES['resim']) && $_FILES['resim']['error'] == 0) {
        // Dosya adı ve yolu
        $resim_name = $_FILES['resim']['name'];
        $resim_tmp = $_FILES['resim']['tmp_name'];
        $resim_ext = strtolower(pathinfo($resim_name, PATHINFO_EXTENSION));

        // Geçerli dosya türü (jpg, png, jpeg, vb.)
        $allowed_ext = array('jpg', 'jpeg', 'png', 'gif');
        if (in_array($resim_ext, $allowed_ext)) {
            $resim_new_name = uniqid('', true) . '.' . $resim_ext;
            $resim_path = 'haber/' . $resim_new_name;

            // Dosyayı hedef dizine taşı
            if (move_uploaded_file($resim_tmp, $resim_path)) {
                $resim = $resim_new_name; // Sadece dosya adını sakla
            } else {
                die("Resim yüklenirken bir hata oluştu.");
            }
        } else {
            die("Geçersiz dosya türü.");
        }
    }

    // Haber ekleme sorgusu
    $sql = "INSERT INTO haberler (haber_ismi, haber_konusu, resim, video_link) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $haber_ismi, $haber_konusu, $resim, $video_link);

    if ($stmt->execute()) {
        $target_url = 'admin.php?action=news';
        echo "<meta http-equiv='refresh' content='1;url=$target_url'>";
        echo "Haber başarıyla eklendi.";

    } else {
        echo "Haber eklenirken bir hata oluştu: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>