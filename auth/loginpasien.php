<?php
require_once "../config/config.php";
if (isset($_SESSION['usernamepasien'])) {
    echo "<script>window.location='" . base_url('Dashboard/indexpasien.php') . "';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Pasien — Sistem Pakar Gizi Anak</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
        }

        /* ===== PANEL KIRI ===== */
        .left-panel {
            flex: 1;
            background: linear-gradient(145deg, #1a4a8b 0%, #2563eb 50%, #3b82f6 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 40px;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            top: -100px; left: -100px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            bottom: -80px; right: -80px;
        }

        .left-panel .brand-icon {
            width: 90px; height: 90px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 28px;
            border: 3px solid rgba(255,255,255,0.3);
            z-index: 1;
        }

        .left-panel .brand-icon i { font-size: 2.5rem; color: white; }

        .left-panel h1 {
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 12px;
            z-index: 1;
        }

        .left-panel p {
            color: rgba(255,255,255,0.8);
            text-align: center;
            font-size: 0.95rem;
            line-height: 1.7;
            max-width: 300px;
            z-index: 1;
        }

        .left-panel .steps {
            margin-top: 40px;
            z-index: 1;
            width: 100%;
            max-width: 320px;
        }

        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 16px;
        }

        .step-num {
            width: 30px; height: 30px;
            background: rgba(255,255,255,0.2);
            border: 1.5px solid rgba(255,255,255,0.4);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
        }

        .step-text { color: rgba(255,255,255,0.85); font-size: 0.875rem; padding-top: 4px; }

        /* ===== PANEL KANAN ===== */
        .right-panel {
            flex: 0 0 460px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 50px;
            background: white;
        }

        .right-panel .login-header {
            text-align: center;
            margin-bottom: 36px;
            width: 100%;
        }

        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 4px 14px;
            border-radius: 20px;
            margin-bottom: 14px;
            letter-spacing: 0.4px;
        }

        .right-panel h2 {
            font-size: 1.7rem;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 6px;
        }

        .right-panel .subtitle { color: #718096; font-size: 0.875rem; }

        .form-label-custom {
            font-size: 0.82rem;
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 6px;
            letter-spacing: 0.3px;
        }

        .input-wrapper {
            position: relative;
            margin-bottom: 20px;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 0.9rem;
            z-index: 2;
        }

        .input-wrapper input {
            width: 100%;
            padding: 12px 14px 12px 40px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.9rem;
            color: #2d3748;
            background: #f8fafc;
            transition: all 0.2s;
            outline: none;
        }

        .input-wrapper input:focus {
            border-color: #2563eb;
            background: white;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            cursor: pointer;
            font-size: 0.9rem;
            z-index: 2;
        }

        .toggle-password:hover { color: #4a5568; }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 8px;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #1e40af, #1d4ed8);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(37,99,235,0.35);
        }

        .btn-login:active { transform: translateY(0); }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0;
            color: #cbd5e0;
            font-size: 0.8rem;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        .btn-admin {
            width: 100%;
            padding: 12px;
            background: transparent;
            color: #27ae60;
            border: 1.5px solid #c6f6d5;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-admin:hover {
            background: #f0fff4;
            border-color: #27ae60;
            color: #219a52;
            text-decoration: none;
        }

        .alert-error {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-left: 4px solid #e53e3e;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.875rem;
            color: #c53030;
        }

        .footer-text {
            text-align: center;
            margin-top: 32px;
            font-size: 0.78rem;
            color: #a0aec0;
        }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { flex: 1; padding: 40px 28px; }
        }
    </style>
</head>
<body>

<!-- Panel Kiri -->
<div class="left-panel">
    <div class="brand-icon">
        <i class="fas fa-user-injured"></i>
    </div>
    <h1>Portal Pasien<br>Gizi Anak</h1>
    <p>Lakukan diagnosa mandiri dan pantau riwayat kesehatan anak Anda</p>

    <div class="steps">
        <div class="step-item">
            <div class="step-num">1</div>
            <div class="step-text">Login menggunakan akun pasien yang telah terdaftar</div>
        </div>
        <div class="step-item">
            <div class="step-num">2</div>
            <div class="step-text">Pilih gejala yang dialami oleh anak</div>
        </div>
        <div class="step-item">
            <div class="step-num">3</div>
            <div class="step-text">Sistem akan mendiagnosa jenis gizi buruk</div>
        </div>
        <div class="step-item">
            <div class="step-num">4</div>
            <div class="step-text">Dapatkan rekomendasi penanganan yang tepat</div>
        </div>
    </div>
</div>

<!-- Panel Kanan -->
<div class="right-panel">
    <div class="login-header">
        <div class="role-badge"><i class="fas fa-user-injured"></i> Pasien</div>
        <h2>Login Pasien</h2>
        <p class="subtitle">Masuk untuk melakukan diagnosa gizi anak</p>
    </div>

    <?php
    if (isset($_POST['login'])) {
        $pasien = trim(mysqli_real_escape_string($con, $_POST['username']));
        $pass = trim($_POST['password']);
        $sql_pasien = mysqli_query($con, "SELECT * FROM pasien WHERE usernameuser ='$pasien'") or die(mysqli_error($con));
        $row = mysqli_fetch_array($sql_pasien);
        if ($row && password_verify($pass, $row['password_user'])) {
            $_SESSION['id_pasien'] = $row['id_pasien'];
            $_SESSION['nama_pasien'] = $row['nama_pasien'];
            $_SESSION['usernamepasien'] = $pasien;
            echo "<script>window.location='" . base_url('Dashboard/indexpasien.php') . "';</script>";
        } else { ?>
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i>
                Username atau password salah. Silakan coba lagi.
            </div>
    <?php }
    } ?>

    <form method="POST" action="#" style="width:100%">
        <div class="input-wrapper">
            <label class="form-label-custom">Username</label>
            <i class="fas fa-user input-icon" style="top:calc(50% + 13px)"></i>
            <input type="text" name="username" placeholder="Masukkan username pasien" required autofocus>
        </div>

        <div class="input-wrapper">
            <label class="form-label-custom">Password</label>
            <i class="fas fa-lock input-icon" style="top:calc(50% + 13px)"></i>
            <input type="password" name="password" id="passwordField" placeholder="Masukkan password" required>
            <span class="toggle-password" onclick="togglePass()">
                <i class="fas fa-eye" id="eyeIcon"></i>
            </span>
        </div>

        <button type="submit" name="login" class="btn-login">
            <i class="fas fa-sign-in-alt"></i> Masuk sebagai Pasien
        </button>
    </form>

    <div class="divider">atau</div>

    <a href="login.php" class="btn-admin">
        <i class="fas fa-user-shield"></i> Login sebagai Admin
    </a>

    <div class="footer-text">
        &copy; <?= date('Y') ?> Sistem Pakar Gizi Anak &mdash; Metode Naive Bayes
    </div>
</div>

<script>
function togglePass() {
    const f = document.getElementById('passwordField');
    const e = document.getElementById('eyeIcon');
    if (f.type === 'password') {
        f.type = 'text';
        e.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        f.type = 'password';
        e.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
</body>
</html>
