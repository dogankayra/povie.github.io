<?php
session_start();
include('baglanti.php');

// Hakkımızda tablosundaki logo bilgisini çekme
$sql_logo = "SELECT logo_satarı FROM hakkimizda WHERE id = 1";
$result_logo = $conn->query($sql_logo);
$logo_row = $result_logo->fetch_assoc();
$logo_resim = $logo_row['logo_satarı']; // Logo dosyasının adı

$search_query = isset($_GET['search']) ? $_GET['search'] : '';

// Kullanıcı kontrolü
$is_guest = !isset($_SESSION['kadi']) || !isset($_SESSION['id']);
$user_name = $is_guest ? "Misafir" : $_SESSION['kadi'];

// Film ID'si al
$film_id = intval($_GET['id']);
$sql = "SELECT * FROM filmler WHERE id = $film_id";
$film_result = $conn->query($sql);

if ($film_result && $film_result->num_rows > 0) {
    $film = $film_result->fetch_assoc();
} else {
    die("Film bulunamadı.");
}

// Puanlama işlemi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['puan']) && !$is_guest) {
    $puan = intval($_POST['puan']);
    $user_id = $_SESSION['id']; // Kullanıcı ID'sini oturumdan al

    // Kullanıcıya ait daha önce bir puan var mı kontrol et
    if ($is_guest) {
        die("Puan vermek için giriş yapın.");
    }
    $sql_check = "SELECT * FROM puanlama WHERE kadi_id = $user_id AND media_id = $film_id AND media_tür = 'filmler'";
    $check_result = $conn->query($sql_check);

    if ($check_result && $check_result->num_rows > 0) {
        // Eğer puan zaten verilmişse güncelle
        $sql_update = "UPDATE puanlama SET puan = $puan WHERE kadi_id = $user_id AND media_id = $film_id AND media_tür = 'filmler'";
        if ($conn->query($sql_update)) {
            $message = "Puanınız güncellendi!";
        } else {
            $message = "Puan güncellenirken hata oluştu: " . $conn->error;
        }
    } else {
        // Puanı yeni ekle
        $sql_insert = "INSERT INTO puanlama (kadi_id, media_tür, media_id, puan) VALUES ($user_id, 'filmler', $film_id, $puan)";
        if ($conn->query($sql_insert)) {
            $message = "Puanınız kaydedildi!";
        } else {
            $message = "Puan kaydedilirken hata oluştu: " . $conn->error;
        }
    }
}

// Ortalama puanı hesapla
$sql_avg_rating = "SELECT AVG(puan) as ortalama_puan FROM puanlama WHERE media_id = $film_id AND media_tür = 'filmler'";
$avg_rating_result = $conn->query($sql_avg_rating);
if ($avg_rating_result) {
    $avg_rating = $avg_rating_result->fetch_assoc()['ortalama_puan'];
} else {
    $avg_rating = "N/A";
}

// Yorum ekleme işlemi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['yorum']) && !$is_guest) {
    $yorum = $conn->real_escape_string($_POST['yorum']);
    $user_id = $_SESSION['id']; // Kullanıcı ID'sini oturumdan al

    $sql_insert_yorum = "INSERT INTO yorumlar (kadi_id, film_id, yorum) VALUES ($user_id, $film_id, '$yorum')";
    $conn->query($sql_insert_yorum);
    $message = "Yorumunuz kaydedildi!";
}

// Yorumları çek
$sql_get_yorumlar = "SELECT yorumlar.*, kullanici.kadi FROM yorumlar JOIN kullanici ON yorumlar.kadi_id = kullanici.id WHERE film_id = $film_id";
$yorumlar_result = $conn->query($sql_get_yorumlar);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $film['film_adi']; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="style/film.css">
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
            <a href="hak.php">Hakkımızda</a>
            <?php if ($user_name != "Misafir"): ?>
                <a href="hesabim.php">Hesabım</a>
            <?php endif; ?>
            <?php if ($user_name == "Misafir"): ?>
                <a href="login.php">Giriş Yap</a>
            <?php else: ?>
                <a href="logout.php">Çıkış Yap</a>
            <?php endif; ?>
            <span><?php echo $user_name; ?></span>
        </div>
    </div>
</header>

<div class="main-content">
    <div class="movie-card">
        <img src="poster/<?php echo htmlspecialchars($film['poster']); ?>" alt="<?php echo htmlspecialchars($film['film_adi']); ?>">
        <div class="movie-info">
            <h2><?php echo htmlspecialchars($film['film_adi']); ?></h2>

            <?php if (!empty($film['fragman'])): ?>
                <div class="trailer">
                    <h3>Fragman</h3>
                    <iframe width="560" height="315" src="<?php echo htmlspecialchars($film['fragman']); ?>" frameborder="0" allowfullscreen></iframe>
                </div>
            <?php endif; ?>
            <p><?php echo htmlspecialchars($film['konu']); ?></p>
            <p><strong>Yönetmen:</strong> <?php echo htmlspecialchars($film['yönetmen']); ?></p>
            <p><strong>Tarih:</strong> <?php echo htmlspecialchars($film['tarih']); ?></p>
            <p><strong>Tür:</strong> <?php echo htmlspecialchars($film['tür']); ?></p>
            <p><strong>Ortalama Puan:</strong> 
                <span class="star-rating readonly">
                <?php 
                $rounded_avg = round($avg_rating, 0);
                for ($i = 1; $i <= 10; $i++) {
                    echo '<span class="star'.($i <= $rounded_avg ? ' checked' : '').'">★</span>';
                }
                ?>
                (<?php echo round($avg_rating, 2); ?>)
                </span>
            </p>
            <?php if (!$is_guest): ?>
                <?php
                $sql_get_user_rating = "SELECT * FROM puanlama WHERE kadi_id = ".$_SESSION['id']." AND media_id = $film_id AND media_tür = 'filmler'";
                $user_rating_result = $conn->query($sql_get_user_rating);
                $user_prev_rating = null;
                if ($user_rating_result && $user_rating_result->num_rows > 0) {
                    $user_rating = $user_rating_result->fetch_assoc();
                    $user_prev_rating = $user_rating['puan'];
                    echo '<p>Önceki Puanınız: <span class="star-rating readonly">';
                    for ($i = 1; $i <= 10; $i++) {
                        echo '<span class="star'.($i <= $user_prev_rating ? ' checked' : '').'">★</span>';
                    }
                    echo " ($user_prev_rating)</span></p>";
                }
                ?>
            <?php endif; ?>
            <?php if (!$is_guest): ?>
                <form action="film.php?id=<?php echo $film_id; ?>" method="post" class="star-rating-form">
                    <label for="puan">Puan:</label>
                    <span class="star-rating">
                        <?php 
                        $selected = isset($user_prev_rating) ? $user_prev_rating : 0;
                        for ($i = 10; $i >= 1; $i--) {
                            echo '<input type="radio" id="puan'.$i.'" name="puan" value="'.$i.'"'.($selected == $i ? ' checked' : '').' required>';
                            echo '<label for="puan'.$i.'" title="'.$i.'">★</label>';
                        }
                        ?>
                    </span>
                    <button type="submit" name="puan_gonder">Puan Ver</button>
                </form>
            <?php else: ?>
                <p>Puanlama yapmak için <a href="login.php" style="color:#f5b301;">giriş yapmalısınız</a>.</p>
            <?php endif; ?>
            <?php if (isset($message)): ?>
                <div style="margin-top:10px; color: #f5b301; font-weight: bold; background: #222; padding: 10px; border-radius: 5px;">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if ($user_name != "Misafir"): ?>
    <div class="yorum-yap">
        <h3>Yorum Yap</h3>
        <form action="film.php?id=<?php echo $film_id; ?>" method="post">
            <textarea name="yorum" required></textarea>
            <button type="submit" name="yorum_gonder">Yorum Gönder</button>
        </form>
    </div>
<?php endif; ?>

<div class="yorumlar">
    <h3>Yorumlar</h3>
    <?php if ($yorumlar_result->num_rows > 0): ?>
        <?php while ($yorum = $yorumlar_result->fetch_assoc()): ?>
            <div class="yorum">
                <p><strong><?php echo htmlspecialchars($yorum['kadi']); ?>:</strong> <?php echo htmlspecialchars($yorum['yorum']); ?></p>
                <p><small><?php echo htmlspecialchars($yorum['tarih']); ?></small></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Henüz yorum yapılmamış.</p>
    <?php endif; ?>
</div>

</div>

</body>
</html>
