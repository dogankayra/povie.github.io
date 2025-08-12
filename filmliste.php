<?php
session_start();
include('baglanti.php');

$search_query = isset($_GET['search']) ? $_GET['search'] : '';


// Filmleri veritabanından al
$sql = "SELECT id, film_adi, tarih, yönetmen, tür, poster FROM filmler WHERE film_adi LIKE '%$search_query%'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Film Listesi</title>
    <style>
        
  .search-bar {
    flex-grow: 1;
    text-align: left;
  }
  
  .search-bar form {
    display: inline-block;
  }
  
  .search-bar input[type="text"] {
    padding: 0.5rem;
    border: 1px solid #111;
    border-radius: 3px;
    width: 300px; /* Genişliği artır */
  }
  
  .search-bar button {
    padding: 0.5rem 1rem;
    border: 1px solidrgb(2, 46, 92);
    border-radius: 3px;
    background: #007bff;
    color: white;
    cursor: pointer;
    margin-left: 10px;
  }
  
  .search-bar button:hover {
    background: #0056b3;
  }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .actions a {
            text-decoration: none;
            color: #fff;
            padding: 8px 12px;
            border-radius: 4px;
            margin-right: 5px;
        }
        .actions .delete {
            background-color: #e74c3c;
        }
        .actions .delete:hover {
            background-color:rgb(128, 27, 16);
        }
        .actions .update {
            background-color: #3498db;
        }
        .actions .update:hover {
            background-color: #2980b9;
        }
        .poster {
            width: 100px;
            height: auto;
        }
    </style>
</head>
<body>
<div class="search-bar">
            <form action="filmliste.php" method="get">
                <input type="text" name="search" placeholder="Film ara..." value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit">Ara</button>
            </form>
        </div>

    <?php
    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>Poster</th><th>Film Adı</th><th>Tarih</th><th>Yönetmen</th><th>Tür</th><th>İşlemler</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td><img src='poster/" . $row['poster'] . "' alt='" . $row['film_adi'] . "' class='poster'></td>";
            echo "<td>" . $row['film_adi'] . "</td>";
            echo "<td>" . $row['tarih'] . "</td>";
            echo "<td>" . $row['yönetmen'] . "</td>";
            echo "<td>" . $row['tür'] . "</td>";
            echo "<td class='actions'>
                    <a href='filmgüncel.php?id=" . $row['id'] . "' class='update'>Güncelle</a>
                    <a href='filmsil.php?id=" . $row['id'] . "' class='delete'>Sil</a>
                  </td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "Hiç film bulunamadı.";
    }
    $conn->close();
    ?>

    
</body>
</html>