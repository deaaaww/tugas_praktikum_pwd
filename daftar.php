<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="ubah.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Komunitas Pecinta Kucing</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="daftar.php">Daftar</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="design.php">Design</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
      
  <div class="container">
    <h2 class="text-center">
      Pendaftaran Komunitas Kucing
    </h2>
        
  <div class="row justify-content-center">
    <div class="col-md-7 form">
      <form method="post" action="proses.php">
        <div class="row mb-3">
          <label for="nama_lengkap" class="col-sm-6 col-form-label">Nama Lengkap</label>
          <div class="col-sm-6">
            <input type="text" class="form-control" id="nama_lengkap" name="nama" required>
          </div>
        </div>
        <hr>
        <div class="row mb-3">
          <label for="tanggal_lahir" class="col-sm-6 col-form-label">Tanggal Lahir</label>
          <div class="col-sm-6">
            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
          </div>
        </div>
        <hr>
        <div class="row mb-3">
          <label for="umur" class="col-sm-6 col-form-label">Kelompok Umur</label>
          <div class="col-sm-6">
            <select class="form-select" id="umur" name="umur" required>
              <option value="" disabled selected>Pilih salah satu</option>
              <option value="Anak-anak">Anak-anak</option>
              <option value="Remaja">Remaja</option>
              <option value="Dewasa">Dewasa</option>
            </select>
          </div>
        </div>
        <hr>
        <div class="row mb-3">
          <label class="col-sm-6 col-form-label">Jenis Kelamin</label>
          <div class="col-sm-6">
            <div class="form-check">
              <label>
                <input class="form-check-input" type="radio" name="jenis_kelamin" value="Laki-Laki" required>
                  Laki-Laki
              </label>
            </div>
            <div class="form-check">
              <label>
                <input class="form-check-input" type="radio" name="jenis_kelamin" value="Perempuan" required>
                  Perempuan
              </label>
            </div>
          </div> 
        </div>
        <hr>
        <div class="row mb-3">
          <label class="col-sm-6 col-form-label">Hobi</label>
          <div class="col-sm-6">
            <div class="form-check">
              <label>
                <input class="form-check-input" type="checkbox" name="hobi[]" value="main game">
                Main Game
              </label>
            </div>
            <div class="form-check">
              <label>
                <input class="form-check-input" type="checkbox" name="hobi[]" value="ngoding">
                Ngoding
              </label>
            </div>
            <div class="form-check">
              <label>
                <input class="form-check-input" type="checkbox" name="hobi[]" value="bermain kucing">
                Bermain dengan kucing
              </label>
            </div>
          </div> 
        </div>
        <hr>
        <div class="row mb-3">
          <label for="asal_daerah" class="col-sm-6 col-form-label">Asal Daerah</label>
          <div class="col-sm-6">
            <input type="text" class="form-control" id="asal_daerah" name="asal_daerah" required>
          </div>
        </div>
        <hr>
        <div class="row mb-3">
          <label for="alasan" class="col-sm-6 col-form-label">Alasan ingin bergabung</label>
          <div class="col-sm-6">
            <textarea class="form-control" id="alasan" name="alasan" rows="3" required></textarea>
          </div>
        </div>
        <hr>

        <div class="text-center">
          <button type="submit" class="btn btn-success">KIRIM PENDAFTARAN</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>