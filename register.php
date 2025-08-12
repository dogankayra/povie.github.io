<?php
include 'baglanti.php';
session_start();

// Hakkımızda tablosundaki logo bilgisini çekme
$sql_logo = "SELECT logo_satarı FROM hakkimizda WHERE id = 1";
$result_logo = $conn->query($sql_logo);
$logo_row = $result_logo->fetch_assoc();
$logo_resim = $logo_row['logo_satarı']; // Logo dosyasının adı

$search_query = isset($_GET['search']) ? $_GET['search'] : '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Şifre gücü kontrolü
    if (strlen($password) < 8) {
        $error = "Şifre en az 8 karakter olmalıdır.";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $error = "Şifre en az bir büyük harf içermelidir.";
    } elseif (!preg_match("/[a-z]/", $password)) {
        $error = "Şifre en az bir küçük harf içermelidir.";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $error = "Şifre en az bir rakam içermelidir.";
    } else {
        // Kullanıcı adı veya email zaten var mı kontrol et
    $sql_check = "SELECT * FROM kullanici WHERE kadi = ? OR email = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("ss", $username, $email);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        $error = "Kullanıcı adı veya email zaten mevcut.";
    } else {
        // Şifreyi güvenli şekilde hash'le
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Yeni kullanıcıyı ekle
        $sql_insert = "INSERT INTO kullanici (kadi, email, password) VALUES (?, ?, ?)";
        $stmt_insert = $conn->prepare($sql_insert);

        if ($stmt_insert === false) {
            die('Prepare failed: ' . htmlspecialchars($conn->error));
        }

        $stmt_insert->bind_param("sss", $username, $email, $hashed_password);
        if ($stmt_insert->execute()) {
            $_SESSION['kadi'] = $username;
            header("Location: main.php");
            exit();
        } else {
            $error = "Kayıt işlemi başarısız.";
        }
    }

    $stmt_check->close();
    $stmt_insert->close();
    } // else bloğunun kapanışı
} // if bloğunun kapanışı

$conn->close();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol</title>
    <link rel="stylesheet" href="style/register.css">
    <script src="script.js"></script>
</head>
<body>
    <div class="navbar">
    <div class="logo" onclick="location.href='main.php'">
    Povie
            <?php if ($logo_resim): ?>
                <img src="logo/<?php echo htmlspecialchars($logo_resim); ?>" alt="Logo">
            <?php else: ?>
                <p>Logo bulunamadı.</p>
            <?php endif; ?>
        </div>        <div class="menu">
            <a href="main.php">Ana Sayfa</a>
            <a href="hak.php">Hakkında</a>
        </div>
    </div>

    <div class="main-content">
        <h1>Kayıt Ol</h1>
        <div class="register-wrapper">
            <form action="register.php" method="post">
                <div class="input-group">
                    <label for="username">Kullanıcı Adı:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="input-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="input-group">
                    <label for="password">Şifre:</label>
                    <input type="password" id="password" name="password" required>
                    <small style="color: #666; font-size: 12px;">
                        Şifre en az 8 karakter olmalı ve büyük harf, küçük harf ve rakam içermelidir.
                    </small>
                </div>
                <button type="submit">Kayıt Ol</button>
                <?php if (isset($error)): ?>
                    <p class="error"><?php echo $error; ?></p>
                <?php endif; ?>
            </form>
            <p>Zaten bir hesabınız var mı? <a href="login.php">Giriş Yap</a></p>
        </div>
    </div>
</body>
</html>