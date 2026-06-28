<?php
$koneksi = mysqli_connect("localhost","root","","db_kasir");
if (mysqli_connect_errno()){
    echo "Connesction Database cashier Failed" . mysqli_connect_error();
}
?>