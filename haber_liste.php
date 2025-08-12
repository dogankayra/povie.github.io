<?php
include('baglanti.php'); // Veritabanı bağlantısı

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Haberleri veritabanından çek
$sql = "SELECT id, haber_ismi, haber_konusu, resim FROM haberler";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Haber Listesi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
        }
        .sidebar {
            width: 200px;
            background-color: #2c3e50;
            color: #fff;
            height: 100vh;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            margin: 10px 0;
        }
        .sidebar a:hover {
            background-color: #34495e;
            padding-left: 10px;
        }
        .container {
            margin-left: 130px;
            width: calc(100% - 220px);
            max-width: 1400px;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #3498db;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        a {
            color: #3498db;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .button1 {
            padding: 8px 16px;
            background-color: #3498db;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }
        .button1:hover {
            background-color: #2980b9;
        }

        .button {
            padding: 8px 16px;
            background-color: #e74c3c;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }
        .button:hover {
            background-color: rgb(128, 27, 16);
        }
        .resim {
            width: 100px;
            height: auto;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="admin.php?action=liste">Filmleri Listele</a>
        <a href="admin.php?action=ekle">Film Ekle</a>
        <a href="admin.php?action=kullanici">Kullanıcı İşlemleri</a>
        <a href="admin.php?action=hakkimizda">Hakkımızda</a>
        <a href="admin.php?action=haber_liste">Haber Listesi</a>
        <a href="admin.php?action=news">Haber Ekle</a>
    </div>
    <div class="container">
        <h1>Haber Listesi</h1>
        <table>
            <tr>
                <th>Başlık</th>
                <th>İçerik</th>
                <th>Resim</th>

                <th>Güncelle</th>
                <th>Sil</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["haber_ismi"] . "</td>";
                    echo "<td>" . $row["haber_konusu"] . "</td>";
                    echo "<td><img src='haber/" . $row['resim'] . "' alt='" . $row['haber_ismi'] . "' class='resim'></td>";

                    echo "<td><a href='haber_guncelle.php?id=" . $row["id"] . "' class='button1'>Güncelle</a></td>";
                    echo "<td><a href='haber_sil.php?id=" . $row["id"] . "' class='button'>Sil</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Hiç haber bulunamadı</td></tr>";
            }
            $conn->close();
            ?>
        </table>
    </div>
</body>
</html>