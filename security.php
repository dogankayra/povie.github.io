<?php
/**
 * Güvenlik fonksiyonları
 * Rate limiting, giriş denemelerini sınırlama
 */

// Rate limiting için session başlat
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Giriş denemelerini kontrol et
 * @param int $max_attempts Maksimum deneme sayısı
 * @param int $lockout_time Kilit süresi (saniye)
 * @return bool Giriş yapılabilir mi?
 */
function checkLoginAttempts($max_attempts = 5, $lockout_time = 300) {
    $current_time = time();
    
    // İlk deneme
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = 0;
        $_SESSION['first_attempt'] = $current_time;
        return true;
    }
    
    // Kilit süresi dolmuş mu kontrol et
    if (isset($_SESSION['first_attempt']) && 
        ($current_time - $_SESSION['first_attempt']) > $lockout_time) {
        // Kilit süresi dolmuş, sıfırla
        $_SESSION['login_attempts'] = 0;
        $_SESSION['first_attempt'] = $current_time;
        return true;
    }
    
    // Maksimum deneme sayısına ulaşıldı mı?
    if ($_SESSION['login_attempts'] >= $max_attempts) {
        return false;
    }
    
    return true;
}

/**
 * Giriş denemesini kaydet
 */
function recordLoginAttempt() {
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = 0;
        $_SESSION['first_attempt'] = time();
    }
    
    $_SESSION['login_attempts']++;
}

/**
 * Başarılı giriş sonrası denemeleri sıfırla
 */
function resetLoginAttempts() {
    unset($_SESSION['login_attempts']);
    unset($_SESSION['first_attempt']);
}

/**
 * Kalan kilit süresini hesapla
 * @return int Kalan süre (saniye)
 */
function getRemainingLockoutTime() {
    if (!isset($_SESSION['first_attempt']) || !isset($_SESSION['login_attempts'])) {
        return 0;
    }
    
    $current_time = time();
    $lockout_time = 300; // 5 dakika
    
    if ($_SESSION['login_attempts'] >= 5) {
        $elapsed = $current_time - $_SESSION['first_attempt'];
        $remaining = $lockout_time - $elapsed;
        return max(0, $remaining);
    }
    
    return 0;
}

/**
 * Güvenli token oluştur
 * @return string Güvenli token
 */
function generateSecureToken() {
    return bin2hex(random_bytes(32));
}

/**
 * CSRF token kontrolü
 * @param string $token Gönderilen token
 * @return bool Token geçerli mi?
 */
function validateCSRFToken($token) {
    if (!isset($_SESSION['csrf_token'])) {
        return false;
    }
    
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * CSRF token oluştur
 * @return string CSRF token
 */
function createCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = generateSecureToken();
    }
    
    return $_SESSION['csrf_token'];
}
?> 