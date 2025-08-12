<?php
session_start();
include('baglanti.php'); // Veritabanı bağlantısı
include('security.php'); // Güvenlik fonksiyonları

// Kullanıcı adı ve ID kontrolü
if (!isset($_SESSION['kadi']) || !isset($_SESSION['id'])) {
    header("Location: login.php"); // Eğer oturum yoksa, login sayfasına yönlendir
    exit();
}

$kullanici_id = $_SESSION['id']; // Kullanıcı ID'sini oturumdan al

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CSRF token kontrolü
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        echo "<div style='color: red; text-align: center; margin-bottom: 20px;'>Güvenlik hatası! Lütfen sayfayı yenileyin.</div>";
        exit();
    }
    
    $new_username = $_POST['new_username'];
    $new_password = $_POST['new_password'];

    // Şifre gücü kontrolü
    if (strlen($new_password) < 8) {
        echo "<div style='color: red; text-align: center; margin-bottom: 20px;'>Şifre en az 8 karakter olmalıdır.</div>";
    } elseif (!preg_match("/[A-Z]/", $new_password)) {
        echo "<div style='color: red; text-align: center; margin-bottom: 20px;'>Şifre en az bir büyük harf içermelidir.</div>";
    } elseif (!preg_match("/[a-z]/", $new_password)) {
        echo "<div style='color: red; text-align: center; margin-bottom: 20px;'>Şifre en az bir küçük harf içermelidir.</div>";
    } elseif (!preg_match("/[0-9]/", $new_password)) {
        echo "<div style='color: red; text-align: center; margin-bottom: 20px;'>Şifre en az bir rakam içermelidir.</div>";
    } else {
        // Kullanıcı adı ve şifre güncelleme
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE kullanici SET kadi = ?, password = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $new_username, $hashed_password, $kullanici_id);

        if ($stmt->execute()) {
            echo "<div style='color: green; text-align: center; margin-bottom: 20px;'>Kullanıcı adı ve şifre başarıyla güncellendi!</div>";
        } else {
            echo "<div style='color: red; text-align: center; margin-bottom: 20px;'>Güncelleme sırasında bir hata oluştu: " . htmlspecialchars($stmt->error) . "</div>";
        }

        $stmt->close();
    }
} else {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        echo "<div style='color: red; text-align: center; margin-bottom: 20px;'>Lütfen tüm alanları doldurun.</div>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Adı/Şifre Değiştir</title>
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
        }
        .container {
            width: 300px;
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
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #3498db;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kullanıcı Adı/Şifre Değiştir</h2>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo createCSRFToken(); ?>">
            <label for="new_username">Yeni Kullanıcı Adı:</label>
            <input type="text" id="new_username" name="new_username" required>

            <label for="new_password">Yeni Şifre:</label>
            <input type="password" id="new_password" name="new_password" required>
            <small style="color: #666; font-size: 12px; display: block; margin-bottom: 20px;">
                Şifre en az 8 karakter olmalı ve büyük harf, küçük harf ve rakam içermelidir.
            </small>

            <button type="submit">Güncelle</button>
        </form>
    </div>
    <script src="script.js"></script>
</body>
</html>