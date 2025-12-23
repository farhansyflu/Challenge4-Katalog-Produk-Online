<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: loginAdmin.php");
    exit;
}

require "function.php";

if(isset($_POST["tambah"])){
      
        if(tambahProduk($_POST) > 0){
            echo "<script>
                alert('Produk berhasil ditambahkan')
                document.location.href = 'dashboard.php'
                </script>";
        } else{
            echo "<script>
                alert('Produk gagal ditambahkan')
                document.location.href = 'add.php'
                </script>";
        } 
       };
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Produk</title>
<style>
    *, body{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Inter", sans-serif;
    font-optical-sizing: auto;
    font-style: normal;
    }

    .wrapper{
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    }

    .container{
        margin: auto;
        background: white;
        padding: 25px;
        border-radius: 25px;
        border: 1px solid rgba(0,0,0,0.3);
        box-shadow: 0px 4px 8px rgb(0,0,0,0.3);
    }

    label {
        margin-top: 10px;
        display: block;
        font-weight: bold;
    }

    input, textarea {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 10px;
        resize: none;
    }

    button {
        margin-top: 15px;
        width: 100%;
        padding: 12px;
        background: #222222ff;
        border: none;
        color: white;
        font-size: 15px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2 ease-in-out;
    }

    button:hover{
         background: #000000ff;
    }
</style>
</head>
<body>

<div class="wrapper">
    <div class="container">
        <h2>Tambah Produk</h2>
    
        <form action="" method="post" enctype="multipart/form-data" style="display: flex; gap:50px; margin-top:15px;">
            <div style="width: 500px;">
                <label>Nama Produk</label>
                <input type="text" name="nama" required>
        
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="10" required></textarea>
        
            </div>
            <div>
                <label>Harga</label>
                <input type="number" name="harga" required>

                <label>Gambar Produk</label>
                
               
                <label class="file-box">
                    <input type="file" name="gambar" accept="image/*">
                </label>
        
                <button type="submit" name="tambah">Tambah Produk</button>
            </div>
        </form>
    </div>

</div>

</body>
</html>