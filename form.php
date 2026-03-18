<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register - skyvora.</title>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />

  <style>
    .form-btn {
      min-width: 120px;
      padding: 10px 0;
      border-radius: 8px;
      font-weight: 500;
    }

    .btn-reset {
      background-color: #6c757d;
      color: white;
      border: none;
    }

    .btn-reset:hover {
      background-color: #5c636a;
    }

    .btn-register {
      background-color: #1f1f1f;
      color: white;
      border: none;
    }

    .btn-register:hover {
      background-color: #000;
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

  <section class="py-5 content">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8">
          <div class="card shadow-sm p-5 border-0 form-card">
            <h3 class="mb-2 text-center fw-bold">Create Account</h3>
            <p class="text-center text-muted mb-4">
              Complete the form below to access skyvora.’s autonomous delivery
              platform
            </p>

            <form action="proses.php" method="POST">
              <div class="mb-3">
                <label class="form-label">Nama Perusahaan</label>
                <input type="text" name="perusahaan" class="form-control" required />
              </div>

              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Email</label>
                  <input type="email" name="email" class="form-control" required />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Password</label>
                  <input type="password" name="password" class="form-control" required minlength="8" />
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Jumlah Paket per Hari</label>
                <input type="number" name="jumlah" class="form-control" required min="10" />
              </div>

              <div class="mb-3">
                <label class="form-label">Paket Layanan</label>
                <select name="layanan" class="form-select" required>
                  <option value="">Pilih Paket</option>
                  <option value="basic">
                    Basic Delivery (Kirim paket harian dengan mudah)
                  </option>
                  <option value="premium">
                    Premium AI Routing (Kirim cepat dan hemat waktu)
                  </option>
                  <option value="enterprise">
                    Enterprise Logistics (Layanan lengkap dengan prioritas
                    support)
                  </option>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label d-block">Tipe Member</label>

                <div class="form-check">
                  <input class="form-check-input" type="radio" name="member" value="Standard" required />
                  <label class="form-check-label">Standard</label>
                </div>

                <div class="form-check">
                  <input class="form-check-input" type="radio" name="member" value="Priority" />
                  <label class="form-check-label">Priority</label>
                </div>
              </div>

              <div class="mb-3 form-check">
                <input type="checkbox" name="setuju" class="form-check-input" required />
                <label class="form-check-label">
                  Saya menyetujui syarat dan ketentuan
                </label>
              </div>

              <div class="d-flex justify-content-between">
                <button type="reset" class="btn btn-secondary px-4">
                  Reset
                </button>

                <button type="submit" class="btn btn-dark px-4">
                  Register
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer class="bg-dark text-white text-center p-3 mt-auto">
    © 2026 skyvora. All rights reserved.
  </footer>
</body>

</html>