<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: loginAdmin.php");
    exit;
}

require "function.php";

$id = $_GET["id"];
$produk = query("SELECT * FROM katalogproduk WHERE id = $id");

if(isset($_POST["edit"])){
    
        if(editProduk($_POST) > 0){
            echo "<script>
                alert('Produk berhasil diedit')
                document.location.href = 'dashboard.php'
                </script>";
        } else{
            echo "<script>
                alert('Produk gagal diedit')
                document.location.href = 'add.php'
                </script>";
        } 
       };
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Produk</title>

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

    .image-container{
        display: flex; 
        gap: 15px; 
        align-items: center;
    }

    .file-drop {
        margin-top: 5px;
        padding: 25px;
        border: 1px dashed #888;
        border-radius: 10px;
        text-align: center;
        color: #555;
        cursor: pointer;
        height: 150px;
        justify-content: center;
        align-items: center;
        font-weight: 500;
    }

    .file-drop:hover {
        border-color: #007bff;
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

    p{
        font-size: .8em;
        font-weight: 500;
    }
</style>
</head>
<body>

<div class="wrapper">
    <div class="container">
        <h2>Edit Produk</h2>
    
        <form action="" method="post" enctype="multipart/form-data" style="display: flex; gap:50px; margin-top:15px;">
            <input type="hidden" name="id" value="<?= $produk[0]['id'] ?>">
            <input type="hidden" name="gambarLama" value="<?= $produk[0]['gambar'] ?>">
            <div style="width: 500px;">
                <label>Nama Produk :</label>
                <input type="text" name="nama" value="<?= $produk[0]['nama'] ?>" required>
        
                <label>Deskripsi :</label>
                <textarea name="deskripsi" rows="10" required><?= $produk[0]['deskripsi'] ?></textarea>
        
            </div>
            <div>
                <label>Harga :</label>
                <input type="number" name="harga" value="<?= $produk[0]['harga'] ?>" required>
                <label>Update Gambar Produk :</label>
                
               
                <label>
                    <div class="image-container">
                        <img src="assets/productImg/<?= $produk[0]["gambar"] ?>" width="70" height="70" style="border-radius:6px;">
                        <p><?= $produk[0]["gambar"] ?></p>
                    </div>
                    <input type="file" name="gambar" accept="image/*">
                </label>
        
                <button type="submit" name="edit">Simpan Produk</button>
            </div>
        </form>
    </div>

</div>

</body>
</html>