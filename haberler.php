<?php
session_start();
include('baglanti.php');

// Kullanıcı kontrolü
$is_guest = !isset($_SESSION['kadi']) || !isset($_SESSION['id']);
$user_name = $is_guest ? "Misafir" : $_SESSION['kadi'];

// Haberleri veritabanından çek
$sql = "SELECT * FROM haberler ORDER BY tarih DESC";
$haberler_result = $conn->query($sql);

// Haberler dizisini oluşturma
$haberler = [];
if ($haberler_result->num_rows > 0) {
    while ($row = $haberler_result->fetch_assoc()) {
        $haberler[] = $row;
    }
}
function getLatestMovies($conn) {
    $sql = "SELECT id, haber_ismi, resim FROM haberler ORDER BY tarih DESC LIMIT 5";
    $result = $conn->query($sql);
    return $result;
}
// En son eklenen 5 haberi çek
$slayt_sql = "SELECT id, haber_ismi, resim FROM haberler ORDER BY tarih DESC LIMIT 5";
$slayt_result = $conn->query($slayt_sql);

// Slayt haberler dizisini oluşturma
$slayt_haberler = [];
if ($slayt_result->num_rows > 0) {
    while ($row = $slayt_result->fetch_assoc()) {
        $slayt_haberler[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Haberler - Povie</title>
    <link rel="stylesheet" href="style/haberler.css">
</head>
<body>
    <header>
        <div class="navbar">
        <div class="logo">Povie <img src="logo/Untitled-3.png"></img></div>
            <div class="menu">
                <a href="main.php">Ana Sayfa</a>
                <a href="filmler.php">Filmler</a>
                <a href="top10.php">Top 10 Film</a>
                <a href="rastgele_film.php">Film Önerisi</a>
                <a href="hak.php">Hakkımızda</a>
                <a href="haberler.php">Haberler</a>
                <?php if (!$is_guest): ?>
                    <a href="hesabim.php">Hesabım</a>
                    <a href="logout.php">Çıkış Yap</a>
                <?php else: ?>
                    <a href="login.php">Giriş Yap</a>
                <?php endif; ?>
                <span><?php echo $user_name; ?></span> <!-- Kullanıcı adı -->
            </div>
        </div>
    </header>
    <p>.</p>
    <br>
    <br>
    <br>
    <h1>En Son Haberler</h1>

    <div class="slideshow-container">
    <?php foreach ($haberler as $haber): ?>
        <div class="mySlides fade" onclick="location.href='haber.php?id=<?php echo $haber['id']; ?>'">
            <img src="haber/<?php echo htmlspecialchars($haber['resim']); ?>" style="width:100%">
            <div class="text"><?php echo htmlspecialchars($haber['haber_ismi']); ?></div>
        </div>
    <?php endforeach; ?>
    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
    <a class="next" onclick="plusSlides(1)">&#10095;</a>
</div>
...

    <div class="news-list">
    <div class="news-item">
    <div class="main-content">
        <br>
        <br>
        <br>
        <br>
        <br>
    
        <h1>Haberler</h1>


         <h6>.</h6>
         
        <div class="wrapper">
            <?php
        foreach ($haberler as $haber): 
            ?>
            <div class="card" onclick="location.href='haber.php?id=<?php echo $haber['id']; ?>'">
                <img src="haber/<?php echo $haber['resim']; ?>" alt="<?php echo $haber['haber_ismi']; ?>">
                <div class="info">
                   <!--    <a href="haber.php?id=<?php echo $haber['id']; ?>"><button>Haberi Oku</button></a> -->
            <h1><?php echo htmlspecialchars($haber['haber_ismi']); ?></h1>
                    
                </div>
            </div>
        <?php  endforeach ; ?>
    </div>


          
    </div>
    </div>
    <script src="haber.js"></script>
</body>
</html>