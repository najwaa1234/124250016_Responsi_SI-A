<?php
session_start();
include 'koneksi.php';

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "" || $password == ""){
        $_SESSION['login_error'] = "username dan password tidak boleh kosong";
        header("Location:login.php");
        exit();
}

$query = mysqli_query($koneksi, "SELECT * FROM user WHERE username ='$username' AND password = '$password'");
$user = mysqli_fetch_assoc($query);
if($user){
    $_SESSION['login'] = true;
    header("Location:login.php");
        exit();

}else {
    $_SESSION['login_error'] = "username atau password salah!";
    header("Location:login.php");
        exit();
}
?>

    