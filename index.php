<?php
session_start();
require "function.php";

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['viewAll'])) {
    $_SESSION['allow_access'] = true;
    header("Location: allProduct.php");
    exit;
}

if (isset($_GET['search']) && trim($_GET['search']) !== '') {
    $_SESSION['allow_access'] = true;
    header("Location: Product.php?search=" . urlencode($_GET['search']));
    exit;
}

$datas = query("SELECT * FROM katalogproduk ORDER BY id DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farhan Shoes</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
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
  flex-direction: column;
  position: relative;
}

.title{
    text-decoration:none; 
    font-size:1.5em; 
    font-weight:700; 
    color:white;
}

nav{
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0px 10px;
    position: fixed;
    color: white;
    background: linear-gradient(0deg,transparent,rgba(0, 0, 0,1));
    width: 100%;
    padding: 25px;
    backdrop-filter: blur(1px);
    -webkit-backdrop-filter: blur(1px);
    z-index: 99;
}

input{
    width: 500px;
    background-color: rgba(255, 255, 255, 0);
    border: 1px solid rgba(255, 255, 255, 0.5);
    border-radius: 25px;
    transition: all 0.2s ease-in-out;
    outline: none;
    padding: 10px 15px;
    color: white;
}

input::placeholder{
    color: rgba(255, 255, 255, 0.8);
}

input:focus{
    border: 1px solid white;
    box-shadow: 0px 0px 8px white;
}
 
.carousel {
  width: 100%;
  height: 90vh;
  overflow: hidden;
}

.track {
  display: flex;
  width: 100%;
  height: 100%;
  animation: slide 15s infinite;
}

.track img {
  flex: 0 0 100%;
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* Animasi geser */
@keyframes slide {
  0% { transform: translateX(0); }
  10% { transform: translateX(0); }

  33% { transform: translateX(-100%); }
  43% { transform: translateX(-100%); }

  66% { transform: translateX(-200%); }
  76% { transform: translateX(-200%); }

  100% { transform: translateX(0); }
}


.parent {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    grid-template-rows: repeat(2, 1fr);
    gap: 15px;
    margin-top: 75px;
}

.content-container{
    display: flex; 
    flex-direction: column; 
    justify-content: center; 
    align-items: center; 
    padding:50px;
}

.card{
height: fit-content;
border-radius: 15px;
border: 1px solid rgba(0, 0, 0, 0.3);
transition: all .2s ease-in-out;
}

.card:hover{
    transform: scale(101.5%);
}

.productImg{
    width: 100%;
    height: 200px;
    border-radius: 15px 15px 0px 0px;
}

p{
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

h3{
  display: -webkit-box;
  -webkit-line-clamp: 1;
  -webkit-box-orient: vertical;
  overflow: hidden;
  font-weight: 600;
  font-size: 1.1em; 
}

.btnLogout{
  padding: 10px;
  border-radius: 10px;
  border:1px solid white;
  background-color: rgba(255, 255, 255, 0.1);
  color: white;
  transition: all 0.2s ease-in-out;
  text-decoration: none;
}

.btnLogout:hover{
  background-color: white;
  color: black;
  box-shadow: 0px 0px 8px white;
}

.lihat-semua {
    font-size: 14px;
    font-weight: 500;
    color: rgba(0, 0, 0, 0.8);
    padding: 6px 10px;
    border-radius: 6px;
    transition: all 0.3s ease;
    border:none;
    background-color: transparent;
}

.lihat-semua:hover {
    color: #000000ff;
    background-color: rgba(0, 0, 0, 0.1);
    cursor: pointer;
}
</style>


<body>
    <div class="wrapper">
        <div style="background-color: black; height:90px;"></div>
       <nav>
            <a href="index.php" class="title">Farhan Shoes</a>
            <div style="display: flex; gap: 25px;">
                <form  method="get">
                    <input type="text" placeholder="cari produk disini..." name="search">
                </form>
                <a href="logout.php" class="btnLogout" onclick="return confirm('Apakah anda yakin ingin keluar?')">Logout</a>
            </div>
       </nav>
           <div class="carousel">
                <div class="track">
                    <img src="/assets/hero/hero1.webp"/>
                    <img src="/assets/hero/hero2.webp"/>
                    <img src="/assets/hero/hero3.webp"/>
                </div>
            </div>
    
        <div class="content-container">
            <h1 style="font-weight: 700;">Koleksi Sepatu</h1>
                <form method="get" style="position:absolute; right:50px; bottom:810px;">
                    <button class="lihat-semua" name="viewAll">Lihat Semua</button>
                </form>
                <div class="parent">
                   <?php foreach($datas as $data) : ?>
                     <div class="card">
                        <img src="assets/productImg/<?= $data["gambar"] ?>" class="productImg">
                        <div style="padding: 15px;">
                            <h3><?= $data["nama"] ?></h3>
                            <br>
                            <p style="font-size: 0.9em; height:50px;"><?= $data["deskripsi"] ?></p>
                            <br>
                            <p style="font-weight: 600;">Rp.<?= number_format($data["harga"], 0, ',', '.') ?></p>
                        </div>
                    </div>
                   <?php endforeach ?>
                </div>
        </div>
    </div>
</body>
</html>