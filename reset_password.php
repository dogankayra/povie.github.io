<?php
date_default_timezone_set('Europe/Istanbul');
include 'baglanti.php';
include 'security.php';

// Oturum zaten başlatıldı mı kontrol et
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['request_reset'])) {
        // Şifre sıfırlama isteği
        $email = $_POST['email'];
        
        // Email formatını kontrol et
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Geçerli bir email adresi girin.";
        } else {
            // Kullanıcı var mı kontrol et
            $sql = "SELECT * FROM kullanici WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                // Güvenli token oluştur
                $reset_token = generateSecureToken();
                $token_expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                // Token'ı veritabanına kaydet
                $sql_update = "UPDATE kullanici SET reset_token = ?, reset_token_expiry = ? WHERE email = ?";
                $stmt_update = $conn->prepare($sql_update);
                $stmt_update->bind_param("sss", $reset_token, $token_expiry, $email);
                
                if ($stmt_update->execute()) {
                    $reset_link = "http://localhost/proje/reset_password.php?token=" . $reset_token;
                    $message = "Şifre sıfırlama linki email adresinize gönderildi.<br>
                    <a href='$reset_link'>Buraya tıklayarak şifre sıfırlama formuna gidebilirsiniz (Test için)</a>";
                } else {
                    $error = "Şifre sıfırlama isteği gönderilemedi.";
                }
                
                $stmt_update->close();
            } else {
                $message = "Şifre sıfırlama linki email adresinize gönderildi.";
            }
            
            $stmt->close();
        }
    } elseif (isset($_POST['reset_password'])) {
        // Şifre sıfırlama
        $token = $_POST['token'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if ($new_password !== $confirm_password) {
            $error = "Şifreler eşleşmiyor.";
        } elseif (strlen($new_password) < 8) {
            $error = "Şifre en az 8 karakter olmalıdır.";
        } else {
            // Token'ı kontrol et
            $sql = "SELECT * FROM kullanici WHERE reset_token = ? AND reset_token_expiry > NOW()";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $token);
            $stmt->execute();
            $result = $stmt->get_result();

            // DEBUG: Token ve expiry'yi ekrana yazdır
            if ($result->num_rows == 0) {
                $debug_sql = "SELECT reset_token, reset_token_expiry FROM kullanici WHERE reset_token = ?";
                $debug_stmt = $conn->prepare($debug_sql);
                $debug_stmt->bind_param("s", $token);
                $debug_stmt->execute();
                $debug_result = $debug_stmt->get_result();
                if ($debug_result->num_rows > 0) {
                    $row = $debug_result->fetch_assoc();
                    $error .= "<br>Token bulundu! Expiry: " . $row['reset_token_expiry'] . "<br>Şu anki zaman: " . date('Y-m-d H:i:s');
                } else {
                    $error .= "<br>Token hiç bulunamadı!";
                }
                $debug_stmt->close();
            }
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                
                // Yeni şifreyi hash'le
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                
                // Şifreyi güncelle ve token'ı temizle
                $sql_update = "UPDATE kullanici SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE id = ?";
                $stmt_update = $conn->prepare($sql_update);
                $stmt_update->bind_param("si", $hashed_password, $user['id']);
                
                if ($stmt_update->execute()) {
                    $message = "Şifreniz başarıyla güncellendi. Şimdi giriş yapabilirsiniz.";
                } else {
                    $error = "Şifre güncellenirken hata oluştu.";
                }
                
                $stmt_update->close();
            } else {
                $error = "Geçersiz veya süresi dolmuş token.";
            }
            
            $stmt->close();
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Şifre Sıfırla - Povie</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="email"], input[type="password"], input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .message {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Şifre Sıfırla</h1>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if (!isset($_GET['token'])): ?>
            <!-- Şifre sıfırlama isteği formu -->
            <form method="post">
                <div class="form-group">
                    <label for="email">Email Adresiniz:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <button type="submit" name="request_reset">Şifre Sıfırlama Linki Gönder</button>
            </form>
        <?php else: ?>
            <!-- Şifre sıfırlama formu -->
            <form method="post">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($_GET['token']); ?>">
                <div class="form-group">
                    <label for="new_password">Yeni Şifre:</label>
                    <input type="password" id="new_password" name="new_password" required>
                    <small style="color: #666;">En az 8 karakter olmalı</small>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Şifre Tekrar:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" name="reset_password">Şifreyi Güncelle</button>
            </form>
        <?php endif; ?>
        
        <div class="back-link">
            <a href="login.php">← Giriş sayfasına dön</a>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>