<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputdata = json_decode(file_get_contents('php://input'), true);

    if (isset($inputdata['id_produk']) && isset($inputdata['jumlah_tambah'])) {
        $id_produk = mysqli_real_escape_string($koneksi, $inputdata['id_produk']);
        $jumlah_tambah = intval($inputdata['jumlah_tambah']);

        if ($jumlah_tambah > 0) {
            $query = "UPDATE tb_produk SET stok = stok + $jumlah_tambah WHERE id_produk = '$id_produk'";
            $eksekusi = mysqli_query($koneksi, $query);

            if ($eksekusi) {
                echo json_encode([
                    'status' => 'success',
                    'pesan' => 'Stok berhasil ditambahkan!'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'pesan' => 'Gagal Menambahkan.'
                ]);
            } 
        } else {
            echo json_encode([
                'status' => 'error',
                'pesan' => 'Jumlah harus lebih dari 0'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'pesan' => 'Parameter data tidak lengkap'
        ]);
    } 
} else {
    echo json_encode([
        'status' => 'error',
        'pesan' => 'Akses Ditolak, Metode harus post.'
    ]);
}


?>