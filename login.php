<?php 
session_start();
include 'koneksi.php';

    if(isset($POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];
    
    if($username == "" || $password == "") {
        $error = "username dan password tidak boleh kosong!";
    } else {
        $query = mysqli_query($koneksi,"SELECT WHERE username= '$username' AND password= '$password'");
    if(mysqli_num_rows($query) > 0) {
        $_SESSION['login'] = true;
        header("location:home.php");
        exit();
    } else {
        $error = "username atau password salah!";

        }
     }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.cs">
    <title>Document</title>
</head>
<body>
    <div class="bg-login">
        <form class="form-login" method="POST">
            <h3>PUSDIGIF</h3>
            <p class="subjudul"> Sistem Perpustakaan Informatika</p>
            <?php if(!isset($error)) {
                ?>
                <div class="alert alert-danger" text-center">
                <?= $error; ?>
            </div>
            <?php }
           ?>

    <div class="mb-3">
    <label class="form-label">Username</label>
    <input type="text" name="username" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input type="text" name="password" class="form-contrl">
  </div>
  <div class="login">
      <button type="submit" name="login" class="btn-login"></button>
    </div>
</form>
</body>
</html>