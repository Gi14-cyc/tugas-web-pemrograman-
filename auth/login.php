<?php
session_start();
require_once "../config/koneksi.php";

if (isset($_POST['login'])) {
    // Mengamankan input email dari SQL Injection
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        if (password_verify($password, $data['password'])) {
            $_SESSION['id'] = $data['id'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['role'] = $data['role'];

            // Pengaturan Redirect Berdasarkan Role
            if ($data['role'] == 'ketua') {
                header("Location: ../admin/dashboard.php");
                exit;
            } elseif ($data['role'] == 'penulis') {
                // Arahkan penulis ke halaman kelola artikel
                header("Location: ../admin/artikel.php"); 
                exit;
            } else {
                // Admin
                header("Location: ../admin/index.php");
                exit;
            }
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --coklat-susu-muda: #f6ede4;
            --coklat-susu: #e7d3be;
            --bg-kartu: #fffdfb;
            --coklat-tua: #4b2613;
            --coklat-tua-hover: #361a0c;
            --teks-gelap: #2b160c;
            --garis-halus: rgba(75, 38, 19, 0.14);
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, var(--coklat-susu-muda) 0%, var(--coklat-susu) 100%);
            color: var(--teks-gelap);
            font-family: 'Plus Jakarta Sans', sans-serif;
            padding: 24px 0;
        }

        .login-card {
            background-color: var(--bg-kartu);
            border: 1px solid var(--garis-halus);
            border-radius: 18px;
            box-shadow: 0 18px 40px -18px rgba(43, 22, 12, 0.28);
        }

        .login-title {
            font-family: 'Playfair Display', serif;
            color: var(--coklat-tua);
            letter-spacing: 0.03em;
        }

        .form-label {
            color: var(--coklat-tua);
            font-weight: 500;
            font-size: 0.92rem;
        }

        .form-control {
            background-color: #fcf8f4;
            border: 1px solid rgba(75, 38, 19, 0.2);
            border-radius: 10px;
            padding: 0.65rem 0.85rem;
            color: var(--teks-gelap);
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: var(--coklat-tua);
            box-shadow: 0 0 0 0.2rem rgba(75, 38, 19, 0.14);
        }

        .btn-coklat {
            background-color: var(--coklat-tua);
            border: none;
            color: #fffaf5;
            border-radius: 10px;
            padding: 0.7rem 1rem;
            font-weight: 600;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .btn-coklat:hover,
        .btn-coklat:focus {
            background-color: var(--coklat-tua-hover);
            color: #ffffff;
            transform: translateY(-1px);
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card p-2">
                    <div class="card-body p-4">
                        <h3 class="text-center login-title mb-4">
                            LOGIN ADMIN
                        </h3>

                        <?php if (isset($error)) { ?>
                            <div class="alert alert-danger py-2 small rounded-3">
                                <?php echo $error; ?>
                            </div>
                        <?php } ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" name="login" class="btn btn-coklat w-100">
                                Login
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>