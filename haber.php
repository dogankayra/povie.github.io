<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('baglanti.php');

if (isset($_GET['id'])) {
    $haber_id = intval($_GET['id']);
    $sql = "SELECT * FROM haberler WHERE id = $haber_id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $haber = $result->fetch_assoc();
    } else {
        echo "Haber bulunamadı.";
        exit;
    }
} else {
    echo "Haber ID'si belirtilmedi.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($haber['haber_ismi']); ?> - Povie</title>
    <link rel="stylesheet" href="style/haber.css">
</head>
<body>
    <header>
        <div class="navbar">
            <div class="logo" onclick="location.href='main.php'">Povie</div>
            <div class="menu">
                <a href="main.php">Ana Sayfa</a>
                <a href="filmler.php">Filmler</a>
                <a href="top10.php">Top 10 Film</a>
                <a href="rastgele_film.php">Film Önerisi</a>
                <a href="hak.php">Hakkımızda</a>
                <a href="haberler.php">Haberler</a>
            </div>
        </div>
    </header>

    <div class="main-content">
        <button class="geri-btn" onclick="window.history.length > 1 ? window.history.back() : window.location.href='haberler.php';">&larr; Geri</button>
        <div class="haber-detay">            
            <h2><?php echo htmlspecialchars($haber['haber_ismi']); ?></h2>
            <br>
            <div class="haber-konu-container">
                <div class="haber-img-wrapper">
                    <img src="haber/<?php echo htmlspecialchars($haber['resim']); ?>" alt="<?php echo htmlspecialchars($haber['haber_ismi']); ?>">
                </div>
                <p class="haber-konu"><?php echo nl2br(htmlspecialchars($haber['haber_konusu'])); ?></p>
            </div>
            <p class="tarih">Eklenme Tarihi: <?php echo htmlspecialchars($haber['tarih']); ?></p>
        </div>
        <!-- Yorum Ekleme Formu -->
        <div class="yorum-yap">
            <?php if (isset($_SESSION['id'])): ?>
                <h3>Yorum Yap</h3>
                <form method="post">
                    <textarea name="yorum" required placeholder="Yorumunuzu yazın..."></textarea>
                    <button type="submit" name="yorum_ekle">Gönder</button>
                </form>
            <?php else: ?>
                <p>Yorum yapmak için <a href="login.php" style="color:#f5b301;">giriş yapmalısınız</a>.</p>
            <?php endif; ?>
        </div>
        <!-- Yorumlar Bölümü Başlangıç -->
        <div class="yorumlar">
            <h3>Yorumlar</h3>
            <?php
            // Yorum ekleme işlemi
            if (isset($_POST['yorum_ekle']) && isset($_SESSION['id'])) {
                $yorum = trim($_POST['yorum']);
                $kullanici_id = intval($_SESSION['id']);
                $yorum = $conn->real_escape_string($yorum);
                if ($yorum !== "") {
                    $conn->query("INSERT INTO haberler_yorum (haber_id, kullanici_id, yorum) VALUES ($haber_id, $kullanici_id, '$yorum')");
                }
            }
            // Yorumları çek
            $yorumlar = [];
            $yorum_sorgu = $conn->query("SELECT * FROM haberler_yorum WHERE haber_id = $haber_id ORDER BY tarih DESC");
            if ($yorum_sorgu && $yorum_sorgu->num_rows > 0) {
                while ($yr = $yorum_sorgu->fetch_assoc()) {
                    // Kullanıcı adını çek
                    $kadi = 'Kullanıcı';
                    $uid = intval($yr['kullanici_id']);
                    $kullanici_sorgu = $conn->query("SELECT kadi FROM kullanicilar WHERE id = $uid LIMIT 1");
                    if ($kullanici_sorgu && $kullanici_sorgu->num_rows > 0) {
                        $kadi = $kullanici_sorgu->fetch_assoc()['kadi'];
                    }
                    $yr['kadi'] = $kadi;
                    $yorumlar[] = $yr;
                }
            }
            // Yorumları listele
            if (count($yorumlar) > 0) {
                foreach ($yorumlar as $yr) {
                    echo '<div class="yorum">';
                    echo '<p><b>' . htmlspecialchars($yr['kadi']) . ':</b> ' . nl2br(htmlspecialchars($yr['yorum'])) . '</p>';
                    echo '<small>' . htmlspecialchars($yr['tarih']) . '</small>';
                    echo '</div>';
                }
            } else {
                echo '<p>Henüz yorum yok.</p>';
            }
            ?>
        </div>
    </div>
</body>
</html>