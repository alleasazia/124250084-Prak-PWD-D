<?php
$perusahaan = $_POST['perusahaan'];
$email      = $_POST['email'];
$password   = $_POST['password'];
$jumlah     = $_POST['jumlah'];
$layanan    = $_POST['layanan'];
$member     = $_POST['member'];

$paket_list = [
    "basic" => ["nama" => "Basic Delivery", "tarif" => 5000],
    "premium" => ["nama" => "Premium AI Routing", "tarif" => 8000],
    "enterprise" => ["nama" => "Enterprise Logistics", "tarif" => 12000]
];

$paket = $paket_list[$layanan]["nama"];
$tarif = $paket_list[$layanan]["tarif"];

$biaya = $jumlah * $tarif;
if ($member == "Priority") {
    $biaya += 20000;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Registration Data - skyvora.</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/style.css" />
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">skyvora.</a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>
            </ul>
        </div>
    </nav>

    <section class="py-5">
        <div class="container">

            <div class="card shadow-sm border-0 p-5 mx-auto" style="max-width:700px">

                <h2 class="fw-bold mb-4 text-center">
                    Data Registrasi Mitra
                </h2>

                <?php
                $data_registrasi = [
                    "Nama Perusahaan" => $perusahaan,
                    "Email" => $email,
                    "Jumlah Paket" => $jumlah,
                    "Paket Layanan" => $paket,
                    "Tipe Member" => $member,
                    "Tarif per Paket" => "Rp " . number_format($tarif)
                ];

                foreach ($data_registrasi as $label => $value) {
                    echo "<p><b>$label:</b> $value</p>";
                }
                ?>
                <?php
                if ($member == "Priority") {
                    echo "<p><b>Biaya Priority Service:</b> Rp 20.000</p>";
                }
                ?>
                <hr>

                <h4 class="fw-bold">
                    Estimasi Biaya: Rp <?php echo number_format($biaya); ?>
                </h4>

                <div class="text-center mt-4">

                    <a href="sukses.php?nama=<?php echo $perusahaan; ?>&paket=<?php echo $paket; ?>&biaya=<?php echo $biaya; ?>"
                        class="btn btn-dark px-4">
                        Continue
                    </a>

                </div>

            </div>

        </div>
    </section>

    <footer class="bg-dark text-white text-center p-3 mt-5">
        © 2026 skyvora. All rights reserved.
    </footer>

</body>

</html>