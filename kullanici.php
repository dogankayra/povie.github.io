<?php
session_start();
include('baglanti.php');

// Kullanıcıları veritabanından al
$sql = "SELECT * FROM kullanici";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Listesi</title>
    <style>
              /* Gövde (body) elemanı için stil ayarları */
              body {
            font-family: Arial, sans-serif; /* Yazı tipi ayarla */
            background-color: #f4f4f4; /* Arka plan rengini açık gri yap */
            margin: 0; /* Varsayılan margin değerini sıfırla */
            padding: 0; /* Varsayılan padding değerini sıfırla */
        }

        /* Konteyner (container) sınıfı için stil ayarları */
        .container {
            width: 90%; /* Genişliği %90 yap */
            margin: 20px auto; /* Üstten ve alttan 20px boşluk bırak, ortala */
            background-color: #fff; /* Arka plan rengini beyaz yap */
            padding: 20px; /* İçerik etrafında 20px boşluk bırak */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Hafif gölge ekle */
            border-radius: 8px; /* Kenarları yuvarlat */
        }

        /* Tablo (table) elemanı için stil ayarları */
        table {
            width: 100%; /* Genişliği tam yap */
            border-collapse: collapse; /* Kenarlıkları birleştir */
            margin-bottom: 20px; /* Alt boşluk bırak */
        }

        /* Tablo, başlık (th) ve hücre (td) elemanları için kenarlık ayarları */
        table, th, td {
            border: 1px solid #ddd; /* Açık gri kenarlık ekle */
        }

        /* Başlık (th) ve hücre (td) elemanları için stil ayarları */
        th, td {
            padding: 12px; /* İçerik etrafında 12px boşluk bırak */
            text-align: left; /* Metni sola hizala */
        }

        /* Başlık (th) elemanı için stil ayarları */
        th {
            background-color: #f2f2f2; /* Arka plan rengini açık gri yap */
        }

        /* Çift sıra (even) için stil ayarları */
        tr:nth-child(even) {
            background-color: #f9f9f9; /* Arka plan rengini çok açık gri yap */
        }
        /* Sol tarafta 5px boşluk bırak */
        .container {
            padding-left: 5px; /* Sol tarafta 5px boşluk bırak */
        }
        /* Satır (tr) hover durumu için stil ayarları */
        tr:hover {
            background-color: #f1f1f1; /* Hover durumunda arka plan rengini açık gri yap */
        }

        /* İşlem bağlantıları (actions) için stil ayarları */
        .actions a {
            text-decoration: none; /* Alt çizgiyi kaldır */
            color: #fff; /* Yazı rengini beyaz yap */
            padding: 8px 12px; /* İçerik etrafında 8px üst-alt, 12px sağ-sol boşluk bırak */
            border-radius: 4px; /* Kenarları yuvarlat */
            margin-right: 5px; /* Sağdan 5px boşluk bırak */
            margin-left: 5px; /* Sağdan 5px boşluk bırak */

        }

        /* Silme bağlantısı (delete) için stil ayarları */
        .actions .delete {
            background-color: #e74c3c; /* Arka plan rengini kırmızı yap */
        }

        /* Silme bağlantısı hover durumu için stil ayarları */
        .actions .delete:hover {
            background-color: rgb(128, 27, 16); /* Hover durumunda arka plan rengini koyu kırmızı yap */
        }

        /* Güncelleme bağlantısı (update) için stil ayarları */
        .actions .update {
            background-color: #3498db; /* Arka plan rengini mavi yap */
        }

        /* Güncelleme bağlantısı hover durumu için stil ayarları */
        .actions .update:hover {
            background-color: #2980b9; /* Hover durumunda arka plan rengini koyu mavi yap */
        }
    </style>
</head>
<body>
    <h1>Kullanıcı Listesi</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Kullanıcı Adı</th>
                <th>Email</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['kadi']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td class="actions">
                        <a href="kullanici_guncelle.php?id=<?php echo $row['id']; ?>" class="update">Güncelle</a>
                        <a href="kullanici_sil.php?id=<?php echo $row['id']; ?>" class="delete">Sil</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>