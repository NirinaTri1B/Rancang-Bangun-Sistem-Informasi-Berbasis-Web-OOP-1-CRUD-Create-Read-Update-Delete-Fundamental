<?php
// koneksi.php

session_start(); // Baris 1: PENTING! Untuk memulai/melanjutkan sesi.

class database {

    var $host = "localhost";
    var $username = "root";
    var $password = "";
    var $database = "belajar_oop";
    var $koneksi = "";

    function __construct(){
        $this->koneksi = mysqli_connect($this->host, $this->username, $this->password, $this->database);
        if(mysqli_connect_errno()){
            echo "Koneksi database gagal : " . mysqli_connect_error();
        }
    }

    // --- Method Autentikasi (LOGIN) ---
    public function login($username, $password) { // Baris Tambahan
        // Gunakan prepared statement untuk keamanan (lebih baik) atau minimal mysqli_real_escape_string
        $username_safe = mysqli_real_escape_string($this->koneksi, $username);
        $password_safe = mysqli_real_escape_string($this->koneksi, $password);

        // Query untuk mencari user
        // ASUMSI: Anda memiliki tabel 'user' dengan kolom 'username' dan 'password'
        $query = "SELECT * FROM user WHERE username='$username_safe' AND password='$password_safe'"; 
        $result = mysqli_query($this->koneksi, $query);
        $cek = mysqli_num_rows($result);

        if ($cek > 0) {
            // Atur variabel sesi jika login berhasil
            $_SESSION['status'] = "login";
            $_SESSION['username'] = $username;
            return true;
        } else {
            return false; // Login gagal
        }
    }

    // --- Method CRUD (TAMPIL DATA) ---
    public function tampil_data(){
        $data = mysqli_query($this->koneksi, "select * from tb_barang");
        $hasil = [];
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }
    
    // --- Method CRUD (TAMBAH DATA) ---
    public function tambah_data($nama_barang, $stok, $harga_beli, $harga_jual){
        // Tambahkan proses insert data ke database Anda di sini
        mysqli_query($this->koneksi, "INSERT INTO tb_barang (nama_barang, stok, harga_beli, harga_jual) VALUES ('$nama_barang', '$stok', '$harga_beli', '$harga_jual')");
    }

    // --- Method CRUD (EDIT DATA) ---
    public function edit_data($id_barang, $nama_barang, $stok, $harga_beli, $harga_jual){
        // Tambahkan proses update data ke database Anda di sini
        mysqli_query($this->koneksi, "UPDATE tb_barang SET nama_barang='$nama_barang', stok='$stok', harga_beli='$harga_beli', harga_jual='$harga_jual' WHERE id_barang='$id_barang'");
    }

    // --- Method CRUD (DELETE DATA) ---
    public function delete_data($id_barang){
        // Tambahkan proses delete data dari database Anda di sini
        mysqli_query($this->koneksi, "DELETE FROM tb_barang WHERE id_barang='$id_barang'");
    }

    // --- Method CRUD (CARI DATA) ---
    public function cari_data($nama_barang){
        // Tambahkan proses cari data ke database Anda di sini
        $data = mysqli_query($this->koneksi, "SELECT * FROM tb_barang WHERE nama_barang LIKE '%$nama_barang%'");
        $hasil = [];
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }
}
// Baris terakhir di koneksi.php
$koneksi = new database(); 
?>