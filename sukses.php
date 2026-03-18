<?php
$nama  = $_GET['nama'];
$paket = $_GET['paket'];
$biaya = $_GET['biaya'];
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registration Successful - skyvora.</title>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet" />

  <style>
    body {
      background-color: #ffffff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .success-card {
      border-radius: 20px;
      border: none;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
      background-color: #f5f6f8;
    }

    .icon-circle {
      width: 70px;
      height: 70px;
      background-color: #ffffff;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 26px;
      color: #1f1f1f;
      margin: 0 auto 20px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.04);
    }

    .modern-btn {
      background-color: #1f1f1f;
      color: white;
      padding: 10px 28px;
      border-radius: 8px;
      border: none;
      transition: 0.3s ease;
    }

    .modern-btn:hover {
      opacity: 0.9;
    }

    .content {
      flex: 1;
      display: flex;
      align-items: center;
    }
  </style>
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

  <section class="content">
    <div class="container text-center">
      <div class="card p-5 success-card mx-auto" style="max-width: 600px">
        <div class="icon-circle">✓</div>

        <h2 class="fw-bold mb-3">Registration Successful!</h2>

        <p class="text-muted mb-4">
          Thank you <b><?php echo $nama; ?></b> for registering as a Skyvora partner.<br>
          Selected service: <b><?php echo $paket; ?></b><br>
          Estimated daily cost: <b>Rp <?php echo number_format($biaya); ?></b>
        </p>

        <a href="index.php" class="btn modern-btn"> Back to Home </a>
      </div>
    </div>
  </section>

  <footer class="bg-dark text-white text-center p-3 mt-auto">
    © 2026 skyvora. All rights reserved.
  </footer>
</body>

</html>