# 🎬 Povie - Film Değerlendirme ve Haber Platformu Povie - Movie Review and News Platform

## Türkçe

Povie, film tutkunları için geliştirilmiş modern bir web platformudur. Kullanıcıların filmleri değerlendirebileceği, yorum yapabileceği, film haberlerini takip edebileceği ve kişiselleştirilmiş film önerileri alabileceği kapsamlı bir sistemdir.

## 🚀 Özellikler

### 🎭 Film Yönetimi
- **Film Listesi**: Tüm filmlerin kategorize edilmiş listesi
- **Film Detayları**: Her film için detaylı bilgi, poster ve kullanıcı yorumları
- **Film Arama**: Gelişmiş arama sistemi ile film bulma
- **Film Ekleme**: Admin paneli üzerinden yeni film ekleme
- **Film Güncelleme**: Mevcut film bilgilerini düzenleme
- **Film Silme**: Admin paneli üzerinden film kaldırma

### ⭐ Değerlendirme Sistemi
- **Puanlama**: 1-10 arası film puanlama
- **Yorum Sistemi**: Filmler hakkında yorum yapma
- **Top 10 Listesi**: En çok beğenilen filmler
- **Rastgele Film Önerisi**: Kişiselleştirilmiş film önerileri

### 📰 Haber Platformu
- **Film Haberleri**: Güncel film ve sinema haberleri
- **Haber Yönetimi**: Admin paneli üzerinden haber ekleme/düzenleme
- **Haber Yorumları**: Haberler hakkında yorum yapma
- **Görsel Destekli**: Her haber için görsel içerik

### 👤 Kullanıcı Yönetimi
- **Kayıt Sistemi**: Yeni kullanıcı kaydı
- **Giriş/Çıkış**: Güvenli oturum yönetimi
- **Profil Yönetimi**: Kullanıcı bilgilerini güncelleme
- **Şifre Değiştirme**: Güvenli şifre güncelleme

### 🔧 Admin Paneli
- **Film Yönetimi**: Film ekleme, düzenleme, silme
- **Haber Yönetimi**: Haber ekleme, düzenleme, silme
- **Kullanıcı Yönetimi**: Kullanıcı hesaplarını yönetme
- **İçerik Kontrolü**: Platform içeriğini moderasyon

## 📁 Proje Yapısı

### 🌐 Ana Dosyalar
- **`index.php`** - Ana giriş sayfası ve kullanıcı kimlik bilgileri güncelleme
- **`main.php`** - Ana sayfa, en son eklenen ve popüler filmler
- **`config.php`** - Veritabanı bağlantı ayarları
- **`baglanti.php`** - Veritabanı bağlantı fonksiyonları

### 🎬 Film Modülü
- **`film.php`** - Film detay sayfası, puanlama ve yorum sistemi
- **`filmler.php`** - Tüm filmlerin listelendiği sayfa
- **`filmliste.php`** - Film listesi yönetimi
- **`filmekle.php`** - Yeni film ekleme formu
- **`filmgüncel.php`** - Film bilgilerini güncelleme
- **`filmsil.php`** - Film silme işlemi
- **`rastgele_film.php`** - Rastgele film önerisi
- **`top10.php`** - En popüler 10 film

### 📰 Haber Modülü
- **`haber.php`** - Haber detay sayfası ve yorum sistemi
- **`haberler.php`** - Tüm haberlerin listelendiği sayfa
- **`haber_liste.php`** - Haber listesi yönetimi
- **`haber_ekle.php`** - Yeni haber ekleme formu
- **`haber_guncelle.php`** - Haber bilgilerini güncelleme
- **`haber_sil.php`** - Haber silme işlemi
- **`news.php`** - Haber ana sayfası

### 👤 Kullanıcı Modülü
- **`login.php`** - Kullanıcı giriş sayfası
- **`register.php`** - Kullanıcı kayıt sayfası
- **`logout.php`** - Oturum kapatma
- **`hesabim.php`** - Kullanıcı profil sayfası
- **`kullanici.php`** - Kullanıcı yönetimi
- **`kullanici_guncelle.php`** - Kullanıcı bilgilerini güncelleme
- **`kullanici_sil.php`** - Kullanıcı hesabını silme
- **`change_credentials.php`** - Kullanıcı adı ve şifre değiştirme

### 🎨 Tasarım ve Stil
- **`style/`** - CSS stil dosyaları klasörü
  - **`main.css`** - Ana sayfa stilleri
  - **`film.css`** - Film sayfası stilleri
  - **`haber.css`** - Haber sayfası stilleri
  - **`login.css`** - Giriş sayfası stilleri (şifre göster-gizle özelliği dahil)
  - **`register.css`** - Kayıt sayfası stilleri
  - **`hesabim.css`** - Profil sayfası stilleri
  - **`top10.css`** - Top 10 sayfası stilleri
  - **`rastgele_film.css`** - Film önerisi sayfası stilleri
  - **`hak.css`** - Hakkımızda sayfası stilleri
  - **`change_credentials.css`** - Kimlik bilgileri değiştirme stilleri

### 🖼️ Medya Dosyaları
- **`poster/`** - Film posterleri
- **`haber/`** - Haber görselleri
- **`logo/`** - Site logoları
- **`style/source/`** - Ek stil kaynakları

### 📱 JavaScript Dosyaları
- **`script.js`** - Genel JavaScript fonksiyonları (şifre göster-gizle, arama)
- **`haber.js`** - Haber sayfası JavaScript fonksiyonları

### 🏠 Görünüm Dosyaları
- **`views/home.php`** - Ana sayfa görünümü
- **`hak.php`** - Hakkımızda sayfası
- **`hakkimizda.php`** - Hakkımızda yönetimi
- **`hakkimizda_guncelle.php`** - Hakkımızda bilgilerini güncelleme

## 🛠️ Teknik Özellikler

### 💻 Teknolojiler
- **Backend**: PHP 7.4+
- **Veritabanı**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Sunucu**: Apache/Nginx (XAMPP uyumlu)

### 🗄️ Veritabanı Yapısı
- **`filmler`** - Film bilgileri tablosu
- **`kullanici`** - Kullanıcı hesapları
- **`haberler`** - Haber içerikleri
- **`puanlama`** - Film puanları
- **`yorumlar`** - Film yorumları
- **`haberler_yorum`** - Haber yorumları
- **`hakkimizda`** - Site bilgileri

### 🔐 Güvenlik Özellikleri
- **Session Yönetimi**: Güvenli oturum kontrolü
- **SQL Injection Koruması**: Prepared statements kullanımı
- **XSS Koruması**: HTML özel karakterlerin escape edilmesi
- **Şifre Hashleme**: Güvenli şifre saklama (bcrypt)
- **Rate Limiting**: Brute force saldırılarına karşı koruma (5 deneme/5 dakika)
- **CSRF Koruması**: Güvenli form gönderimi
- **Şifre Gücü Kontrolü**: Minimum 8 karakter, büyük/küçük harf, rakam zorunluluğu
- **Şifre Sıfırlama**: Güvenli token tabanlı sistem
- **Güvenli Dosya Yönetimi**: Güvenlik fonksiyonları (security.php)

## 🚀 Kurulum

### Gereksinimler
- XAMPP veya benzeri local server
- PHP 7.4 veya üzeri
- MySQL 5.7 veya üzeri
- Modern web tarayıcısı

### Kurulum Adımları
1. **XAMPP Kurulumu**
   ```bash
   # XAMPP'ı indirin ve kurun
   # Apache ve MySQL servislerini başlatın
   ```

2. **Proje Dosyalarını Kopyalama**
   ```bash
   # Proje dosyalarını htdocs klasörüne kopyalayın
   # Örnek: C:\xampp\htdocs\proje\
   ```

3. **Veritabanı Kurulumu**
   ```sql
   # phpMyAdmin'de 'imdb' adında yeni veritabanı oluşturun
   # Gerekli tabloları import edin
   ```

4. **Yapılandırma**
   ```php
   # config.php dosyasında veritabanı bilgilerini güncelleyin
   $servername = "localhost";
   $username = "root";
   $password = "";
   $dbname = "imdb";
   ```

5. **Erişim**
   ```
   # Tarayıcıda http://localhost/proje/ adresine gidin
   ```

## 📱 Kullanım

### 👥 Kullanıcılar İçin
1. **Kayıt Ol**: Yeni hesap oluşturma
2. **Film Keşfi**: Film listesini inceleme ve arama
3. **Değerlendirme**: Filmleri puanlama ve yorum yapma
4. **Haber Takibi**: Güncel film haberlerini okuma
5. **Profil Yönetimi**: Hesap bilgilerini güncelleme

### 🔧 Yöneticiler İçin
1. **Film Yönetimi**: Yeni film ekleme, mevcut filmleri düzenleme
2. **Haber Yönetimi**: Film haberleri ekleme ve güncelleme
3. **Kullanıcı Yönetimi**: Kullanıcı hesaplarını moderasyon
4. **İçerik Kontrolü**: Platform içeriğini yönetme

## 🌟 Öne Çıkan Özellikler

- **Responsive Tasarım**: Mobil ve masaüstü uyumlu
- **Gerçek Zamanlı Arama**: Anlık film arama
- **Kişiselleştirilmiş Öneriler**: Kullanıcı tercihlerine göre film önerileri
- **Top 10 Sistemi**: En popüler filmlerin otomatik sıralanması
- **Yorum ve Puanlama**: Kapsamlı kullanıcı etkileşimi
- **Admin Paneli**: Kolay içerik yönetimi
- **Şifre Göster-Gizle**: Kullanıcı dostu şifre yönetimi
- **Gelişmiş Güvenlik**: Çok katmanlı güvenlik sistemi

## 🔮 Gelecek Geliştirmeler

- [ ] Mobil uygulama
- [ ] API entegrasyonu
- [ ] Sosyal medya entegrasyonu
- [ ] Gelişmiş öneri algoritması
- [ ] Çoklu dil desteği
- [ ] Dark mode tema
- [ ] İki faktörlü kimlik doğrulama (2FA)
- [ ] Gelişmiş log sistemi
- [ ] Otomatik yedekleme

## 📞 Destek

Proje ile ilgili sorularınız için:
- **GitHub Issues**: Proje sayfasında issue açın
- **Email**: [dogankayra21@outlook.com]
- **Dokümantasyon**: Bu README dosyasını inceleyin

## 📄 Lisans

Bu proje [MIT Lisansı](LICENSE) altında lisanslanmıştır.

## 🔒 Güvenlik Raporu

### ✅ Güvenlik Skoru: 9/10

**Mevcut Güvenlik Özellikleri:**
- ✅ Şifre hashleme (bcrypt)
- ✅ SQL injection koruması
- ✅ XSS koruması
- ✅ CSRF koruması
- ✅ Rate limiting
- ✅ Session güvenliği
- ✅ Şifre gücü kontrolü
- ✅ Güvenli şifre sıfırlama

**Önerilen İyileştirmeler:**
- 🔄 HTTPS zorunluluğu
- 🔄 İki faktörlü kimlik doğrulama
- 🔄 Gelişmiş log sistemi

---

**Povie** - Film tutkunları için modern ve kullanıcı dostu platform 🎬✨ 

# English
## 🎬 Povie - Movie Review and News Platform

Povie is a modern web platform developed for movie enthusiasts. It is a comprehensive system where users can rate movies, comment, follow movie news, and receive personalized movie recommendations.

## 🚀 Features

### 🎭 Movie Management
- **Movie List**: Categorized list of all movies
- **Movie Details**: Detailed info, poster, and user comments for each movie
- **Movie Search**: Advanced search system to find movies
- **Add Movie**: Add new movies via the admin panel
- **Update Movie**: Edit existing movie information
- **Delete Movie**: Remove movies via the admin panel

### ⭐ Rating System
- **Rating**: Rate movies between 1-10
- **Comment System**: Comment on movies
- **Top 10 List**: Most liked movies
- **Random Movie Suggestion**: Personalized movie recommendations

### 📰 News Platform
- **Movie News**: Latest movie and cinema news
- **News Management**: Add/edit news via the admin panel
- **News Comments**: Comment on news articles
- **Visual Support**: Visual content for each news item

### 👤 User Management
- **Registration System**: New user registration
- **Login/Logout**: Secure session management
- **Profile Management**: Update user information
- **Change Password**: Secure password update

### 🔧 Admin Panel
- **Movie Management**: Add, edit, delete movies
- **News Management**: Add, edit, delete news
- **User Management**: Manage user accounts
- **Content Moderation**: Moderate platform content

## 📁 Project Structure

### 🌐 Main Files
- **`index.php`** - Main entry page and user credential update
- **`main.php`** - Homepage, latest and popular movies
- **`config.php`** - Database connection settings
- **`baglanti.php`** - Database connection functions

### 🎬 Movie Module
- **`film.php`** - Movie detail page, rating and comment system
- **`filmler.php`** - Page listing all movies
- **`filmliste.php`** - Movie list management
- **`filmekle.php`** - Add new movie form
- **`filmgüncel.php`** - Update movie information
- **`filmsil.php`** - Delete movie operation
- **`rastgele_film.php`** - Random movie suggestion
- **`top10.php`** - Top 10 popular movies

### 📰 News Module
- **`haber.php`** - News detail page and comment system
- **`haberler.php`** - Page listing all news
- **`haber_liste.php`** - News list management
- **`haber_ekle.php`** - Add news form
- **`haber_guncelle.php`** - Update news information
- **`haber_sil.php`** - Delete news operation
- **`news.php`** - News homepage

### 👤 User Module
- **`login.php`** - User login page
- **`register.php`** - User registration page
- **`logout.php`** - Logout
- **`hesabim.php`** - User profile page
- **`kullanici.php`** - User management
- **`kullanici_guncelle.php`** - Update user information
- **`kullanici_sil.php`** - Delete user account
- **`change_credentials.php`** - Change username and password

### 🎨 Design and Style
- **`style/`** - CSS style folder
  - **`main.css`** - Homepage styles
  - **`film.css`** - Movie page styles
  - **`haber.css`** - News page styles
  - **`login.css`** - Login page styles (includes show/hide password)
  - **`register.css`** - Registration page styles
  - **`hesabim.css`** - Profile page styles
  - **`top10.css`** - Top 10 page styles
  - **`rastgele_film.css`** - Movie suggestion page styles
  - **`hak.css`** - About page styles
  - **`change_credentials.css`** - Credential change styles

### 🖼️ Media Files
- **`poster/`** - Movie posters
- **`haber/`** - News images
- **`logo/`** - Site logos
- **`style/source/`** - Additional style resources

### 📱 JavaScript Files
- **`script.js`** - General JavaScript functions (show/hide password, search)
- **`haber.js`** - News page JavaScript functions

### 🏠 View Files
- **`views/home.php`** - Homepage view
- **`hak.php`** - About page
- **`hakkimizda.php`** - About management
- **`hakkimizda_guncelle.php`** - Update about information

## 🛠️ Technical Features

### 💻 Technologies
- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: Apache/Nginx (XAMPP compatible)

### 🗄️ Database Structure
- **`filmler`** - Movie information table
- **`kullanici`** - User accounts
- **`haberler`** - News content
- **`puanlama`** - Movie ratings
- **`yorumlar`** - Movie comments
- **`haberler_yorum`** - News comments
- **`hakkimizda`** - Site information

### 🔐 Security Features
- **Session Management**: Secure session control
- **SQL Injection Protection**: Use of prepared statements
- **XSS Protection**: Escaping HTML special characters
- **Password Hashing**: Secure password storage (bcrypt)
- **Rate Limiting**: Protection against brute force attacks (5 attempts/5 minutes)
- **CSRF Protection**: Secure form submission
- **Password Strength Check**: Minimum 8 characters, uppercase/lowercase, number required
- **Password Reset**: Secure token-based system
- **Secure File Management**: Security functions (security.php)

## 🚀 Installation

### Requirements
- XAMPP or similar local server
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Modern web browser

### Installation Steps
1. **Install XAMPP**
   ```bash
   # Download and install XAMPP
   # Start Apache and MySQL services
   ```

2. **Copy Project Files**
   ```bash
   # Copy project files to the htdocs folder
   # Example: C:\xampp\htdocs\proje\
   ```

3. **Database Setup**
   ```sql
   # Create a new database named 'imdb' in phpMyAdmin
   # Import required tables
   ```

4. **Configuration**
   ```php
   # Update database info in config.php
   $servername = "localhost";
   $username = "root";
   $password = "";
   $dbname = "imdb";
   ```

5. **Access**
   ```
   # Go to http://localhost/proje/ in your browser
   ```

## 📱 Usage

### 👥 For Users
1. **Register**: Create a new account
2. **Discover Movies**: Browse and search movie list
3. **Rate & Comment**: Rate movies and leave comments
4. **Follow News**: Read latest movie news
5. **Profile Management**: Update account information

### 🔧 For Admins
1. **Movie Management**: Add new movies, edit existing ones
2. **News Management**: Add and update movie news
3. **User Management**: Moderate user accounts
4. **Content Control**: Manage platform content

## 🌟 Highlighted Features

- **Responsive Design**: Mobile and desktop compatible
- **Real-Time Search**: Instant movie search
- **Personalized Suggestions**: Recommendations based on user preferences
- **Top 10 System**: Automatic ranking of most popular movies
- **Comment and Rating**: Extensive user interaction
- **Admin Panel**: Easy content management
- **Show/Hide Password**: User-friendly password management
- **Advanced Security**: Multi-layered security system

## 🔮 Future Improvements

- [ ] Mobile app
- [ ] API integration
- [ ] Social media integration
- [ ] Advanced recommendation algorithm
- [ ] Multi-language support
- [ ] Dark mode theme
- [ ] Two-factor authentication (2FA)
- [ ] Advanced log system
- [ ] Automatic backup

## 📞 Support

For questions about the project:
- **GitHub Issues**: Open an issue on the project page
- **Email**: [dogankayra21@outlook.com]
- **Documentation**: Check this README file

## 📄 License

This project is licensed under the [MIT License](LICENSE).

## 🔒 Security Report

### ✅ Security Score: 9/10

**Current Security Features:**
- ✅ Password hashing (bcrypt)
- ✅ SQL injection protection
- ✅ XSS protection
- ✅ CSRF protection
- ✅ Rate limiting
- ✅ Session security
- ✅ Password strength check
- ✅ Secure password reset

**Recommended Improvements:**
- 🔄 Enforce HTTPS
- 🔄 Two-factor authentication
- 🔄 Advanced log system

---

**Povie** - A modern and user-friendly platform for movie