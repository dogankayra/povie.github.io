<?php
// Veritabanı bağlantısı
include('baglanti.php');

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Veritabanı bağlantısı başarısız: " . $conn->connect_error);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            width: 200px;
            height: 100vh;
            background-color: #2c3e50;
            color: white;
            position: fixed;
            display: flex;
            flex-direction: column;
            padding: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            margin: 10px 0;
            padding: 10px;
            display: block;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background-color: #34495e;
        }
        .main-content {
            margin-left: 220px;
            padding: 20px;
        }
        .header {
            height: 50px;
            background-color: #ecf0f1;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 20px;
        }
        .logout-button {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        .logout-button:hover {
            background-color: rgb(128, 27, 16);
        }
    </style>
</head>
<body>
<div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="?action=liste">Filmleri Listele</a>
        <a href="?action=ekle">Film Ekle</a>
        <a href="?action=kullanici">Kullanıcı İşlemleri</a>
        <a href="?action=hakkimizda">Hakkımızda</a>
        <a href="?action=haber_liste">Haber Listesi</a>
        <a href="?action=news">Haber Ekle</a>
    </div>
    <div class="main-content">
        <div class="header">
            <button class="logout-button" onclick="logout()">Çıkış</button>
        </div>
        <div class="content">
            <?php
            if (isset($_GET['action'])) {
                switch ($_GET['action']) {
                    case 'liste':
                        include 'filmliste.php'; // Film listeleme işlemi için sayfa
                        break;
                    case 'ekle':
                        include 'filmekle.php'; // Film ekleme işlemi için sayfa
                        break;
                    case 'kullanici':
                        include 'kullanici.php'; // Kullanıcı düzenleme işlemi için sayfa
                        break;
                    case 'hakkimizda':
                        include 'hakkimizda.php'; // Hakkımızda bilgilerini güncelleme işlemi için sayfa
                        break;
                        case 'haber_liste':
                            include 'haber_liste.php'; // Haberler bilgilerini listeleme işlemi için sayfa
                            break;
                    case 'news':
                        include 'news.php'; // Haberler bilgilerini güncelleme işlemi için sayfa
                        break;
                    default:
                        echo "<p>Geçersiz işlem!</p>";
                }
            } else {
                echo "<p>Lütfen sol menüden bir işlem seçin.</p>";
            }
            ?>
        </div>
    </div>

    <script>
        function logout() {
            window.location.href = 'logout.php';
        }
    </script>
</body>
</html>