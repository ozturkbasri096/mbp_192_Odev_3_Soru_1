<?php
// Mesajımızı saklayacağımız boş bir değişken
$mesaj = "";

// Sadece butona basıldığında çalış
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Verileri alalım, boşlukları temizleyelim
    $kullanici_adi = isset($_POST['kullanici_adi']) ? trim($_POST['kullanici_adi']) : '';
    $sifre = isset($_POST['sifre']) ? trim($_POST['sifre']) : '';

    // Boş alan kontrolü
    if (empty($kullanici_adi) || empty($sifre)) {
        $mesaj = "<b style='color:red;'>Lütfen tüm alanları doldurun</b>";
    } 
    // Doğruluk kontrolü
    else if ($kullanici_adi === "admin" && $sifre === "1234") {
        $mesaj = "<b style='color:green;'>Giriş başarılı, hoş geldiniz admin</b>";
    } 
    // Hatalı bilgi
    else {
        $mesaj = "<b style='color:red;'>Kullanıcı adı veya şifre hatalı</b>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kullanıcı Giriş Sistemi</title>
</head>
<body>
    <h2>Kullanıcı Girişi</h2>
    
    <?php echo $mesaj; ?>

    <br><br>

    <form action="index.php" method="POST">
        Kullanıcı Adı: <input type="text" name="kullanici_adi"><br><br>
        Şifre: <input type="password" name="sifre"><br><br>
        <button type="submit">Giriş Yap</button>
    </form>
</body>
</html>