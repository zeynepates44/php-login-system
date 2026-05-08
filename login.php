<?php
// login.php
// Veritabanı bağlantısını dahil ediyoruz.
require_once 'config.php';

session_start();
$message = "";

// Ziyaretçinin IP adresini logla (Ziyaretçi tablosuna kayıt)
$ip_address = $_SERVER['REMOTE_ADDR'];
$stmt_visitor = $conn->prepare("INSERT INTO visitor (ip_address) VALUES (?)");
$stmt_visitor->bind_param("s", $ip_address);
$stmt_visitor->execute();
$stmt_visitor->close();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_username = $_POST['username'];
    $input_password = $_POST['password'];

    // Şifreyi SHA256 ile hashliyoruz. Ödev kuralı: şifreler raw tutulmaz.
    $hashed_password = hash('sha256', $input_password);

    // Kullanıcıyı veritabanında ara
    $stmt = $conn->prepare("SELECT id, username, password_hash, is_first_login FROM tbl_user WHERE username = ?");
    $stmt->bind_param("s", $input_username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Şifreleri karşılaştır (if-else mantığı ile yetkilendirme)
        if ($hashed_password === $user['password_hash']) {
            
            // III) İlk giriş (First attempt)
            if ($user['is_first_login'] == 1) {
                // is_first_login bayrağını 0 yap
                $update_stmt = $conn->prepare("UPDATE tbl_user SET is_first_login = 0 WHERE id = ?");
                $update_stmt->bind_param("i", $user['id']);
                $update_stmt->execute();
                $update_stmt->close();
                
                $message = "<div class='alert alert-info'><strong>Hoş Geldiniz!</strong> Bu sizin ilk girişiniz. Lütfen profil bilgilerinizi güncellemeyi unutmayın.</div>";
            } else {
                // I) Standart yetkili kullanıcı (Authenticated user)
                $message = "<div class='alert alert-success'><strong>Giriş Başarılı!</strong> Sisteme yetkili kullanıcı olarak bağlandınız. Hoş geldiniz, " . htmlspecialchars($user['username']) . ".</div>";
            }
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
        } else {
            // II) Şifre yanlışsa (Fraud) durumu - Fraud tablosuna logla
            $stmt_fraud = $conn->prepare("INSERT INTO fraud (attempted_username, ip_address) VALUES (?, ?)");
            $stmt_fraud->bind_param("ss", $input_username, $ip_address);
            $stmt_fraud->execute();
            $stmt_fraud->close();
            
            $message = "<div class='alert alert-danger'><strong>Yetkisiz Erişim (Fraud)!</strong> Şifreniz yanlış. Bu şüpheli girişim sistem yöneticisine loglanmıştır.</div>";
        }
    } else {
        // Kullanıcı hiç yoksa
        $message = "<div class='alert alert-warning'>Böyle bir kullanıcı bulunamadı.</div>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sisteme Giriş</title>
    <!-- Şık bir tasarım için modern CSS -->
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background-color: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 350px; }
        .login-container h2 { margin-bottom: 20px; color: #333; text-align: center; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #666; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; transition: background-color 0.3s; }
        .btn:hover { background-color: #0056b3; }
        .alert { padding: 15px; margin-bottom: 20px; border: 1px solid transparent; border-radius: 4px; font-size: 14px; }
        .alert-success { color: #155724; background-color: #d4edda; border-color: #c3e6cb; }
        .alert-danger { color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; }
        .alert-info { color: #0c5460; background-color: #d1ecf1; border-color: #bee5eb; }
        .alert-warning { color: #856404; background-color: #fff3cd; border-color: #ffeeba; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Kullanıcı Girişi</h2>
    
    <?php if(!empty($message)) echo $message; ?>

    <form action="login.php" method="POST">
        <div class="form-group">
            <label for="username">Kullanıcı Adı:</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Şifre:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn">Giriş Yap</button>
    </form>
</div>

</body>
</html>
