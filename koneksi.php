<?php
// untuk mengkoneksikan ke database kasir_firda
$koneksi = mysqli_connect("localhost", "root", "", "kasir_project");

//jika tidak koneksi maka akan muncul pemberitahuan "Koneksi ke database gagal!"
if(!$koneksi) {
    echo "Koneksi ke database gagal!";
}
