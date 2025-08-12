<?php
session_start();
include('baglanti.php');

// Hakkımızda tablosundaki logo bilgisini çekme
$sql_logo = "SELECT logo_satarı FROM hakkimizda WHERE id = 1";
$result_logo = $conn->query($sql_logo);
$logo_row = $result_logo->fetch_assoc();
$logo_resim = $logo_row['logo_satarı']; // Logo dosyasının adı

$search_query = isset($_GET['search']) ? $_GET['search'] : '';

// Kullanıcı kontrolü
$is_guest = !isset($_SESSION['kadi']) || !isset($_SESSION['id']);
$user_name = $is_guest ? "Misafir" : $_SESSION['kadi'];

$update_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kadi = $_POST['kadi'];
    $password = $_POST['password'];

    // Şifre gücü kontrolü
    if (strlen($password) < 8) {
        $update_message = "<span style='color: red;'>Şifre en az 8 karakter olmalıdır.</span>";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $update_message = "<span style='color: red;'>Şifre en az bir büyük harf içermelidir.</span>";
    } elseif (!preg_match("/[a-z]/", $password)) {
        $update_message = "<span style='color: red;'>Şifre en az bir küçük harf içermelidir.</span>";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $update_message = "<span style='color: red;'>Şifre en az bir rakam içermelidir.</span>";
    } else {

    // Kullanıcının mevcut bilgilerini almak için sorgu
    $sql = "SELECT email FROM kullanici WHERE kadi = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die('Prepare failed: ' . htmlspecialchars($conn->error));
    }

    $stmt->bind_param("s", $_SESSION['kadi']);
    $stmt->execute();
    $result = $stmt->get_result();
    $kullanici = $result->fetch_assoc();
    $stmt->close();

    // Şifreyi güvenli şekilde hash'le
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Kullanıcıyı veritabanında bul ve güncelle
    $sql = "UPDATE kullanici SET kadi = ?, password = ? WHERE kadi = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die('Prepare failed: ' . htmlspecialchars($conn->error));
    }

    $stmt->bind_param("sss", $kadi, $hashed_password, $_SESSION['kadi']);
    if ($stmt->execute()) {
        $update_message = "<span style='color: green;'>Bilgiler başarıyla güncellendi.</span>";
        $_SESSION['kadi'] = $kadi; // Oturumdaki kullanıcı adını güncelle
    } else {
        $update_message = "Güncelleme sırasında bir hata oluştu: " . htmlspecialchars($stmt->error);
    }

    $stmt->close();
    } // else bloğunun kapanışı
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilgileri Güncelle</title>
    <link rel="stylesheet" href="style/change_credentials.css">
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
            <a href="main.php">Anasayfa</a>
            <a href="hesabim.php">Hesabım</a>
            <span><?php echo $user_name; ?></span> <!-- Kullanıcı adı -->
            <a href="logout.php">Çıkış</a>
        </div>
    </div>

    <div class="main-content">
        <h1>Bilgileri Güncelle</h1>
        <div class="login-wrapper">
            <?php if ($update_message): ?>
                <p><?php echo $update_message; ?></p>
            <?php endif; ?>
            <form action="change_credentials.php" method="POST">
                <div class="input-group">
                    <label for="kadi">Kullanıcı Adı:</label>
                    <input type="text" id="kadi" name="kadi" required>
                </div>
                <div class="input-group">
                    <label for="password">Şifre:</label>
                    <input type="password" id="password" name="password" required>
                    <small style="color: #666; font-size: 12px; display: block; margin-top: 5px;">
                        Şifre en az 8 karakter olmalı ve büyük harf, küçük harf ve rakam içermelidir.
                    </small>
                </div>
                <button type="submit">Güncelle</button>
            </form>
        </div>
    </div>
</body>
</html>