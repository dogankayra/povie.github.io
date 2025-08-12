<?php
session_start();
include('baglanti.php');

// Admin kontrolü

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Haber Ekle - Povie</title>
    <style>
        /* Admin haber ekleme sayfası stili */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: #333;
            color: #fff;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar .logo {
            font-size: 24px;
        }

        .navbar .menu a {
            color: #fff;
            text-decoration: none;
            margin: 0 10px;
        }

        .main-content {
            margin-left: 130px;

            padding: 20px;
        }

        h1 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        form {
            background-color: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        form div {
            margin-bottom: 10px;
        }

        form label {
            display: block;
            margin-bottom: 5px;
        }

        form input[type="text"],
        form textarea,
        form input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        form button {
            width: auto; /* Otomatik genişlik */
            padding: 8px 16px; /* İç dolgu */
            background-color: #3498db;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        form button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    

<div class="main-content">
        <h1>Haber Ekle</h1>
        <form action="haber_ekle.php" method="post" enctype="multipart/form-data">
            <label for="haber_ismi">Haber İsmi:</label>
            <input type="text" id="haber_ismi" name="haber_ismi" required>
            
            <label for="haber_konusu">Haber Konusu:</label>
            <textarea id="haber_konusu" name="haber_konusu" required></textarea>
            
            <label for="video_link">Video Linki:</label>
            <input type="text" id="video_link" name="video_link">
            
            <label for="resim">Resim:</label>
            <input type="file" id="resim" name="resim" accept="image/*">
            
            <button type="submit" name="haber_ekle">Haber Ekle</button>
        </form>
    </div>
</body>
</html>