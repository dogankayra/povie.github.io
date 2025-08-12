<?php
// Veritabanı bağlantısı
include('baglanti.php');

// Arama işlemi
$searchTerm = "";
$films = [];

if (isset($_GET['search'])) {
    $searchTerm = $_GET['search'];
    // SQL sorgusu: Arama terimine göre filmleri çekiyoruz
    $sql = "SELECT * FROM filmler WHERE film_adi LIKE '%$searchTerm%' OR tür LIKE '%$searchTerm%' LIMIT 10";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $films[] = $row;
        }
    } else {
        $message = "Aramanızla eşleşen film bulunamadı.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovieHub - Arama</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Üst Menü -->
    <header>
        <div class="navbar">
            <div class="logo">MovieHub</div>
            <div class="search-bar">
                <form action="" method="GET">
                    <input type="text" id="searchInput" name="search" placeholder="Dizi ve Film Ara..." value="<?php echo $searchTerm; ?>">
                    <button type="submit">🔍</button>
                </form>
            </div>
            <div class="menu">
                <a href="#">Filmler</a>
                <a href="#">Diziler</a>
                <a href="#">İlk 10</a>
                <a href="login.html">Giriş Yap</a>
            </div>
        </div>
    </header>

    <!-- Arama Sonuçları -->
    <section class="search-results">
        <h2>Arama Sonuçları</h2>

        <?php
        if (isset($message)) {
            echo "<p>$message</p>";
        }

        if (!empty($films)) {
            echo "<div class='movie-gallery'>";
            foreach ($films as $film) {
                echo "<div class='movie-card'>";
                echo "<a href='film_detail.php?id=" . $film['id'] . "'><img src='poster/" . $film['poster'] . "' alt='" . $film['film_adi'] . "'></a>";
                echo "<a href='film_detail.php?id=" . $film['id'] . "'>" . $film['film_adi'] . "</a>";
                echo "</div>";
            }
            echo "</div>";
        }
        ?>
    </section>

    <script src="script.js"></script>
</body>
</html>