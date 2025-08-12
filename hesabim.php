<?php
session_start();
include('config.php'); // Doğru yolu kullanarak config.php dosyasını dahil edin

// Hakkımızda tablosundaki logo bilgisini çekme
$sql_logo = "SELECT logo_satarı FROM hakkimizda WHERE id = 1";
$result_logo = $conn->query($sql_logo);
$logo_row = $result_logo->fetch_assoc();
$logo_resim = $logo_row['logo_satarı']; // Logo dosyasının adı

$search_query = isset($_GET['search']) ? $_GET['search'] : '';

// Kullanıcı kontrolü
$is_guest = !isset($_SESSION['kadi']) || !isset($_SESSION['id']);
// Kullanıcı adı kontrolü
if (!isset($_SESSION['kadi'])) {
    header("Location: login.php"); // Eğer oturum yoksa, login sayfasına yönlendir
    exit();
}

$kullanici_id = $_SESSION['id']; // Kullanıcı ID'sini oturumdan al

// Kullanıcının puan verdiği filmleri veritabanından al
$sql = "SELECT f.id, f.film_adi, f.poster, p.puan, p.tarih 
        FROM puanlama p 
        JOIN filmler f ON p.media_id = f.id 
        WHERE p.kadi_id = ? AND p.media_tür = 'filmler'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $kullanici_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Povie - Hesabım</title>
    <link rel="stylesheet" type="text/css" href="style/hesabim.css">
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
        </div>    <div class="menu">
            <a href="main.php">Ana Sayfa</a>
            <a href="hak.php">Hakkımızda</a>
            <a href="logout.php">Çıkış Yap</a>
        </div>
    </div>
    <h1>  .</h1>
</header>
<div class="sidebar">
    <ul>
        <li><a href="change_credentials.php">Kullanıcı adı ve şifre değiştir</a></li>

    </ul>
</div>
<div class="wrapper">
    <?php while ($film = $result->fetch_assoc()): ?>
        <div class="movie-card">
            <a href="film.php?id=<?php echo $film['id']; ?>">
                <img src="poster/<?php echo htmlspecialchars($film['poster']); ?>" alt="<?php echo htmlspecialchars($film['film_adi']); ?>">
            </a>
            <div class="info">
                <h2><?php echo htmlspecialchars($film['film_adi']); ?></h2>
                <p>Puan: <?php echo htmlspecialchars($film['puan']); ?></p>
                <p>Tarih: <?php echo htmlspecialchars($film['tarih']); ?></p>
            </div>
        </div>
    <?php endwhile; ?>
    <?php
    $stmt->close();
    $conn->close();
    ?>
</div>
</body>
</html>