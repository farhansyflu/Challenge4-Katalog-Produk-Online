<?php
$db = mysqli_connect("localhost", "root", "","phpdasar");

function tambahProduk($data){
    global $db;
    $nama = htmlspecialchars($data["nama"]);
    $deskripsi = htmlspecialchars($data["deskripsi"]);
    $harga = htmlspecialchars($data["harga"]); 
   
    $gambar = upload();
    if(!$gambar){
        return false;
    }

    $query = "INSERT INTO katalogproduk (nama, deskripsi, harga, gambar) VALUES (?, ?, ?, ?)";

    $stmt = $db->prepare($query);
    $stmt->bind_param("ssss", $nama, $deskripsi, $harga, $gambar);
    $stmt->execute();
    return $stmt->affected_rows;
}

function upload(){
    $namaFile = $_FILES["gambar"]["name"];
    $ukuranFile = $_FILES["gambar"]["size"];
    $error = $_FILES["gambar"]["error"];
    $tmpName = $_FILES["gambar"]["tmp_name"];

    if($error === 4){
        echo "<script>
                alert('Anda belum memilih gambar!');
            </script>";
            return false;
    }

    $ekstensiGambarValid = ["jpg","jpeg","png","webp"];
    $ekstensiGambar = explode(".", $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if(!in_array($ekstensiGambar,$ekstensiGambarValid)){
           echo "<script>
                alert('Anda hanya bisa mengunggah file berformat jpg, jpeg, png, atau webp!');
            </script>";
            return false;
    };

    if($ukuranFile > 1000000){
             echo "<script>
                alert('Ukuran gambar terlalu besar!');
            </script>";
            return false;
    }

    $namaFileBaru = uniqid();
    $namaFileBaru .= ".";
    $namaFileBaru .= $ekstensiGambar;

    move_uploaded_file($tmpName, "assets/productImg/" . $namaFileBaru);
    return $namaFileBaru;
}

function query($query){
    global $db;
    $result = mysqli_query($db, $query);
    $datas = [];
    while ( $data = mysqli_fetch_assoc($result)){
        $datas[] = $data;
    }
    return $datas;
}

function editProduk($data){
    global $db;
    $nama = htmlspecialchars($data["nama"]);
    $deskripsi = htmlspecialchars($data["deskripsi"]);
    $harga = htmlspecialchars($data["harga"]);
    $gambarLama = htmlspecialchars($data["gambarLama"]);
    $id = $data["id"];
    
    if($_FILES["gambar"]["error"]=== 4){
        $gambar = $gambarLama;
    } else{
        $gambar = upload();
    }

    $query = "UPDATE katalogproduk SET nama = ?, deskripsi = ?, harga = ?, gambar = ? WHERE id = $id ";

    $stmt = $db->prepare($query);
    $stmt->bind_param("ssss", $nama, $deskripsi, $harga, $gambar);
    $stmt->execute();
    return $stmt->affected_rows;
}

function hapusProduk($id){
    global $db;

    mysqli_query($db, "DELETE FROM katalogProduk WHERE id = $id");

    return mysqli_affected_rows($db);
    }

function cariProduk($keyword){
    $keyword = htmlspecialchars($keyword); // minimal safety

    $query = "
        SELECT * FROM produk
        WHERE nama_produk LIKE '%$keyword%'
        OR deskripsi LIKE '%$keyword%'
    ";

    return query($query);
}


function registrasi($data){
    global $db;

    $username = strtolower(stripslashes($data["username"]));
    $password = mysqli_real_escape_string($db,$data["password"]);
    $password2 = mysqli_real_escape_string($db,$data["password2"]);

    if($password !== $password2){
        echo "<script>
        alert('Konfirmasi password tidak sesuai!');
        </script>";
        return false;
    }

    $result = mysqli_query($db, "SELECT username FROM userkatalog WHERE username = '$username'");
     if(mysqli_fetch_assoc($result)){
        echo "<script>
        alert('username sudah terdaftar!');
        </script>";
        return false;
     }


    $password = password_hash($password, PASSWORD_DEFAULT);
    
    $query = "INSERT INTO userkatalog (username, password) VALUES (?, ?)";

    $stmt = $db->prepare($query);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    return $stmt->affected_rows;

}
?>



