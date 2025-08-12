<?php
include('baglanti.php');

// Hata raporlamayı etkinleştir
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Hakkımızda bilgilerini ve logo bilgisini veritabanından çekme
$sql = "SELECT icerik, logo_satarı FROM hakkimizda WHERE id = 1";
$result = $conn->query($sql);
$hakkimizda = $result->fetch_assoc();

$conn->close();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hakkımızda</title>
    <style>
        /* Genel gövde stili */
        body {
            font-family: Arial, sans-serif; /* Yazı tipi */
            background-color: #ecf0f1; /* Arka plan rengi */
            margin: 0; /* Kenar boşluklarını kaldır */
            padding: 0; /* Dolgu boşluklarını kaldır */
            display: flex; /* Flexbox düzeni */
        }
        /* Sidebar stili */
        .sidebar {
            width: 200px; /* Genişlik */
            background-color: #2c3e50; /* Arka plan rengi */
            color: white; /* Yazı rengi */
            padding: 20px; /* İç dolgu */
            height: 100vh; /* Tam ekran yüksekliği */
            position: fixed; /* Sabit konumlandırma */
            top: 0; /* Üstten boşluk */
            left: 0; /* Soldan boşluk */
        }
        /* Sidebar bağlantı stili */
        .sidebar a {
            color: white; /* Yazı rengi */
            text-decoration: none; /* Alt çizgi yok */
            display: block; /* Blok düzeni */
            margin: 10px 0; /* Üst ve alt boşluk */
            padding: 10px; /* İç dolgu */
            border-radius: 4px; /* Kenar yuvarlama */
        }
        /* Sidebar bağlantı hover efekti */
        .sidebar a:hover {
            background-color: #34495e; /* Hover arka plan rengi */
        }
        /* Ana içerik stili */
        .main-content {
            margin-left: 200px; /* Sidebar genişliği kadar sol boşluk */
            padding: 20px; /* İç dolgu */
            width: calc(100% - 220px); /* Genişlik hesaplama */
        }
        /* Konteyner stili */
        .container {
            background-color: #fff; /* Arka plan rengi */
            padding: 20px; /* İç dolgu */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Gölge efekti */
            border-radius: 8px; /* Kenar yuvarlama */
        }
        /* Başlık stili */
        h1 {
            text-align: center; /* Metin ortalama */
            color: #333; /* Yazı rengi */
        }
        /* Paragraf stili */
        p {
            color: #555; /* Yazı rengi */
            line-height: 1.6; /* Satır yüksekliği */
        }
        /* Güncelleme butonu stili */
        .update-button {
            display: inline-block; /* Blok düzeni */
            width: auto; /* Otomatik genişlik */
            padding: 8px 16px; /* İç dolgu */
            margin-top: 20px; /* Üst boşluk */
            background-color: #3498db; /* Arka plan rengi */
            color: #fff; /* Yazı rengi */
            text-align: center; /* Metin ortalama */
            text-decoration: none; /* Alt çizgi yok */
            border-radius: 4px; /* Kenar yuvarlama */
        }
        .update-button:hover {
            background-color: #2980b9; /* Hover arka plan rengi */
        }
        /* Logo stili */
        .logo img {
            max-width: 200px; /* Logo için maksimum genişlik */
            display: block; /* Logo görseli blok olarak görüntülenecek */
            margin: 20px auto; /* Ortalamak için üst ve alt boşluk ekleyelim */
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="admin.php?action=liste">Filmleri Listele</a>
        <a href="admin.php?action=ekle">Film Ekle</a>
        <a href="admin.php?action=kullanici">Kullanıcı İşlemleri</a>
        <a href="admin.php?action=hakkimizda">Hakkımızda</a>
        <a href="admin.php?action=haber_liste">Haber Listesi</a>
        <a href="admin.php?action=news">Haber Ekle</a>
    </div>
    <div class="main-content">
        <div class="container">
            <h1>Hakkımızda</h1>
            <div class="logo">
                <?php if ($hakkimizda['logo_satarı']): ?>
                    <img src="logo/<?php echo htmlspecialchars($hakkimizda['logo_satarı']); ?>" alt="Logo">
                <?php else: ?>
                    <p>Logo bulunamadı.</p>
                <?php endif; ?>
            </div>
            <p><?php echo htmlspecialchars($hakkimizda['icerik']); ?></p>
            <a href="hakkimizda_guncelle.php" class="update-button">Güncelle</a>
        </div>
    </div>
</body>
</html>
