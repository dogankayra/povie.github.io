<?php
include('baglanti.php');
session_start();

// Hata raporlamayı etkinleştir
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $icerik = $_POST['icerik'];
    $logo_satarı = $_FILES['logo_satarı']['name']; // Resim dosyasının adı

    // Resim dosyasını hedef klasöre taşıma
    if ($logo_satarı) {
        $target_dir = "logo/"; // Logo dosyasının kaydedileceği dizin
        $target_file = $target_dir . basename($logo_satarı);
        move_uploaded_file($_FILES['logo_satarı']['tmp_name'], $target_file);
    }

    // Hakkımızda bilgilerini güncelleme SQL sorgusu
    $sql = "UPDATE hakkimizda SET icerik = ?, logo_satarı = ? WHERE id = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $icerik, $logo_satarı); // icerik ve logo_satarı alanlarını bağla

    if ($stmt->execute()) {
        // Güncelleme başarılı olduğunda sayfayı yeniden yönlendir
        header("Location: hakkimizda_guncelle.php?success=1");
        exit();
    } else {
        echo "Hata: " . $stmt->error;
    }

    $stmt->close();
} else {
    // Mevcut hakkımızda bilgilerini çekme
    $sql = "SELECT icerik, logo_satarı FROM hakkimizda WHERE id = 1";
    $result = $conn->query($sql);
    $hakkimizda = $result->fetch_assoc();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hakkımızda Bilgilerini Güncelle</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
        }
        .container {
            width: 80%;
            max-width: 800px;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        textarea {
            width: 100%;
            height: 200px;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        input[type="file"] {
            width: 100%;
            margin-bottom: 20px;
        }
        button {
            width: auto;
            padding: 8px 16px;
            background-color: #3498db;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #2980b9;
        }
        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            background-color: #e74c3c;
            color: #fff;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }
        .back-button:hover {
            background-color: rgb(128, 27, 16);
        }
    </style>
</head>
<body>
<a href="admin.php?action=hakkimizda" class="back-button">Geri Dön</a>
<div class="container">
    <h1>Hakkımızda Bilgilerini Güncelle</h1>
    <?php if (isset($_GET['success'])): ?>
        <p style="color: green; text-align: center;">Hakkımızda bilgileri başarıyla güncellendi!</p>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <textarea name="icerik" required><?php echo htmlspecialchars($hakkimizda['icerik']); ?></textarea>
        
        <!-- Resim dosyasını seçmek için input -->
        <input type="file" name="logo_satarı">
        
        <button type="submit">Güncelle</button>
    </form>
</div>
</body>
</html>
