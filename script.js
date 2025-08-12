// Arama çubuğundaki değer ile arama yapma işlemi
function searchMovies() {
    const query = document.getElementById("searchInput").value;
    if (query) {
        window.location.href = "filmler.php?search=" + encodeURIComponent(query);
        return false; // Formun varsayılan gönderimini engelle
    } else {
        alert("Lütfen bir arama terimi giriniz.");
        return false; // Formun varsayılan gönderimini engelle
    }
}

// Şifre göster-gizle fonksiyonu
function togglePasswordVisibility(inputId, buttonId) {
    const passwordInput = document.getElementById(inputId);
    const toggleButton = document.getElementById(buttonId);
    
    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        toggleButton.innerHTML = "🙈";
        toggleButton.style.backgroundColor = "rgba(52, 152, 219, 0.9)";
        toggleButton.style.borderColor = "#3498db";
        toggleButton.style.color = "white";
        toggleButton.style.boxShadow = "0 2px 8px rgba(52, 152, 219, 0.3)";
    } else {
        passwordInput.type = "password";
        toggleButton.innerHTML = "👁️";
        toggleButton.style.backgroundColor = "rgba(255, 255, 255, 0.9)";
        toggleButton.style.borderColor = "#ddd";
        toggleButton.style.color = "#333";
        toggleButton.style.boxShadow = "0 2px 4px rgba(0, 0, 0, 0.1)";
    }
}

// Sayfa yüklendiğinde tüm şifre alanlarına göster-gizle butonu ekle
document.addEventListener('DOMContentLoaded', function() {
    // Tüm şifre alanlarını bul
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    
    passwordInputs.forEach(function(input) {
        // Eğer zaten bir toggle butonu yoksa ekle
        if (!input.nextElementSibling || !input.nextElementSibling.classList.contains('password-toggle')) {
            // Toggle butonu oluştur
            const toggleButton = document.createElement('button');
            toggleButton.type = 'button';
            toggleButton.className = 'password-toggle';
            toggleButton.innerHTML = '👁️';
            toggleButton.style.cssText = `
                position: absolute;
                right: 0px;
                top: 50%;
                transform: translateY(-50%);
                background-color: rgba(255, 255, 255, 0.9);
                color: #333;
                border: 1px solid #ddd;
                border-radius: 6px;
                padding: 6px 8px;
                font-size: 18px;
                cursor: pointer;
                z-index: 10;
                transition: all 0.2s ease;
                width: 40px;
                height: 40px;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                margin-top: -2px;
            `;
            
            // Input container'ı oluştur
            const container = document.createElement('div');
            container.style.position = 'relative';
            container.style.display = 'inline-block';
            container.style.width = '100%';
            
            // Input'u container'a taşı
            input.parentNode.insertBefore(container, input);
            container.appendChild(input);
            container.appendChild(toggleButton);
            
            // Click event ekle
            toggleButton.addEventListener('click', function() {
                togglePasswordVisibility(input.id, toggleButton.id);
            });
            
            // Unique ID'ler ver
            input.id = input.id || 'password_' + Math.random().toString(36).substr(2, 9);
            toggleButton.id = 'toggle_' + input.id;
        }
    });
});