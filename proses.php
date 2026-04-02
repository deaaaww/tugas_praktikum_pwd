<?php
session_start();
include 'koneksi.php';

$nama = $_POST['nama'];
$tanggal_lahir = $_POST['tanggal_lahir'];   
$umur = $_POST['umur'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$hobi = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "";
$asal_daerah = $_POST['asal_daerah'];
$alasan = $_POST['alasan'];
$query = "INSERT INTO identitas (nama, tanggal_lahir, umur, jenis_kelamin, hobi, asal_daerah, alasan) VALUES ('$nama', '$tanggal_lahir', '$umur', '$jenis_kelamin', '$hobi', '$asal_daerah', '$alasan')";

$result = mysqli_query($koneksi, $query);

if($result){
    $_SESSION["logged_in"] = true;
    header("Location: design.php");
    exit();
} else {
    echo "Data tidak berhasil disimpan" . mysqli_error($koneksi);
}