<?php
session_start();
include "koneksi.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $cek = mysqli_query($koneksi,"
        SELECT * FROM admin
        WHERE username='$username'
        AND password='$password'
    ");

    if(mysqli_num_rows($cek) > 0){

        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;

        header("Location: dashboard.php");
        exit;

    }else{

        $error = "Username atau Password salah";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Admin</title>

<style>

body{
    margin:0;
    padding:0;
    background:#e8f5e9;
    font-family:Arial;
}

.box{
    width:400px;
    background:white;
    margin:100px auto;
    padding:30px;
    border-radius:20px;
    box-shadow:0 0 15px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#0b8457;
}

input{
    width:100%;
    padding:12px;
    margin-top:15px;
    border:1px solid #ccc;
    border-radius:10px;
    font-size:16px;
}

button{
    width:100%;
    padding:12px;
    margin-top:20px;
    background:#0b8457;
    color:white;
    border:none;
    border-radius:10px;
    font-size:18px;
    cursor:pointer;
}

button:hover{
    background:#086b45;
}

.error{
    background:#ffdddd;
    color:red;
    padding:10px;
    margin-top:15px;
    border-radius:10px;
    text-align:center;
}

.logo{
    text-align:center;
    font-size:60px;
}

</style>

</head>
<body>

<div class="box">

<div class="logo">
🏥
</div>

<h2>LOGIN ADMIN RS</h2>

<?php if(isset($error)){ ?>
<div class="error">
<?= $error ?>
</div>
<?php } ?>

<form method="POST">

<input type="text" 
name="username" 
placeholder="Username" 
required>

<input type="password" 
name="password" 
placeholder="Password" 
required>

<button name="login">
LOGIN
</button>

</form>

</div>

</body>
</html>
