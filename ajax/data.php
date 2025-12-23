<?php
require "../function.php";

$dataPerHalaman = 5;
$halamanAktif = $_GET['page'] ?? 1;
$keyword = $_GET['keyword'] ?? "";

$awalData = ($halamanAktif - 1) * $dataPerHalaman;

$query = mysqli_query($db, "
    SELECT * FROM katalogproduk
    WHERE nama LIKE '%$keyword%'
    LIMIT $awalData, $dataPerHalaman
");

$dataHtml = "";
while($data = mysqli_fetch_assoc($query)){
    $dataHtml .= "
        <div class='card'>
            <div style='width:150px'><p>{$data['nama']}</p></div>
            <div style='width:600px'><p>{$data['deskripsi']}</p></div>
            <div style='width:150px'>
                <p>Rp.".number_format($data['harga'],0,',','.')."</p>
            </div>
            <div>
                <img src='/assets/productImg/{$data['gambar']}'
                     style='width:50px;height:50px;border-radius:6px;margin-right:25px'>
            </div>
            <div><a href='edit.php?id={$data['id']}' class='btnEdit'>Edit</a></div>
            <div>
                <a href='hapus.php?id={$data['id']}' class='btnHapus'
                   onclick=\"return confirm('Apakah anda yakin ingin menghapus?')\">
                   Hapus
                </a>
            </div>
        </div>
    ";
}

/* ===== PAGINATION ===== */
$jumlahData = mysqli_num_rows(mysqli_query($db, "
    SELECT id FROM katalogproduk WHERE nama LIKE '%$keyword%'
"));
$jumlahHalaman = ceil($jumlahData / $dataPerHalaman);

$paginationHtml = "";
if($halamanAktif > 1){
    $prev = $halamanAktif - 1;
    $paginationHtml .= "
        <a href='#' class='link-halaman' data-halaman='$prev'>«</a>
    ";
}

for($i=1; $i<=$jumlahHalaman; $i++){
    $active = ($i == $halamanAktif) ? "active" : "";
    $paginationHtml .= "
        <a href='#' class='link-halaman $active' data-halaman='$i'>$i</a>
    ";
}

if($halamanAktif < $jumlahHalaman){
    $next = $halamanAktif + 1;
    $paginationHtml .= "
        <a href='#' class='link-halaman' data-halaman='$next'>»</a>
    ";
}

/* ===== RESPONSE ===== */
echo json_encode([
    "data" => $dataHtml,
    "pagination" => $paginationHtml
]);
