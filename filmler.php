<?php
session_start();
include('baglanti.php');

// Kullanıcı adı kontrolü
if (!isset($_SESSION['kadi'])) {
    $user_name = "Misafir";
} else {
    $user_name = $_SESSION['kadi'];
}

// Hakkımızda tablosundaki logo bilgisini çekme
$sql_logo = "SELECT logo_satarı FROM hakkimizda WHERE id = 1";
$result_logo = $conn->query($sql_logo);
$logo_row = $result_logo->fetch_assoc();
$logo_resim = $logo_row['logo_satarı']; // Logo dosyasının adı

$search_query = isset($_GET['search']) ? $_GET['search'] : '';

// Arama ve kategori filtreleme işlemi
$search_query = "";
$category_query = "";
if (isset($_GET['search'])) {
    $search_query = $_GET['search'];
    $sql = "SELECT * FROM filmler WHERE film_adi LIKE ?";
    $stmt = $conn->prepare($sql);
    $search_param = "%" . $search_query . "%";
    $stmt->bind_param("s", $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
} elseif (isset($_GET['category'])) {
    $category_query = $_GET['category'];
    $sql = "SELECT * FROM filmler WHERE tür = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $category_query);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Filmleri veritabanından al
    $sql = "SELECT * FROM filmler";
    $result = $conn->query($sql);
}

// Film ID'sini alın
$film_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

 
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Povie - Filmler</title>
    <!-- Normalize.css ile tarayıcılar arası stil tutarlılığı sağla -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
    <!-- Font Awesome kütüphanesini dahil et -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Ana stil dosyasını dahil et -->
    <link rel="stylesheet" href="style/style.css">
    <script src="script.js" defer></script>

    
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
            <form action="filmler.php" method="get">
                <input type="text" name="search" placeholder="Film ara..." value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit">Ara</button>
            </form>
        </div>
        <div class="menu">
            <a href="main.php">Ana Sayfa</a>
            <a href="haberler.php">Haberler</a>

            <a href="top10.php">Top 10 Film</a>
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

<div id="sidebar" class="sidebar">
    <h2>Kategoriler</h2>
    <ul>
        <li><a href="filmler.php?category=Aksiyon">Aksiyon Türü</a></li>
        <li><a href="filmler.php?category=Animasyon">Animasyon Türü</a></li>
        <li><a href="filmler.php?category=Komedi">Komedi Türü</a></li>
        <li><a href="filmler.php?category=Fantastik">Fantastik Türü</a></li>
        <li><a href="filmler.php?category=Korku">Korku Türü</a></li>
        <li><a href="filmler.php?category=Aşk">Aşk Türü</a></li>
        <li><a href="filmler.php?category=Bilim Kurgu">Bilim Kurgu Türü</a></li>
        <li><a href="filmler.php?category=Western">Western Türü</a></li>
        <li><a href="filmler.php?category=Müzikal">Müzikal Türü</a></li>
        <li><a href="filmler.php?category=Dram">Dram Türü</a></li>
        <li><a href="filmler.php?category=Suç">Suç Türü</a></li>
    </ul>
    <form action="filmler.php" method="get">
        <button type="submit" class="clear-category-button">Kategoriyi Temizle</button>
    </form>
</div>

<div class="main-content">
    <!-- Film Listesi -->
    <div class="wrapper">
        <?php while ($film = $result->fetch_assoc()): ?>
            <?php
            // Her film için ortalama puanı hesapla
            $film_id = $film['id'];
            $puan_sorgu = "SELECT AVG(puan) as ortalama_puan FROM puanlama WHERE media_id = ?";
            $stmt = $conn->prepare($puan_sorgu);
            if ($stmt === false) {
                die('Prepare failed: ' . htmlspecialchars($conn->error));
            }
            $stmt->bind_param("i", $film_id);
            $stmt->execute();
            $puan_sonuc = $stmt->get_result();
            $ortalama_puan = $puan_sonuc->fetch_assoc();
            $ortalama_puan = $ortalama_puan ? $ortalama_puan['ortalama_puan'] : 'N/A';
            ?>
            <div class="card">
                <img src="poster/<?php echo $film['poster']; ?>" alt="<?php echo $film['film_adi']; ?>">
                <div class="info">
                    <h1><?php echo $film['film_adi']; ?></h1>
                    <p><?php echo $film['konu']; ?></p>
                    <h2><i class="fa fa-star" aria-hidden="true"></i> <?php echo is_numeric($ortalama_puan) ? round($ortalama_puan, 2) : 'N/A'; ?></h2>                    
                    <a href="film.php?id=<?php echo $film['id']; ?>"><button>Filmi Puanla</button></a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>


</body>
</html>