<?php
// Function untuk membaca data
function readData()
{
    $file = "inventory.json";
    // Cek file json apakah sudah ada
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }
    // Membaca data dari inventory.json disimpan ke variabel $data
    $data = file_get_contents($file);
    // mengembalikan nilai berbentuk array dari object
    return json_decode($data, true);
}

// Function untuk menyimpan data
function saveData($data)
{
    file_put_contents(
        "inventory.json",
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
    );
}

$errors = [];
if (isset($_POST["tambah"])) {
    // Ambil semua nilai di dalam input
    $nama = $_POST["nama"];
    $foto = $_POST["foto"];
    $jenis = $_POST["jenis"];
    $status = $_POST["status"];

    // Validasi Input Nama Perangkat
    if ($nama == "") {
        $errors[] = "wajib diisi.";
    }

    // Validasi Input untuk url foto
    if ($foto == "") {
        $errors[] = "URL foto wajib diisi.";
    } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
        $errors[] = "Format URL tidak valid.";
    } else {
        // Validasi ekstensi gambar
        $allowedExtensions = ["jpg"];
        // Mendapatkan ekstensi dari sebuah url
        $ext = strtolower(
            pathinfo(
                parse_url($foto, PHP_URL_PATH),
                PATHINFO_EXTENSION
            )
        );

        if (!in_array($ext, $allowedExtensions)) {
            $errors[] = "URL harus berupa file gambar .jpg";
        }
    }

    // Jika tidak ada error simpan data
    if (empty($errors)) {
        // panggil function readData()
        $data = readData();

        $data[] = [
            "id" => time(),
            "nama" => $nama,
            "foto" => $foto,
            "jenis" => $jenis,
            "status" => $status
        ];

        // simpan data
        saveData($data);
        header("Location: index.php");
        exit;
    }
}

// Hapus data
if (isset($_GET["hapus"])) {
    $id = $_GET["hapus"];
    $data = readData();

    $data = array_filter($data, function ($item) use ($id) {
        return $item["id"] != $id;
    });
    saveData(array_values($data));
    header("Location: index.php");
    exit;
}

$data = readData();
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    
  <div class="container py-5">
        <h1 class="mb-2 text-center">Mini Inventory Properti</h1>

        <div class="card mb-4">
            <div class="card-body">

                <!-- Menampilkan error jika ada -->
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">

                    <!-- Input Nama Properti -->
                    <div class="mb-3">
                        <input type="text" name="nama" class="form-control" placeholder="Nama Properti" />
                    </div>

                    <!-- Input URL Foto -->
                    <div class="mb-3">
                        <input type="text" name="foto" class="form-control" placeholder="URL Foto JPG" />
                    </div>

                    <!-- Input Jenis dan Status Properti -->
                    <div class="row">
                        <div class="col-md-6">
                            <select name="jenis" class="form-select">
                                <option selected disabled>Pilih Jenis Properti</option>
                                <option value="Rumah">Rumah</option>
                                <option value="Ruko">Ruko</option>
                                <option value="Tanah">Tanah</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <select name="status" class="form-select">
                                <option selected disabled>Pilih Status</option>
                                <option value="Tersedia">Tersedia</option>
                                <option value="Terjual">Terjual</option>
                            </select>
                        </div>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit" name="tambah" class="mt-4 btn btn-md btn-success w-100">
                            Tambahkan Properti
                    </button>

                </form>

            </div>
        </div>

        <!-- Tombol Filter -->
        <div class="mb-4 text-center">
            <button class="btn btn-primary filter-btn" data-filter="Semua">Semua</button>
            <button class="btn btn-primary filter-btn" data-filter="Rumah">Rumah</button>
            <button class="btn btn-primary filter-btn" data-filter="Ruko">Ruko</button>
            <button class="btn btn-primary filter-btn" data-filter="Tanah">Tanah</button>
            <button class="btn btn-primary filter-btn" data-filter="Tersedia">Tersedia</button>
            <button class="btn btn-primary filter-btn" data-filter="Terjual">Terjual</button>
        </div>

        <!-- Daftar Properti -->
        <div class="row">
            <!-- Card Properti -->
            <?php foreach ($data as $item): ?>
                <div class="col-md-4 mb-4 card-item" 
                    data-kategori="<?= $item['jenis'] ?>"
                    data-status="<?= $item['status'] ?>">

                    <div class="card h-100 shadow-md">
                        <img src="<?= $item["foto"] ?>" style="height: 200px; object-fit: cover;" />

                        <div class="card-body text-center">
                            <h5 class="card-title"><?= $item["nama"] ?></h5>
                            <p class="mb-1">Jenis: <?= $item["jenis"] ?></p>
                            <p class="mb-1">Status: <?= $item["status"] ?></p>

                            <a href="?hapus=<?= $item['id'] ?>" class="mt-2 btn btn-sm btn-danger"
                                onclick="return confirm('Yakin ingin menghapus?')">
                                Hapus
                            </a>
                        </div>
                    </div>
                    
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
    <!-- Script untuk Filter Properti -->
    <script>
        // Menambahkan event listener ke setiap tombol filter
        document.querySelectorAll(".filter-btn").forEach((button) => {
            // Ketika tombol filter diklik
            button.addEventListener("click", function () {
                // Mendapatkan nilai filter dari atribut data-filter
                let filter = this.dataset.filter;

                // Menampilkan atau menyembunyikan card properti berdasarkan filter
                document.querySelectorAll(".card-item").forEach((card) => {
                    let kategori = card.dataset.kategori;
                    let status = card.dataset.status;

                    if (
                        filter === "Semua" ||
                        kategori === filter ||
                        status === filter
                    ) {
                        card.style.display = "block";
                    } else {
                        card.style.display = "none";
                    }
                });
            });
        });
    </script>

  </body>
</html>