<?php
session_start();
include('baglanti.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $username = $_POST['kadi'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($password)) {
        // Şifreyi güncelle
        $sql = "UPDATE kullanici SET kadi = ?, email = ?, password = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            die('Prepare failed: ' . htmlspecialchars($conn->error));
        }

        $stmt->bind_param("sssi", $username, $email, $password, $id);
    } else {
        // Şifreyi güncelleme
        $sql = "UPDATE kullanici SET kadi = ?, email = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            die('Prepare failed: ' . htmlspecialchars($conn->error));
        }

        $stmt->bind_param("ssi", $username, $email, $id);
    }

    if ($stmt->execute()) {
        header("Location: admin.php");
        exit();
    } else {
        $error = "Güncelleme işlemi başarısız.";
    }

    $stmt->close();
} else {
    $id = $_GET['id'];
    $sql = "SELECT * FROM kullanici WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die('Prepare failed: ' . htmlspecialchars($conn->error));
    }

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $kullanici = $result->fetch_assoc();
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Güncelle</title>
    <style>
        /* Genel gövde stili */
        body {
            font-family: Arial, sans-serif; /* Yazı tipi */
            background-color: #f4f4f4; /* Arka plan rengi */
            margin: 0; /* Kenar boşluklarını kaldır */
            padding: 0; /* Dolgu boşluklarını kaldır */
            display: flex; /* Flexbox düzeni */
            justify-content: center; /* Yatayda ortala */
            align-items: center; /* Dikeyde ortala */
            height: 100vh; /* Tam ekran yüksekliği */
            position: relative; /* Konumlandırma için gerekli */
        }
        /* Konteyner stili */
        .container {
            width: 400px; /* Genişlik */
            background-color: #fff; /* Arka plan rengi */
            padding: 20px; /* İç dolgu */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Gölge efekti */
            border-radius: 8px; /* Kenar yuvarlama */
        }
        /* Başlık stili */
        h2 {
            margin-bottom: 20px; /* Alt boşluk */
            color: #333; /* Yazı rengi */
        }
        /* Etiket stili */
        label {
            display: block; /* Blok düzeni */
            margin-bottom: 8px; /* Alt boşluk */
            color: #555; /* Yazı rengi */
        }
        /* Giriş alanı stili */
        input[type="text"], input[type="password"], input[type="email"] {
            width: 100%; /* Tam genişlik */
            padding: 10px; /* İç dolgu */
            margin-bottom: 20px; /* Alt boşluk */
            border: 1px solid #ddd; /* Kenar stili */
            border-radius: 4px; /* Kenar yuvarlama */
        }
        /* Buton stili */
        button {
            width: auto; /* Otomatik genişlik */
            padding: 8px 16px; /* İç dolgu */
            background-color: #3498db; /* Arka plan rengi */
            color: #fff; /* Yazı rengi */
            border: none; /* Kenar stili yok */
            border-radius: 4px; /* Kenar yuvarlama */
            cursor: pointer; /* İmleç stili */
        }
        /* Buton hover efekti */
        button:hover {
            background-color: #2980b9; /* Hover arka plan rengi */
        }
        /* Admin sayfasına dön butonu stili */
        .back-button {
            position: absolute; /* Mutlak konumlandırma */
            top: 20px; /* Üstten boşluk */
            left: 20px; /* Soldan boşluk */
            background-color: #e74c3c; /* Arka plan rengi */
            color: #fff; /* Yazı rengi */
            padding: 8px 16px; /* İç dolgu */
            border: none; /* Kenar stili yok */
            border-radius: 4px; /* Kenar yuvarlama */
            cursor: pointer; /* İmleç stili */
            text-decoration: none; /* Alt çizgiyi kaldır */
        }
        .back-button:hover {
            background-color: rgb(128, 27, 16); /* Hover arka plan rengi */
        }
    </style>
</head>
<body>
<a href="admin.php?action=kullanici" class="back-button">Geri Dön</a>
<div class="container">
        <h2>Kullanıcı Güncelle</h2>
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($kullanici['id']); ?>">
            <label for="kadi">Kullanıcı Adı:</label>
            <input type="text" id="kadi" name="kadi" value="<?php echo htmlspecialchars($kullanici['kadi']); ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($kullanici['email']); ?>" required>

            <label for="password">Yeni Şifre (değiştirmek istemiyorsanız boş bırakın):</label>
            <input type="password" id="password" name="password">

            <button type="submit">Güncelle</button>
        </form>
    </div>
</body>
</html>