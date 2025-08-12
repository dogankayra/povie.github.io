<?php
include 'baglanti.php';
include 'security.php';
session_start();

// Hakkımızda tablosundaki logo bilgisini çekme
$sql_logo = "SELECT logo_satarı FROM hakkimizda WHERE id = 1";
$result_logo = $conn->query($sql_logo);
$logo_row = $result_logo->fetch_assoc();
$logo_resim = $logo_row['logo_satarı']; // Logo dosyasının adı

$search_query = isset($_GET['search']) ? $_GET['search'] : '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['guest'])) {
        // Misafir olarak giriş yap
        $_SESSION['kadi'] = "Misafir";
        header("Location: main.php");
        exit();
    } else {
        // Rate limiting kontrolü
        if (!checkLoginAttempts()) {
            $remaining_time = getRemainingLockoutTime();
            $error = "Çok fazla başarısız giriş denemesi. Lütfen " . ceil($remaining_time / 60) . " dakika bekleyin.";
        } else {
            $username = $_POST['username'];
            $password = $_POST['password'];

        $sql = "SELECT * FROM kullanici WHERE kadi = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        // Eğer kullanıcı varsa
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            
            // Şifreyi güvenli şekilde kontrol et
            if (password_verify($password, $row['password'])) {
                $_SESSION['kadi'] = $row['kadi'];
                $_SESSION['id'] = $row['id']; // Kullanıcı ID'sini oturuma ekle

                // Admin kontrolü - şifre hash'lenmiş olmalı
                $admin_sql = "SELECT * FROM admin WHERE admin_ad = ?";
                $admin_stmt = $conn->prepare($admin_sql);
                $admin_stmt->bind_param("s", $username);
                $admin_stmt->execute();
                $admin_result = $admin_stmt->get_result();

                if ($admin_result->num_rows > 0) {
                    $admin_row = $admin_result->fetch_assoc();
                    if (password_verify($password, $admin_row['admin_sifre'])) {
                        resetLoginAttempts(); // Başarılı giriş sonrası denemeleri sıfırla
                        header("Location: admin.php");
                    } else {
                        header("Location: main.php");
                    }
                    exit();
                } else {
                    resetLoginAttempts(); // Başarılı giriş sonrası denemeleri sıfırla
                    header("Location: main.php");
                    exit();
                }
            } else {
                $error = "Geçersiz şifre.";
                recordLoginAttempt(); // Başarısız giriş denemesini kaydet
            }
        } else {
            $error = "Geçersiz kullanıcı adı.";
            recordLoginAttempt(); // Başarısız giriş denemesini kaydet
        }

        $stmt->close();
        } // else bloğunun kapanışı
    } // if bloğunun kapanışı
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap</title>
    <link rel="stylesheet" href="style/login.css">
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
        </div>    <div class="menu">
            <a href="main.php">Ana Sayfa</a>
            <a href="hak.php">Hakkımızda</a>
        </div>
    </div>

    <div class="main-content">
        <h1>Giriş Yap</h1>
        <div class="login-wrapper">
            <form action="login.php" method="post">
                <div class="input-group">
                    <label for="username">Kullanıcı Adı:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="input-group">
                    <label for="password">Şifre:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit">Giriş Yap</button>
                <?php if (isset($error)): ?>
                    <p class="error"><?php echo $error; ?></p>
                <?php endif; ?>
            </form>
           
            <p>Hesabınız yok mu? <a href="register.php">Kayıt Ol</a></p>
            <p><a href="reset_password.php">Şifremi Unuttum</a></p>
        </div>
    </div>
</body>
</html>