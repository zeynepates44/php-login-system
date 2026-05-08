<?php
// config.php
// Veritabanı bağlantı ayarları

$host = 'localhost';
$db_name = 'myfirstdatabase'; // setup.sql dosyasında oluşturduğumuz veritabanı adı
$username = 'root'; // XAMPP varsayılan MySQL kullanıcı adı
$password = ''; // XAMPP varsayılan şifresi genellikle boştur

// Veritabanı bağlantısını oluştur (mysqli nesne yönelimli yöntem)
$conn = new mysqli($host, $username, $password, $db_name);

// Bağlantıyı kontrol et
if ($conn->connect_error) {
    die("Veritabanı bağlantısı başarısız oldu. Lütfen XAMPP MySQL servisinin açık olduğundan emin olun: " . $conn->connect_error);
}

// Karakter setini ayarla
$conn->set_charset("utf8");
?>
