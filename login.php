<?php
session_start();
require "function.php";

if (isset($_COOKIE["key1"]) && isset($_COOKIE["key2"])) {
    $id = $_COOKIE["key1"];
    $key = $_COOKIE["key2"];

    $result = mysqli_query($db, "SELECT username FROM userkatalog WHERE id = $id");
    $user = mysqli_fetch_assoc($result);

    if ($key === hash("sha256", $user["username"])) {
        $_SESSION["login"] = true;
    }
}

if(isset($_SESSION["login"])){
    header("Location: index.php");
    exit;
}

 if(isset($_POST["login"])){
    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = mysqli_query($db, "SELECT * FROM userkatalog WHERE username = '$username'");
   
    if(mysqli_num_rows($result) === 1){
       $row = mysqli_fetch_assoc($result);

       if(password_verify($password,$row["password"])){
            $_SESSION["login"] = true;

           if (isset($_POST["remember"])) {
            setcookie("key1", $row["id"], time() + (60 * 60 * 24 * 30), "/");
            setcookie("key2", hash("sha256", $row["username"]), time() + (60 * 60 * 24 * 30), "/");
            }

           header("Location: index.php");
           exit;
       };
    }

    $error = true;
 }
 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<style>
*, body{
margin: 0;
padding: 0;
box-sizing: border-box;
font-family: "Inter", sans-serif;
letter-spacing: -0.01em;
}

.wrapper{
display: flex;
justify-content: center;
align-items: center;
height: 100vh;
background-image: url('/assets/BG/bgImage4.webp');
background-size: cover;
background-position: center;
background-repeat: no-repeat;
}

.form-container{
background:linear-gradient(135deg,rgba(0, 0, 0, 0.1),rgba(0, 0, 0, 0.3));
padding:50px 0px;
width:500px; 
border-radius:25px; 
border: 1px solid rgba(255, 255, 255, 0.1);
box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.3); 
display: flex; 
flex-direction: column; 
justify-content: center; 
align-items: center; 
gap:40px;
color: white;
backdrop-filter: blur(5px);
-webkit-backdrop-filter: blur(5px);
}

input{
width:100%; 
padding:5px 0px; 
border:none; 
outline:none; 
border-bottom: 2px solid #ffffff3f;
background-color:transparent;
transition: all .2s ease-in-out;
color: white;
}

input:focus {
border-bottom-color: #ffffff;
}

button{
padding:15px 25px; 
width:100%; 
border-radius:10px; 
background-color: rgba(255, 255, 255, 0.1);
transition: all .2s ease-in-out;
color: white;
border: 1px solid rgba(255, 255, 255, 0.5);
}

button:hover{
  background-color: white;
  color: black;
  box-shadow: 0px 0px 8px white;
  cursor: pointer;
}

.errorMessage{
color: rgb(255, 255, 255);
font-size: 0.8em;
font-style: italic;
text-shadow: 0 0 10px rgb(255, 0, 0);
}
</style>

<body>
    <div class="wrapper">
        <form action="" method="post" class="form-container">
            <div>
                <h1>LOGIN</h1>
            </div>

                    <!-- teks untuk error -->
                <?php if(isset($error)) : ?>
                    <div>
                    <p class="errorMessage">Username atau Password yang kamu masukkan salah!</p>
                    </div>
                <?php endif ?>

            <div>
                <div>
                    <label for="username">Username :</label>
                    <input type="text" name="username" id="username" required>
                </div>
                <br>
                <div>
                    <label for="password">Password :</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <br>
                <div style="display: flex; gap:10px;">
                    <input type="checkbox" style="width:auto;" name="remember" id="remember">
                    <label for="remember" style="font-size: .9em;">Remember me</label>
                </div>
                <br>
                <p style="font-size: 0.8em;">Belum memiliki akun? <span><a href="register.php" style="color:yellow; text-decoration: none;">Register</a></span></p>
            </div>
            <div>
                <button type="submit" name="login">Login</button>
            </div>
        </form>
    </div>
</body>
</html>