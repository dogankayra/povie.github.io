<?php
include('baglanti.php');
session_start();

// Hata raporlamayı etkinleştir
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $film_id = $_POST['film_id'];
    $film_adi = $_POST['film_adi'];
    $tarih = $_POST['tarih'];
    $yönetmen = $_POST['yönetmen'];
    $tür = $_POST['tür'];
    $konu = $_POST['konu'];
    $fragman = $_POST['fragman'];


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
    


   

    // Film bilgilerini güncelleme
    if ($poster) {
        // Poster varsa
        $sql = "UPDATE filmler SET film_adi = ?, tarih = ?, yönetmen = ?, tür = ?, konu = ?, fragman = ?, poster = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $film_adi, $tarih, $yönetmen, $tür, $konu, $fragman, $poster, $film_id);
    } else {
        // Poster yoksa
        $sql = "UPDATE filmler SET film_adi = ?, tarih = ?, yönetmen = ?, tür = ?, konu = ?, fragman = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $film_adi, $tarih, $yönetmen, $tür, $konu, $fragman, $film_id);
    }

    if ($stmt->execute()) {
        // Güncelleme başarılı olduğunda sayfayı yeniden yönlendir
        header("Location: filmgüncel.php?id=$film_id&success=1");
        exit();
    } else {
        echo "Hata: " . $stmt->error;
    }

    $stmt->close();
} else if (isset($_GET['id'])) {
    $film_id = $_GET['id'];
    $sql = "SELECT * FROM filmler WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $film_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $film = $result->fetch_assoc();
    $stmt->close();
} else {
    echo "Güncellenecek film ID'si belirtilmedi.";
    exit();
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Film Güncelle</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative; /* Geri dön butonu için gerekli */
        }
        .container {
            width: 80%;
            max-width: 800px;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
        }
        input[type="text"], input[type="date"], input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            width: auto;
            padding: 8px 16px;
            background-color: #3498db;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #2980b9;
        }
        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            background-color: #e74c3c;
            color: #fff;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }
        .back-button:hover {
            background-color: rgb(128, 27, 16);
        }
    </style>
</head>
<body>
<a href="admin.php?action=liste" class="back-button">Geri Dön</a>
<div class="container">
        <h2>Film Güncelle</h2>
        <?php if (isset($_GET['success'])): ?>
            <p style="color: green; text-align: center;">Film başarıyla güncellendi!</p>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="film_id" value="<?php echo htmlspecialchars($film['id']); ?>">
            <label for="film_adi">Film Adı:</label>
            <input type="text" id="film_adi" name="film_adi" value="<?php echo htmlspecialchars($film['film_adi']); ?>" required>

            <label for="tarih">Tarih:</label>
            <input type="date" id="tarih" name="tarih" value="<?php echo htmlspecialchars($film['tarih']); ?>" required>

            <label for="yönetmen">Yönetmen:</label>
            <input type="text" id="yönetmen" name="yönetmen" value="<?php echo htmlspecialchars($film['yönetmen']); ?>">
            
            <label for="konu">Konu:</label>
            <textarea id="konu" name="konu" required><?php echo htmlspecialchars($film['konu']); ?></textarea>

            <label for="tür">Tür:</label>
            <input type="text" id="tür" name="tür" value="<?php echo htmlspecialchars($film['tür']); ?>">

            <label for="fragman">Fragman:</label>
            <input type="text" id="fragman" name="fragman" value="<?php echo htmlspecialchars($film['fragman']); ?>">


            <label for="poster">Poster Seçin:</label>
            <input type="file" id="poster" name="poster" accept="image/*">

            <button type="submit">Güncelle</button>
        </form>
    </div>
</body>
</html>