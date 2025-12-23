<?php
require "function.php";

$id = $_GET["id"];

 if(hapusProduk($id) > 0){
            echo "<script>
                alert('Produk berhasil dihapus!')
                document.location.href = 'dashboard.php'
                </script>";
        } else{
            echo "<script>
                alert('Produk gagal dihapus!')
                document.location.href = 'dashboard.php'
                </script>";
        } 
?>