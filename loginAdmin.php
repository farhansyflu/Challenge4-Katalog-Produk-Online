<?php
session_start();

    if(isset($_POST["submit"])){
        if($_POST["username"] == "admin" && $_POST["password"] == "admin123"){
        $_SESSION['login'] = true;
        header("Location: dashboard.php");
        exit();
        } else{
            $error = true;
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page</title>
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
flex-direction:row;
height: 100vh;
}

.form-container{
padding:50px 0px;
width:500px; 
border-radius:25px; 
border: 1px solid rgba(0, 0, 0, 0.3);
box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.3); 
display: flex; 
flex-direction: column; 
justify-content: center; 
align-items: center; 
gap:40px;
}

input{
width:100%; 
padding:5px 0px; 
border:none; 
outline:none; 
border-bottom: 2px solid #0000003f;
background-color: rgba(255, 255, 255, 0);
transition: all .2s ease-in-out;
}

input:focus {
border-bottom-color: #000000;
}

button{
padding:15px 25px; 
width:100%; 
border: none;
border-radius:6px; 
background-color: #222222ff;
transition: all .2s ease-in-out;
color: white;
}

button:hover{
background-color: rgb(0, 0, 0);
cursor: pointer;
}

.errorMessage{
color: rgb(255, 0, 0);
font-size: 0.8em;
font-style: italic;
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
            </div>
            <div>
                <button type="submit" name="submit">Login</button>
            </div>
        </form>
    </div>
</body>
</html>