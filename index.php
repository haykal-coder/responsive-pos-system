 <?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir POS - Tablet Mode</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
            display: flex;
            height: 100vh;
            overflow: hidden;
        }
        .produk-section {
            flex: 2;
            padding: 20px;
            overflow-y: auto;
            border-right: 2px solid #e0e0e0;
        }
        .grid-produk {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .card-produk {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #eee;
        }
        .card-produk:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }
        .card-produk img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            background-color: #eaeaea;
        }
        .card-produk h3 {
            font-size: 14px;
            margin: 10px 0 5px 0;
            color: #333;
        }
        .card-produk .harga {
            color: #2ecc71;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .card-produk .stok {
            font-size: 11px;
            color: #7f8c8d;
        }
        .billing-section {
            flex: 1;
            background: white;
            display: flex;
            flex-direction: column;
            padding: 20px;
            box-shadow: -4px 0 10px rgba(0,0,0,0.02);
        }
        .billing-header {
            border-bottom: 2px solid #f4f6f9;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        .billing-header h2 {
            margin: 0;
            color: #2c3e50;
            font-size: 20px;
        }
        .keranjang-list {
            flex: 1;
            overflow-y: auto;
        }
        .billing-footer {
            border-top: 2px solid #f4f6f9;
            padding-top: 15px;
        }
        .total-box {
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 15px;
        }
        .btn-bayar {
            width: 100%;
            background-color: #2ecc71;
            color: white;
            border: none;
            padding: 15px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-bayar:hover {
            background-color: #27ae60;
        }
        .modal-stok {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5);
            justify-content: center; align-items: center;
            z-index: 9999;
        }
        .modal-konten {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            align-items: center;
            width: 300px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .input-pin {
            font-size: 28px;
            text-align: center;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            width: 100%;
            margin: 0 auto 20px auto;
            letter-spacing: 15px;
            color: #2c3e50;
            padding: 8px 0;
            display: block;
        }
        .grid-numpad {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
            justify-items: center;
        }
        .grid-numpad button {
            background-color: #ecf0f1;
            border: none;
            width: 65px;
            height: 65px;
            border-radius: 50%;
            font-size: 22px;
            font-weight: bold;
            color: #2c3e50;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: background 0.1s;
        }
        .grid-numpad button:active {
            background-color: #bdc3c7;
        }
        .btn-primary {
            width: 85%;
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            margin: 10px auto 0 auto;
            display: block;
        }
        .bottom-sheet-stok {
            position: fixed;
            bottom: -100%; 
            left: 0;
            width: 100%;
            height: 75vh; 
            background-color: transparent;
            z-index: 9998;
            transition: bottom 0.4s cubic-bezier(0.25, 1, 0.5, 1); 
            display: flex;
            flex-direction: column;
        }
        .bottom-sheet-stok.aktif {
            bottom: 0;
        }
        .sheet-konten {
            background-color: white;
            width: 100%;
            height: 100%;
            border-top-left-radius: 25px;
            border-top-right-radius: 25px;
            box-shadow: 0 -5px 25px rgba(0,0,0,0.15);
            display: flex;
            flex-direction: column;
            padding: 15px 20px;
            box-sizing: border-box;
        }
        .sheet-handle {
            width: 50px; height: 6px;
            background-color: #bdc3c7;
            border-radius: 3px;
            margin: 0 auto 15px auto;
            cursor: pointer;
        }
        .sheet-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #f4f6f9;
            padding-bottom: 10px;
        }
        .sheet-header h3 { margin: 0; color: #2c3e50; }
        .btn-tutup-sheet {
            background-color: #e74c3c; color: white; border: none;
            padding: 8px 15px; border-radius: 6px; font-weight: bold; cursor: pointer;
        }
        .sheet-body {
            flex: 1;
            overflow-y: auto; 
            padding-top: 15px;
        }
        .tabel-stok {
            width: 100%;
            border-collapse: collapse;
        }
        .tabel-stok th {
            text-align: left; padding: 10px;
            background-color: #f8f9fa; color: #7f8c8d; font-size: 13px;
        }
        .tabel-stok td {
            padding: 15px 10px; border-bottom: 1px solid #f4f6f9;
        }
        .grup-stok-editor {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }
        .grup-stok-editor button {
            width: 35px; height: 35px; border: none; font-size: 16px; font-weight: bold; cursor: pointer; border-radius: 4px;
        }
        .btn-min { background-color: #e74c3c; color: white; }
        .btn-plus { background-color: #2ecc71; color: white; }
        .btn-ceklis { background-color: #3498db; color: white; margin-left: 5px; }
        .input-stok-manual {
            width: 50px; height: 31px; text-align: center; font-size: 16px;
            font-weight: bold; border: 1px solid #bdc3c7; border-radius: 4px;
        }
        .input-stok-manual::-webkit-inner-spin-button, 
        .input-stok-manual::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
        .btn-min-banyak {
            background-color: #e74c3c;
            color: white;
            font-size: 12px;
            font-weight: bold;
            padding: 0 5px;
            width: auto !important;
            min-width: 42px;
        }
        .btn-plus-banyak {
            background-color: #27ae60;
            color: white;
            font-size: 12px;
            font-weight: bold;
            padding: 0 5px;
            width: auto !important;
            min-width: 42px;
        }
    </style>
</head>
<body>
    <div class="produk-section">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
            <button onclick="cekAksesOwner()" style="background: none; border: none; font-size: 24px; cursor: pointer; padding: 5px 10px; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.2)'" onmouseout="this.style.transform='scale(1)'">
                ⛔
            </button>
            <h2 style="color: #2c3e50; margin:0;">Daftar Menu</h2>
        </div>
        <div class="grid-produk">
            <?php
            $ambil = mysqli_query($koneksi, "SELECT * FROM tb_produk");
            while($data = mysqli_fetch_array($ambil)){
            ?>
                <div class="card-produk" onclick="tambahKeKeranjang(<?php echo $data['id_produk'];?>, '<?php echo $data['nama_produk'];?>', <?php echo $data['harga'];?>)">
                    <img src="<?php echo $data['foto_produk']; ?>" alt="Foto Menu">
                    <h3><?php echo htmlspecialchars($data['nama_produk']);?></h3>
                    <div class="harga">Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></div>
                    <div class="stok">Stok: <?php echo $data['stok']; ?></div>
                </div>                
            <?php } ?>
        </div>
    </div>
    <div class="billing-section">
        <div class="billing-header">
            <h2>Pesanan Baru 🛒</h2>
        </div>
        <div class="keranjang-list" id="list-keranjang">
            <p style="color: #95a5a6; text-align: center; margin-top: 50px;">Belum ada pesanan yang dipilih.</p>
        </div>
        <div class="billing-footer">
            <div class="total-box">
                <span>TOTAL:</span>
                <span id="total-harga">Rp 0</span>
            </div>
            <button class="btn-bayar" onclick="prosesPembayaran()">PROSES ORDERAN</button>
        </div>
    </div>
    <div id="modal-numpad" class="modal-stok">
            <div class="modal-konten">
                <span class="tutup-modal" onclick="tutupModalPin()">x</span>
                <h3>Akses Owner</h3>
                <p>Masukkan PIN Anda</p>

                <input type="password" id="input-pin-rahasia" class="input-pin" maxlength="4" readonly>

                <div class="grid-numpad">
                    <button onclick="inputNumpad('1')">1</button>
                    <button onclick="inputNumpad('2')">2</button>
                    <button onclick="inputNumpad('3')">3</button>
                    <button onclick="inputNumpad('4')">4</button>
                    <button onclick="inputNumpad('5')">5</button>
                    <button onclick="inputNumpad('6')">6</button>
                    <button onclick="inputNumpad('7')">7</button>
                    <button onclick="inputNumpad('8')">8</button>
                    <button onclick="inputNumpad('9')">9</button>

                    <button onclick="hapusNumpad('hapus')">⌫</button> <button onclick="inputNumpad('0')">0</button><button onclick="inputNumpad('clear')">C</button>
                </div>
                <button id="btn-konfirmasi-pin" class="btn-primary" onclick="konfirmasiPinInternal()">KONFIRMASI PIN</button>
            </div>
    </div>
    <div id="panel-stok" class="bottom-sheet-stok">
        <div class="sheet-konten">
            <div class="sheet-handle" onclick="tutupBottomSheetStok()"></div>
            
            <div class="sheet-header">
                <h3>Kelola Stok Produk (Mode Owner)</h3>
                <button class="btn-tutup-sheet" onclick="tutupBottomSheetStok()">Selesai</button>
            </div>
            <div class="sheet-body">
                <table class="tabel-stok">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Stok Sekarang</th>
                            <th style="text-align: center;">Aksi Tambah Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $ambil_stok = mysqli_query($koneksi, "SELECT * FROM tb_produk");
                        while($r = mysqli_fetch_array($ambil_stok)){
                        ?>
                        <tr>
                            <td>
                                <strong style="color: #2c3e50; font-size: 14px;"><?php echo htmlspecialchars($r['nama_produk']);?></strong>
                                <div style="color: #7f8c8d; font-size: 12px;">Rp <?php echo number_format($r['harga'],0, ',', '.');?></div>
                            </td>
                            <td style="font-weight: bold; color:#2c3e50">
                                <?php echo $r['stok'];?> pcs
                            </td>
                            <td>
                                <div class="grup-stok-editor">
                                    <button type="button" class="btn-min-banyak" onclick="ubahAngkaStok(this, -100)">-100</button>
                                    <button type="button" class="btn-min-banyak" onclick="ubahAngkaStok(this, -10)">-10</button>
                                    <button type="button" class="btn-min" onclick="ubahAngkaStok(this, -1)">-</button>
                                    <input type="number" class="input-stok-manual" value="0" min="0" readonly>
                                    <button type="button" class="btn-plus" onclick="ubahAngkaStok(this, +1)">+</button>
                                    <button type="button" class="btn-plus-banyak" onclick="ubahAngkaStok(this, +10)">+10</button>
                                    <button type="button" class="btn-plus-banyak" onclick="ubahAngkaStok(this, +100)">+100</button>
                                    
                                    <button type="button" class="btn-ceklis" onclick="konfirmasiSimpanStok(<?php echo $r['id_produk']; ?>, '<?php echo $r['nama_produk']; ?>', this)">✓</button>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<script>
        let keranjang = [];
        
        function tambahKeKeranjang(id, nama, harga){
            let produkSama = keranjang.find(item => item.id_produk === id);
            if (produkSama) {
                produkSama.jumlah += 1;
            } else {
                keranjang.push({
                    id_produk: id,
                    nama_produk: nama,
                    harga: harga,
                    jumlah: 1
                });
            }
            updateTampilanKeranjang();
        }

        function updateTampilanKeranjang(){
            let listContainer = document.getElementById('list-keranjang');
            let totalContainer = document.getElementById('total-harga');
            listContainer.innerHTML = '';
            let totalHarga = 0;
            if (keranjang.length === 0){
                listContainer.innerHTML = '<p style="color: #95a5a6; text-align: center; margin-top: 50px;">Belum ada pesanan yang dipilih.</p>';
                totalContainer.innerText = 'Rp 0';
                return;
            }
            keranjang.forEach((item, index) => {
                let subtotal = item.harga * item.jumlah;
                totalHarga += subtotal;
                listContainer.innerHTML += `
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #f4f6f9;">
                        <div>
                            <strong style="color: #2c3e50; font-size: 14px;">${item.nama_produk}</strong>
                            <div style="color: #7f8c8d; font-size: 12px;">${item.jumlah} x Rp ${item.harga.toLocaleString('id-ID')}</div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="font-weight: bold; color: #2c3e50; font-size: 14px;">Rp ${subtotal.toLocaleString('id-ID')}</span>
                            <button onclick="hapusItem(${index})" style="background: #ff6b6b; color: white; border: none; border-radius: 4px; padding: 2px 6px; cursor: pointer; font-size: 11px;">X</button>
                        </div>
                    </div>
                `;
            });
            totalContainer.innerText = 'Rp ' + totalHarga.toLocaleString('id-ID');
        }

        function hapusItem(index){
            keranjang.splice(index, 1);
            updateTampilanKeranjang();
        }

        function prosesPembayaran() {
            if (keranjang.length === 0) {
                alert("Keranjang masih kosong, bro! Pilih menu dulu.");
                return;
            }
            fetch('proses_order.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(keranjang)
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert(data.pesan);
                    keranjang = [];
                    updateTampilanKeranjang();
                    window.location.reload();
                } else {
                    alert("Gagal: " + data.pesan);
                }
            })
            .catch(error => {
                console.error('Eror saat memproses orderan:', error);
                alert("Terjadi kesalahan sistem, coba lagi.");
            });
        }

        function cekAksesOwner(){
            document.getElementById('input-pin-rahasia').value = "";
            document.getElementById('modal-numpad').style.display="flex";
        }

        function tutupModalPin() {
            document.getElementById('modal-numpad').style.display="none";
        }

        function inputNumpad(nilai){
            let inputArea = document.getElementById('input-pin-rahasia');
            if (nilai === 'clear') {
                inputArea.value = "";
                return;
            }
            if (inputArea.value.length < 4) {
                inputArea.value += nilai;
            }
        }

        function hapusNumpad(){
            let inputArea = document.getElementById('input-pin-rahasia');
            inputArea.value = inputArea.value.slice(0,-1);
        }

        function konfirmasiPinInternal() {
            let pinMasuk = document.getElementById('input-pin-rahasia').value;
            if(pinMasuk.length < 4) {
                alert("Masukkan 4 digit PIN lengkap, bro!");
                return;
            }

            fetch('proses_cek_pin.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ pin: pinMasuk })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    tutupModalPin(); 
                    bukaBottomSheetStok(); 
                } else {
                    alert("PIN Salah, Bro! Akses ditolak.");
                    document.getElementById('input-pin-rahasia').value = "";
                }
            })
            .catch(err => {
                console.error("Error:", err);
                alert("Gagal terhubung ke server untuk cek PIN.");
            });
        }         

        function bukaBottomSheetStok() {
            document.getElementById('panel-stok').classList.add('aktif');
        }

        function tutupBottomSheetStok() {
            document.getElementById('panel-stok').classList.remove('aktif');
        }

        function ubahAngkaStok(tombol, arah) {
            let inputBaris = tombol.parentElement.querySelector('.input-stok-manual');
            let nilaiSekarang = parseInt(inputBaris.value) || 0;
            let nilaiBaru = nilaiSekarang + arah;
            
            if (nilaiBaru >= 0) {
                inputBaris.value = nilaiBaru;
            }
        }

        function konfirmasiSimpanStok(idProduk, namaProduk, tombolElemen) {
            let jumlahInput = parseInt(tombolElemen.parentElement.querySelector('.input-stok-manual').value) || 0;
            if (jumlahInput <= 0) {
                alert("Jumlah stok yang ditambahkan harus lebih dari 0, bro!");
                return;
            }

            let tanya = confirm(`Tambah stok ${namaProduk} sebesar ${jumlahInput} pcs?`);

            if (tanya) {
                fetch('proses_tambah_stok.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id_produk: idProduk,
                        jumlah_tambah: jumlahInput
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert(data.pesan);
                        tombolElemen.parentElement.querySelector('.input-stok-manual').value = "0";
                        window.location.reload();
                    } else {
                        alert("Gagal: " + data.pesan);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Terjadi gangguan koneksi sistem.");
                });
            }
        }
    </script>
</body>
</html> 