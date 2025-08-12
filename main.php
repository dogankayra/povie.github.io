<?php
include 'baglanti.php';
session_start();

// Arama sorgusu değişkeni
$search_query = isset($_GET['search']) ? $_GET['search'] : '';

// Kullanıcı adı kontrolü
if (!isset($_SESSION['kadi'])) {
    $_SESSION['kadi'] = "Misafir";
}
$user_name = $_SESSION['kadi'];

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Hakkımızda tablosundaki logo bilgisini çekme
$sql_logo = "SELECT logo_satarı FROM hakkimizda WHERE id = 1";
$result_logo = $conn->query($sql_logo);
$logo_row = $result_logo->fetch_assoc();
$logo_resim = $logo_row['logo_satarı']; // Logo dosyasının adı

$search_query = isset($_GET['search']) ? $_GET['search'] : '';

// En son eklenen 5 filmi getir
$latestMoviesSql = "SELECT * FROM filmler ORDER BY tarih DESC LIMIT 5"; // 'eklenme_tarihi' yerine 'tarih' kullanıldı
$latestMoviesResult = $conn->query($latestMoviesSql);

if ($latestMoviesResult === false) {
    die("Sorgu hatası: " . $conn->error);
}

// En çok yorum alan 5 filmi getir
$popularMoviesSql = "SELECT f.*, COUNT(p.id) as yorum_sayisi 
                     FROM filmler f 
                     LEFT JOIN puanlama p ON f.id = p.media_id 
                     GROUP BY f.id 
                     ORDER BY yorum_sayisi DESC 
                     LIMIT 5";
$popularMoviesResult = $conn->query($popularMoviesSql);

if ($popularMoviesResult === false) {
    die("Sorgu hatası: " . $conn->error);
}
?>


<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Povie</title>
    <link rel="stylesheet" href="style/main.css">
</head>
<body>
<div class="navbar">
    
<div class="logo">
            Povie
            <?php if ($logo_resim): ?>
                <img src="logo/<?php echo htmlspecialchars($logo_resim); ?>" alt="Logo">
            <?php else: ?>
                <p>Logo bulunamadı.</p>
            <?php endif; ?>
        </div><div class="search-bar">
            <form action="filmler.php" method="get">
                <input type="text" name="search" placeholder="Film ara..." value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit">Ara</button>
            </form>
        </div>
        <div class="menu">
        <a href="haberler.php">Haberler</a>

        <a href="filmler.php">Filmler</a>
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
    <div class="main-content">
        <h1>En Son Eklenen Filmler</h1>
        <div class="wrapper">

            <?php
            if ($latestMoviesResult->num_rows > 0) {
                while($row = $latestMoviesResult->fetch_assoc()) {
                    echo "<a href='film.php?id=" . $row["id"] . "' class='card-link'>";
                    echo "<div class='card'>";
                    echo "<img src='poster/" . $row["poster"] . "' alt='" . $row["film_adi"] . "'>";
                    echo "<div class='info'>";
                    echo "<h1>" . $row["film_adi"] . "</h1>";
                    echo "<p>" . $row["tarih"] . "</p>";
                    echo "</div>";
                    echo "</div>";
                    echo "</a>";
                }
            } else {
                echo "<p>Hiç film bulunamadı.</p>";
            }
            ?>
        </div>

        <h1>Popüler Filmler</h1>
        <div class="wrapper">
            <?php
            if ($popularMoviesResult->num_rows > 0) {
                while($row = $popularMoviesResult->fetch_assoc()) {
                    echo "<a href='film.php?id=" . $row["id"] . "' class='card-link'>";
                    echo "<div class='card'>";
                    echo "<img src='poster/" . $row["poster"] . "' alt='" . $row["film_adi"] . "'>";
                    echo "<div class='info'>";
                    echo "<h1>" . $row["film_adi"] . "</h1>";
                    echo "<p>" . $row["tarih"] . "</p>";
                    echo "</div>";
                    echo "</div>";
                    echo "</a>";
                }
            } else {
                echo "<p>Hiç film bulunamadı.</p>";
            }
            ?>
        </div>
</body>
</html>

<?php
$conn->close();
?>