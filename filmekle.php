<?php
// Veritabanı bağlantısı
include('baglanti.php');

// Veritabanı bağlantısının doğru yapılmış olduğunu kontrol et
if ($conn === false) {
    die("Veritabanı bağlantısı başarısız: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Film bilgilerini al
    $film_adi = $_POST['film_adi'];
    $tarih = $_POST['tarih'];
    $yönetmen = $_POST['yönetmen'];
    $tür = $_POST['tür'];
    $konu = $_POST['konu']; 
    $fragman_kodu = $_POST['fragman'];  // Fragman kodunu al (örneğin: EXeTwQWrcwY)
    
    // YouTube embed URL'sini oluştur
    $fragman = 'https://www.youtube.com/embed/' . $fragman_kodu;  // Kodun başına embed URL'sini ekle

    
    
        // Resim dosyasını işleme
        if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
            // Dosya adı ve yolu
            $poster_name = $_FILES['poster']['name'];
            $poster_tmp = $_FILES['poster']['tmp_name'];
            $poster_ext = strtolower(pathinfo($poster_name, PATHINFO_EXTENSION));
    
            // Geçerli dosya türü (jpg, png, jpeg, vb.)
            $allowed_ext = array('jpg', 'jpeg', 'png', 'gif');
            if (in_array($poster_ext, $allowed_ext)) {
                $poster_new_name = uniqid('', true) . '.' . $poster_ext;
                $poster_path = 'poster/' . $poster_new_name;
    
                // Dosyayı hedef dizine taşı
                if (move_uploaded_file($poster_tmp, $poster_path)) {
                    $poster = $poster_new_name; // Sadece dosya adını sakla
                } else {
                    die("Resim yüklenirken bir hata oluştu.");
                }
            } else {
                die("Geçersiz dosya türü.");
            }
        }
    
    
   

    // Film bilgilerini veritabanına ekleme
    if ($poster) {
        $sql = "INSERT INTO filmler (film_adi, tarih, yönetmen, tür, konu, poster, fragman) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        // Eğer prepare başarılı değilse, hata mesajını göster
        if ($stmt === false) {
            die('SQL sorgusu hazırlanırken bir hata oluştu: ' . $conn->error);
        }

        $stmt->bind_param("sssssss", $film_adi, $tarih, $yönetmen, $tür, $konu, $poster, $fragman);  // 7 parametre
    } else {
        $sql = "INSERT INTO filmler (film_adi, tarih, yönetmen, tür, konu, fragman) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        // Eğer prepare başarılı değilse, hata mesajını göster
        if ($stmt === false) {
            die('SQL sorgusu hazırlanırken bir hata oluştu: ' . $conn->error);
        }

        $stmt->bind_param("ssssss", $film_adi, $tarih, $yönetmen, $tür, $konu, $fragman);  // 6 parametre
    }

    if ($stmt->execute()) {
        echo "Film başarıyla eklendi!";
    } else {
        echo "Hata: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>





<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Film Ekle</title>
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
      
        /* Başlık (h2) elemanı için stil ayarları */
        h2 {
            margin-bottom: 20px; /* Alt boşluk bırak */
            color: #fff; /* Yazı rengini koyu gri yap */
        }

        /* Etiket (label) elemanları için stil ayarları */
        label {
            display: block; /* Blok seviyesinde göster */
            margin-bottom: 8px; /* Alt boşluk bırak */
            color: #111; /* Yazı rengini orta gri yap */
        }

        /* Giriş (input) elemanları için stil ayarları */
        input[type="text"], input[type="date"], input[type="file"] {
            width: 98%; /* Genişliği tam yap */
            padding: 10px; /* İçerik etrafında 10px boşluk bırak */
            margin-bottom: 20px; /* Alt boşluk bırak */
            border: 1px solid #ddd; /* Açık gri kenarlık ekle */
            border-radius: 4px; /* Kenarları yuvarlat */
        }

        /* Buton (button) elemanı için stil ayarları */
        button {
            width: auto; /* Genişliği otomatik yap */
            padding: 8px 16px; /* İçerik etrafında 8px üst-alt, 16px sağ-sol boşluk bırak */
            background-color: #3498db; /* Arka plan rengini mavi yap */
            color: #fff; /* Yazı rengini beyaz yap */
            border: none; /* Kenarlık kaldır */
            border-radius: 4px; /* Kenarları yuvarlat */
            cursor: pointer; /* Fare imlecini işaretçi yap */
        }

        /* Buton hover durumu için stil ayarları */
        button:hover {
            background-color: #2980b9; /* Hover durumunda arka plan rengini koyu mavi yap */
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Film Ekle</h2>
        <form method="POST" enctype="multipart/form-data">
            <label for="film_adi">Film Adı:</label>
            <input type="text" id="film_adi" name="film_adi" required>

            <label for="tarih">Tarih:</label>
            <input type="date" id="tarih" name="tarih" required>

            <label for="yönetmen">Yönetmen:</label>
            <input type="text" id="yönetmen" name="yönetmen" required>

            <label for="konu">Konu:</label>
            <textarea id="konu" name="konu" required></textarea>


            <label for="tür">Tür:</label>
            <input type="text" id="tür" name="tür" required>

            <label for="fragman">Fragman Linki:</label>
            <input type="text" id="fragman" name="fragman" required>

            <label for="poster">Poster:</label>
            <input type="file" id="poster" name="poster" accept="image/*">

            <button type="submit">Ekle</button>
        </form>
    </div>
</body>
</html>