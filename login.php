<?php
session_start();
include("config/db.php");

$message = "";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){
        $_SESSION['admin'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $message = "Invalid Username or Password!";
    }
}
?>

<?php include("partials/header.php"); ?>

<h2 style="padding:20px;">Admin Login</h2>

<form method="POST" style="padding:20px; max-width:400px;">
    <label>Username</label>
    <input type="text" name="username" required style="width:100%; padding:8px; margin-bottom:10px;">

    <label>Password</label>
    <input type="password" name="password" required style="width:100%; padding:8px; margin-bottom:10px;">

    <button type="submit" name="login" 
    style="padding:10px 20px; background:#222; color:white; border:none;">
        Login
    </button>

    <p style="color:red; margin-top:10px;"><?php echo $message; ?></p>
</form>

<?php include("partials/footer.php"); ?>
