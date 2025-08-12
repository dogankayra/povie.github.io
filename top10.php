<?php
session_start();
include('baglanti.php');

// Kullanıcı adı kontrolü
$is_guest = !isset($_SESSION['kadi']);
$user_name = $is_guest ? "Misafir" : $_SESSION['kadi'];

// Arama sorgusunu kontrol et
$search_query = isset($_GET['search']) ? $_GET['search'] : '';

// Hakkımızda tablosundaki logo bilgisini çekme
$sql_logo = "SELECT logo_satarı FROM hakkimizda WHERE id = 1";
$result_logo = $conn->query($sql_logo);
$logo_row = $result_logo->fetch_assoc();
$logo_resim = $logo_row['logo_satarı']; // Logo dosyasının adı

$search_query = isset($_GET['search']) ? $_GET['search'] : '';

// Top 10 filmleri seç ve ortalama puanlarını hesapla
$sql = "SELECT f.*, AVG(p.puan) as ortalama_puan
        FROM filmler f
        LEFT JOIN puanlama p ON f.id = p.media_id
        GROUP BY f.id
        ORDER BY ortalama_puan DESC
        LIMIT 10";
$result = $conn->query($sql);
if (!$result) {
    die("Veritabanı sorgusu başarısız: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Povie - Top 10 Filmler</title>
    <link rel="stylesheet" href="style/top10.css">
</head>
<body>

<header>
    <div class="navbar">
    <div class="logo" onclick="location.href='main.php'">
    Povie
            <?php if ($logo_resim): ?>
                <img src="logo/<?php echo htmlspecialchars($logo_resim); ?>" alt="Logo">
            <?php else: ?>
                <p>Logo bulunamadı.</p>
            <?php endif; ?>
        </div>    <div class="search-bar">
            <form action="anasayfa.php" method="get">
                <input type="text" name="search" placeholder="Film ara..." value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit">Ara</button>
            </form>
        </div>
        <div class="menu">
        <a href="main.php">Ana Sayfa</a>
        <a href="haberler.php">Haberler</a>

            <a href="filmler.php">Filmler</a>
            <a href="rastgele_film.php">Film Önerisi</a>
            <a href="hak.php">Hakkımızda</a>
            <?php if ($user_name != "Misafir"): ?>
                <a href="hesabim.php">Hesabım</a>
            <?php endif; ?>
            <?php if ($user_name == "Misafir"): ?>
                <a href="login.php">Giriş Yap</a>
            <?php else: ?>
                <a href="logout.php">Çıkış Yap</a>
            <?php endif; ?>
            <span><?php echo $user_name; ?></span> <!-- Kullanıcı adı -->
        </div>
    </div>
</header>

<div class="main-content">
    <section class="movie-gallery">
        <?php $rank = 1; ?>
        <?php while ($film = $result->fetch_assoc()): ?>
            <div class="movie-card">
                <span class="rank"><?php echo $rank; ?>.</span>
                <a href="film.php?id=<?php echo $film['id']; ?>">
                    <img src="poster/<?php echo $film['poster']; ?>" alt="<?php echo $film['film_adi']; ?>">
                </a>
                <div>
                    <a href="film.php?id=<?php echo $film['id']; ?>"><?php echo $film['film_adi']; ?></a>
                    <p>Ortalama Puan: <?php echo round($film['ortalama_puan'], 2); ?></p>
                </div>
            </div>
            <?php $rank++; ?>
        <?php endwhile; ?>
    </section>
</div>

</body>
</html>