<?php
session_start();
include('baglanti.php');

// Kullanıcı adı kontrolü
$is_guest = !isset($_SESSION['kadi']);
$user_name = $is_guest ? "Misafir" : $_SESSION['kadi'];

// Arama sorgusu değişkeni
$search_query = isset($_GET['search']) ? $_GET['search'] : '';

// Hakkımızda tablosundaki logo bilgisini çekme
$sql_logo = "SELECT logo_satarı FROM hakkimizda WHERE id = 1";
$result_logo = $conn->query($sql_logo);
$logo_row = $result_logo->fetch_assoc();
$logo_resim = $logo_row['logo_satarı']; // Logo dosyasının adı

// Hakkımızda yazısı ve resim bilgisi sorgusu
$sql = "SELECT logo_satarı, icerik FROM hakkimizda WHERE id = 1"; // hakkimizda tablosu
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Veritabanından gelen veriyi al
    $row = $result->fetch_assoc();
    $resim_ismi = $row['logo_satarı']; // Logo resim ismi
    $icerik = $row['icerik']; // Hakkımızda yazısı
} else {
    echo "Logo veya Hakkımızda bilgisi bulunamadı.";
    exit; // Eğer veri yoksa, işlemi sonlandır
}

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Povie - Hakkımızda</title>
    <!-- Normalize.css ile tarayıcılar arası stil tutarlılığı sağla -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
    <!-- Font Awesome kütüphanesini dahil et -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Hakkımızda stil dosyasını dahil et -->
    <link rel="stylesheet" href="style/hak.css">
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
        </div>  
    <div class="search-bar">
        <form action="filmler.php" method="get">
            <input type="text" name="search" placeholder="Film ara..." value="<?php echo htmlspecialchars($search_query); ?>">
            <button type="submit">Ara</button>
        </form>
    </div>
    <div class="menu">
        <a href="main.php">Ana Sayfa</a>
        <a href="haberler.php">Haberler</a>
        <a href="filmler.php">Filmler</a>
        <a href="top10.php">Top 10 Film</a>
        <a href="rastgele_film.php">Film Önerisi</a>
        <?php if ($user_name != "Misafir"): ?>
            <a href="hesabim.php">Hesabım</a>
        <?php endif; ?>
        <?php if ($user_name == "Misafir"): ?>
            <a href="login.php">Giriş Yap</a>
        <?php else: ?>
            <a href="logout.php">Çıkış Yap</a>
        <?php endif; ?>
    </div>
</div>
</header>

<div class="main-content">
    <div class="container">
        <h1>Hakkımızda</h1>
        <?php
        // Hakkımızda bilgilerini ekrana yazdır
        if (!empty($icerik)) {
            echo "<p>" . $icerik . "</p>";
        } else {
            echo "<p>Hakkımızda bilgisi bulunamadı.</p>";
        }
        ?>

        <!-- Resmi ekle -->
        <img src="logo/<?php echo htmlspecialchars($resim_ismi); ?>" alt="Logo">
    </div>
</div>
</body>
</html>
