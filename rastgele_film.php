<?php
session_start();
$is_guest = !isset($_SESSION['kadi']);
if ($is_guest) {
    echo '<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Giriş Yapmalısınız</title><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css"><style>body{background:#111;color:#fff;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;} .login-warning{background:#222;padding:40px 60px;border-radius:10px;box-shadow:0 0 20px #0003;text-align:center;font-size:1.5rem;} .login-warning a{color:#f5b301;text-decoration:underline;font-weight:bold;}</style></head><body><div class="login-warning">Bu özelliği kullanmak için <a href="login.php">giriş yapmalısınız</a>.</div></body></html>';
    exit();
}
// Buradan sonrası sadece giriş yapanlar için çalışacak
include('baglanti.php');

// Logo bilgisini çek
$sql_logo = "SELECT logo_satarı FROM hakkimizda WHERE id = 1";
$result_logo = $conn->query($sql_logo);
$logo_row = $result_logo ? $result_logo->fetch_assoc() : null;
$logo_resim = $logo_row && isset($logo_row['logo_satarı']) ? $logo_row['logo_satarı'] : null;

$search_query = isset($_GET['search']) ? $_GET['search'] : '';

$user_id = isset($_SESSION['id']) ? $_SESSION['id'] : 0;
$user_name = isset($_SESSION['kadi']) ? $_SESSION['kadi'] : "Misafir";

// Kullanıcının puan verdiği filmleri hariç tutarak rastgele bir film seç
$sql = "SELECT * FROM filmler WHERE id NOT IN (SELECT media_id FROM puanlama WHERE kadi_id = $user_id AND media_tür = 'filmler') ORDER BY RAND() LIMIT 1";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    // Film yoksa, hiçbir yerde $film['id'] kullanılmasın!
    echo '<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Tüm Filmleri İzlediniz</title><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css"><style>body{background:#111;color:#fff;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;} .login-warning{background:#222;padding:40px 60px;border-radius:10px;box-shadow:0 0 20px #0003;text-align:center;font-size:1.5rem;} .back-btn{display:inline-block;margin-top:30px;padding:12px 32px;background:#f5b301;color:#222;font-weight:bold;border:none;border-radius:6px;font-size:1.2rem;cursor:pointer;text-decoration:none;transition:background 0.2s;} .back-btn:hover{background:#ffd700;}</style></head><body><div class="login-warning">🎉 <b>Tebrikler!</b><br>Tüm filmleri izlediniz veya puan verdiniz.<br><a href="main.php" class="back-btn">Ana Sayfaya Dön</a></div></body></html>';
    exit();
}
$film = $result->fetch_assoc();

// Ortalama puanı hesapla
$stmt = $conn->prepare("SELECT AVG(puan) as avg_puan FROM puanlama WHERE media_id = ?");
$stmt->bind_param("i", $film['id']);
$stmt->execute();
$avg_rating_result = $stmt->get_result();
$avg_rating = $avg_rating_result->fetch_assoc()['avg_puan'];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Povie - Film Önerisi</title>
    <!-- Normalize.css ile tarayıcılar arası stil tutarlılığı sağla -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
    <!-- Font Awesome kütüphanesini dahil et -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Rastgele Film stil dosyasını dahil et -->
    <link rel="stylesheet" href="style/rastgele_film.css">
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
    <div class="wrapper">
        <div class="card">
            <a href="film.php?id=<?php echo $film['id']; ?>">
                <img src="poster/<?php echo $film['poster']; ?>" alt="<?php echo $film['film_adi']; ?>">
            </a>
            <div class="info">
                <h1><a href="film.php?id=<?php echo $film['id']; ?>" style="color:inherit;text-decoration:none;"><?php echo $film['film_adi']; ?></a></h1>
                <p>Yönetmen: <?php echo $film['yönetmen']; ?></p>
                <p>Tarih: <?php echo $film['tarih']; ?></p>
                <p>Tür: <?php echo $film['tür']; ?></p>
                <p>Konusu: <?php echo htmlspecialchars($film['konu']); ?></p>
                <h2><i class="fa fa-star" aria-hidden="true"></i> Ortalama Puan: <?php echo round($avg_rating, 2); ?></h2>
                <button onclick="window.location.reload();">Başka Bir Film Getir</button>
            </div>
        </div>
    </div>
</div>

</body>
</html>