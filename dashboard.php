<?php
session_start();
require "function.php";


if (!isset($_SESSION['login'])) {
    header("Location: loginAdmin.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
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
font-optical-sizing: auto;
font-style: normal;
}

.title{
    font-size: 2em;
    font-weight: 700;
    color: black;
}

.title:hover{
    color:rgba(95, 0, 155, 1);
}

.wrapper{
    max-height: 200vh;
    padding: 50px;
}

.container{
    background-color:white; 
    width:100%; 
    max-height:100%;
    padding:25px; 
    border-radius:25px; 
    border:1px solid rgba(0, 0, 0, 0.3); 
    box-shadow: 2px 4px 8px rgba(0,0,0,0.3);
}

.label-container{
    display: flex; 
    gap:50px; 
    padding:0px 15px; 
    border-radius:10px; 
    margin-bottom: 10px;
}

.card-container{
    overflow-y:auto; 
    display:flex; 
    flex-direction: column; 
    gap:10px; 
    height:95%;
}

input{
    padding: 10px;
    width: 500px;
    border-radius: 10px;
    outline:none;
    border: 1px solid rgba(0, 0, 0, 0.3);
    transition: all .2s ease-in-out;
}

input:focus{
border: 1px solid rgba(0, 0, 0, 0.8);
box-shadow: 0px 0px 8px rgba(0, 0, 0, 0.2);
}

.card{
    display: flex; 
    gap:50px; 
    background-color: white; 
    border: 1px solid rgba(0, 0, 0, 0.3); 
    padding:15px; 
    border-radius:15px; 
    height:80px; 
    align-items:center;
}

.btnTambah{
    padding:15px 30px; 
    border-radius:10px; 
    border:none; 
    background-color: #222222ff;
    color: white;
}

.btnTambah:hover{
    background-color:black; 
    cursor: pointer;
}

p{
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

a{
text-decoration: none;
}

.btnEdit{
color:rgb(88, 88, 255);
}

.btnEdit:hover{
    color:blue;
}

.btnHapus{
color:rgb(255, 88, 88);
}

.btnHapus:hover{
    color:red;
}

.pagination {
  display: flex;
  justify-content: center;
  gap: 8px;
  margin: 40px 0;
}

.pagination a {
  padding: 8px 14px;
  text-decoration: none;
  color: #333;
  border: 1px solid #ddd;
  border-radius: 6px;
  transition: 0.3s;
  
}

.pagination a:hover {
  background: #f0f0f0;
}

.pagination a.active {
  background: #000000ff;
  color: #fff;
  border-color: #000000ff;
}

.btnLogout{
color:white;
background-color: rgba(255, 0, 0, 0.7);
padding: 10px;
border-radius: 10px;
transition: all .2s ease-in-out;
}

.btnLogout:hover{
background-color: red;
}

</style>

<body>
    <div class="wrapper">
        <div style="height:90%;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <a class="title" href="dashboard.php?search=&halaman=1">Dashboard</a>
                <a href="logoutAdmin.php" class="btnLogout" onclick="return confirm('Apakah anda yakin ingin keluar?')">Logout</a>
            </div>

            <div style="margin-bottom:10px; margin-top: 30px; display:flex; justify-content:space-between; align-items: center; gap:25px;">
                <form action="" method="get">
                    <input placeholder="Cari produk..." type="text" id="keyword">
                </form>
                <a href="add.php" class="btnTambah">+ Tambah</a>
            </div>

            <div class="container">
                <div class="label-container">
                    <div style="width:150px;">
                        <h3>Produk</h3>
                    </div>
                    <div style="width:600px;">
                        <h3>Deskripsi</h3>
                    </div>
                    <div style="width: 150px;">
                        <h3>Harga</h3>
                    </div>
                    <div>
                        <h3>Gambar</h3>
                    </div>
                </div>


                <div class="card-container" id="card-container">
                    <!-- ini buat ajax content -->
                 </div>                 
            </div>
                    <div class="pagination" id="pagination">
                        <!-- buat ajax pagination -->
                    </div>

        </div>
     </div>
        
    </div>

    <script src="js/script.js"></script>
</body>
</html>