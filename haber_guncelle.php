<?php
session_start();
include('baglanti.php');

if (!isset($_GET['id'])) {
    die("Haber ID'si belirtilmedi.");
}

$haber_id = intval($_GET['id']);

// Haber bilgilerini veritabanından çek
$sql = "SELECT * FROM haberler WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $haber_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Haber bulunamadı.");
}

$haber = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['haber_guncelle'])) {
    // Güncellenmiş haber bilgilerini al
    $haber_ismi = $_POST['haber_ismi'];
    $haber_konusu = $_POST['haber_konusu'];
    $video_link = $_POST['video_link'];
    $resim = $haber['resim'];

    // Resim dosyasını işleme
    if (isset($_FILES['resim']) && $_FILES['resim']['error'] == 0) {
        // Dosya adı ve yolu
        $resim_name = $_FILES['resim']['name'];
        $resim_tmp = $_FILES['resim']['tmp_name'];
        $resim_ext = strtolower(pathinfo($resim_name, PATHINFO_EXTENSION));

        // Geçerli dosya türü (jpg, png, jpeg, vb.)
        $allowed_ext = array('jpg', 'jpeg', 'png', 'gif');
        if (in_array($resim_ext, $allowed_ext)) {
            $resim_new_name = uniqid('', true) . '.' . $resim_ext;
            $resim_path = 'haber/' . $resim_new_name;

            // Dosyayı hedef dizine taşı
            if (move_uploaded_file($resim_tmp, $resim_path)) {
                $resim = $resim_new_name; // Sadece dosya adını sakla
            } else {
                die("Resim yüklenirken bir hata oluştu.");
            }
        } else {
            die("Geçersiz dosya türü.");
        }
    }

    // Haber güncelleme sorgusu
    $sql = "UPDATE haberler SET haber_ismi = ?, haber_konusu = ?, resim = ?, video_link = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $haber_ismi, $haber_konusu, $resim, $video_link, $haber_id);

    if ($stmt->execute()) {
        echo "Haber başarıyla güncellendi.";
    } else {
        echo "Haber güncellenirken bir hata oluştu: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Haber Güncelle</title>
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
        input[type="text"], textarea, input[type="file"] {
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
        .success-message {
            color: green;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="main-content">
        <h1>Haber Güncelle</h1>
        <form action="haber_guncelle.php?id=<?php echo $haber_id; ?>" method="post" enctype="multipart/form-data">
            <label for="haber_ismi">Haber İsmi:</label>
            <input type="text" id="haber_ismi" name="haber_ismi" value="<?php echo htmlspecialchars($haber['haber_ismi']); ?>" required>
            
            <label for="haber_konusu">Haber Konusu:</label>
            <textarea id="haber_konusu" name="haber_konusu" required><?php echo htmlspecialchars($haber['haber_konusu']); ?></textarea>
            
            <label for="video_link">Video Linki:</label>
            <input type="text" id="video_link" name="video_link" value="<?php echo htmlspecialchars($haber['video_link']); ?>">
            
            <label for="resim">Resim:</label>
            <input type="file" id="resim" name="resim" accept="image/*">
            
            <button type="submit" name="haber_guncelle">Haber Güncelle</button>
        </form>
        <a href="admin.php?action=haber_liste" class="back-button">Geri Dön</a>
    </div>
</body>
</html>