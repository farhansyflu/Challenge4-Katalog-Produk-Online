<?php
session_start();
require "function.php";

if (
    !isset($_SESSION['allow_access']) ||
    !isset($_GET['search']) ||
    trim($_GET['search']) === ''
) {
    header("Location: index.php");
    exit;
}


$keyword = $_GET["search"];

$keyword = mysqli_real_escape_string($db, $keyword);


$dataPerHalaman = 10;
$jumlahData = count(query("
SELECT * FROM katalogproduk
WHERE nama LIKE '%$keyword%'
OR deskripsi LIKE '%$keyword%'
"));

$jumlahHalaman = ceil($jumlahData / $dataPerHalaman);
$halamanAktif = (isset($_GET["halaman"])) ? $_GET["halaman"] : 1;
$awalData = ($dataPerHalaman * $halamanAktif) - $dataPerHalaman;


$datas = query("
SELECT * FROM katalogproduk
WHERE nama LIKE '%$keyword%'
OR deskripsi LIKE '%$keyword%' LIMIT $awalData, $dataPerHalaman
");

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Produk</title>
</head>

<style>
*, body{
margin: 0;
padding: 0;
box-sizing: border-box;
font-family: "Inter", sans-serif;
letter-spacing: -0.01em;
}

nav{
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: fixed;
    color: white;
    background-color: black;
    width: 100%;
    padding: 25px;
    backdrop-filter: blur(2px);
    -webkit-backdrop-filter: blur(2px);
    z-index: 99;
}

.title{
text-decoration:none; font-size:1.5em; font-weight:700; color:white;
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

.heroImg{
    width: 100%;
    height: 70vh;
}

.parent {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 15px;
    margin-top: 50px;
}

.content-container{
    display: flex; 
    flex-direction: column; 
    justify-content: center; 
    align-items: center; 
    padding:150px 50px 50px 50px;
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

</style>

<body>
       <nav>
            <a href="index.php" class="title">Farhan Shoes</a>
            <form action="" method="get">
                <input type="text" placeholder="cari produk disini..." name="search">
            </form>
       </nav>

    <div class="content-container">
        <h1 style="font-weight: 700;">Pencarian untuk "<?= $keyword ?>"</h1>
                    
            <div class="parent">
                <?php foreach($datas as $data) : ?>
                    <div class="card">
                    <img src="assets/productImg/<?= $data["gambar"] ?>" class="productImg">
                    <div style="padding: 15px;">
                        <h3 style="font-weight: 600;"><?= $data["nama"] ?></h3>
                        <br>
                        <p style="font-size: 0.9em; height:50px;"><?= $data["deskripsi"] ?></p>
                        <br>
                        <p style="font-weight: 600;">Rp.<?= number_format($data["harga"], 0, ',', '.')?></p>
                    </div>
                </div>
                <?php endforeach ?>
            </div>

        <!-- buat manipusi tombol panah -->
        <?php $displayArrow = ($jumlahData < 11) ? "display: none;" : "display: flex;"; ?>

          <div class="pagination" style="<?= $displayArrow; ?>;">
            <?php if( $halamanAktif > 1):?>
                <a href="product.php?search=<?= $keyword; ?>&halaman=<?= $halamanAktif - 1; ?>" class="prev">«</a>
            <?php endif?>

                    <?php for( $i = 1; $i <= $jumlahHalaman; $i ++) : ?>
                        <?php if($i == $halamanAktif) :?>
                            <a class="active" href="product.php?search=<?= $keyword; ?>&halaman=<?= $i; ?>"><?= $i ?></a>
                            <?php else :?>
                                <a href="product.php?search=<?= $keyword; ?>&halaman=<?= $i; ?>"><?= $i ?></a>
                        <?php endif?>
                    <?php endfor ?>

            <?php if( $halamanAktif < $jumlahHalaman):?>                    
                <a href="product.php?search=<?= $keyword; ?>&halaman=<?= $halamanAktif + 1; ?>"  class="next">»</a>
            <?php endif?>
            </div>
    </div>

</body>
</html>