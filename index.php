<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK N 4 TSM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
    <!-- NAV -->
     <?php include 'navbar.php';?>
    <!-- TUTUP NAV -->


    <!-- FOTO -->
     <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
       <div class="carousel-inner">
         <div class="carousel-item active">
           <img src="./img/smk.jpeg" class="d-block w-100" alt="...">
         </div>
       </div>
     </div>
    <!-- TUTUP FOTO -->

    <!-- BERITA -->
     <div class="row">
        <div class="col-lg-12 p-5">
            <h2 class="text-center my-3">Berita</h2>
            <div class="row">
                <div class="col lg-6">
                    <div class="card">
                        <div class="card-header text-center">
                            <img src="./img/PTO.jpeg" alt="JUDUL" width="800" height="400" style="border-radius: 4px;">
                        </div>
                        <div class="card-body">
                            <h3>judul berita</h3>
                            <div class="text-center my-4">
                                <button type="button" class="btn btn-primary">Klik Disini</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col lg-6">
                    <div class="card">
                        <div class="card-header  text-center">
                            <img src="./img/PTO.jpeg" alt="JUDUL" width="800" height="400" style="border-radius: 4px;">
                        </div>
                        <div class="card-body">
                            <h3>judul berita</h3>
                            <div class="text-center my-4">
                                <button type="button" class="btn btn-primary">Klik Disini</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
     </div>
    <!-- TUTUP BERITA -->

    <!-- GALERI -->
     <div class="row">
        <div class="col-lg-12 p-5">
            <h2 class="text-center my-3">Galeri</h2>
            <div class="row">
                <div class="col-lg-3">
                    <div class="card P-4">
                        <div class="card-header P-4">
                            <img src="./img/upcra.jpg" alt="Safety Riding" width="400" height="250" style="border-radius: 5px;">
                            <div class="div-class text-center my-4">
                                <p>Upacara Hari Senin</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card P-4">
                        <div class="card-header P-4">
                            <img src="./img/mbg.JPG" alt="Safety Riding" width="400" height="250" style="border-radius: 5px;">
                            <div class="div-class text-center my-4">
                                <p>MBG</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card P-4">
                        <div class="card-header P-4">
                            <img src="./img/JS.JPG" alt="Safety Riding" width="400" height="250" style="border-radius: 5px;">
                            <div class="div-class text-center my-4">
                                <p>Jalan Sehat HUT RI-80</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card P-4">
                        <div class="card-header P-4">
                            <img src="./img/PTO.jpeg" alt="Safety Riding" width="400" height="250" style="border-radius: 5px;">
                            <div class="div-class text-center my-4">
                                <p>SAFETY RIDING</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center my-4">
                    <a class="btn btn-primary" href="galeri.php">Intip Lainnya</a>
                </div>
            </div>
        </div>
     </div>
    <!-- TUTUP GALERI -->

    <!-- STATISTIK -->
     <div class="row">
        <div class="col-lg-12 p-5">
            <h2 class="text-center my-3">STATISTIK</h2>
            <div class="row">
                <div class="col-lg-3">
                    <div class="card text-center bg-primary text-white">
                        <h2>1500</h2>
                        <p>Siswa</p>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card text-center bg-primary text-white">
                        <h2>5</h2>
                        <p>Jurusan</p>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card text-center bg-primary text-white">
                        <h2>82</h2>
                        <p>Guru</p>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card text-center bg-primary text-white">
                        <h2>18</h2>
                        <p>Ekstrakurikuler</p>
                    </div>
                </div>
            </div>
        </div>
     </div>
    <!-- TUTUP STATISTIK -->
</body>
</html>