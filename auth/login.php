<?php
require_once "../config/config.php";
if (isset($_SESSION['username'])) {
    echo "<script>window.location='" . base_url() . "';</script>";
} else {
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Sistem Pakar Gizi Anak</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #0f0f1a;
        }

        /* ── LEFT PANEL ── */
        .left-panel {
            flex: 1;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 48px;
            overflow: hidden;
            background: #0f0f1a;
        }

        /* Animated gradient orbs */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.35;
            animation: drift 8s ease-in-out infinite alternate;
        }
        .orb-1 { width: 420px; height: 420px; background: #4f46e5; top: -120px; left: -80px; }
        .orb-2 { width: 300px; height: 300px; background: #7c3aed; bottom: -80px; right: 60px; animation-delay: 2s; }
        .orb-3 { width: 200px; height: 200px; background: #0ea5e9; top: 50%; left: 40%; animation-delay: 4s; }

        @keyframes drift {
            from { transform: translate(0, 0) scale(1); }
            to   { transform: translate(20px, -20px) scale(1.08); }
        }

        .left-content { position: relative; z-index: 2; text-align: center; max-width: 380px; }

        .logo-ring {
            width: 88px; height: 88px;
            border-radius: 50%;
            background: rgba(99,102,241,0.15);
            border: 1px solid rgba(99,102,241,0.4);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 28px;
            box-shadow: 0 0 40px rgba(99,102,241,0.3);
        }
        .logo-ring i { font-size: 2.2rem; color: #818cf8; }

        .left-content h1 {
            font-size: 2rem; font-weight: 700;
            color: #f1f5f9;
            line-height: 1.25;
            margin-bottom: 14px;
        }

        .left-content h1 span {
            background: linear-gradient(90deg, #818cf8, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .left-content p {
            color: #94a3b8;
            font-size: 0.9rem;
            line-height: 1.7;
            margin-bottom: 36px;
        }

        .stat-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 8px;
        }

        .stat-box {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 14px 10px;
            text-align: center;
        }

        .stat-box .num {
            display: block;
            font-size: 1.4rem;
            font-weight: 700;
            color: #818cf8;
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-box .lbl {
            font-size: 0.7rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ── RIGHT PANEL ── */
        .right-panel {
            flex: 0 0 460px;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 56px 48px;
        }

        .form-header { text-align: center; margin-bottom: 36px; width: 100%; }

        .role-chip {
            display: inline-flex; align-items: center; gap: 6px;
            background: #eef2ff;
            color: #4338ca;
            font-size: 0.75rem; font-weight: 600;
            padding: 4px 14px; border-radius: 20px;
            margin-bottom: 14px;
        }

        .form-header h2 {
            font-size: 1.75rem; font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .form-header p { color: #64748b; font-size: 0.875rem; }

        .field { margin-bottom: 20px; }
        .field label {
            display: block;
            font-size: 0.8rem; font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
            letter-spacing: 0.2px;
        }

        .input-wrap { position: relative; }

        .input-wrap .ico {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #9ca3af; font-size: 0.85rem; pointer-events: none;
        }

        .input-wrap input {
            width: 100%;
            padding: 12px 42px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.9rem; color: #111827;
            background: #f9fafb;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }
        .input-wrap input:focus {
            border-color: #6366f1;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
        }
        .input-wrap .eye {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            color: #9ca3af; cursor: pointer; font-size: 0.85rem;
        }
        .input-wrap .eye:hover { color: #4b5563; }

        .btn-login {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #4338ca, #6366f1);
            color: #fff; border: none; border-radius: 10px;
            font-size: 0.95rem; font-weight: 600;
            cursor: pointer; letter-spacing: 0.3px;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: all .25s;
            margin-top: 8px;
            box-shadow: 0 4px 14px rgba(99,102,241,0.35);
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #3730a3, #4338ca);
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(99,102,241,0.4);
        }
        .btn-login:active { transform: translateY(0); }

        .divider {
            display: flex; align-items: center; gap: 12px;
            margin: 22px 0; color: #d1d5db; font-size: 0.78rem;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: #f3f4f6;
        }

        .btn-switch {
            width: 100%; padding: 12px;
            background: transparent;
            color: #2563eb;
            border: 1.5px solid #dbeafe;
            border-radius: 10px;
            font-size: 0.875rem; font-weight: 600;
            cursor: pointer; transition: all .2s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            text-decoration: none;
        }
        .btn-switch:hover {
            background: #eff6ff; border-color: #2563eb;
            color: #1d4ed8; text-decoration: none;
        }

        .alert-err {
            background: #fef2f2; border: 1px solid #fecaca;
            border-left: 4px solid #ef4444;
            border-radius: 8px; padding: 12px 14px; margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px;
            font-size: 0.85rem; color: #dc2626;
        }

        .foot { text-align: center; margin-top: 28px; font-size: 0.75rem; color: #9ca3af; }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { flex: 1; padding: 40px 28px; }
        }
    </style>
</head>
<body>

<!-- LEFT -->
<div class="left-panel">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="left-content">
        <div class="logo-ring"><i class="fas fa-heartbeat"></i></div>
        <h1>Sistem Pakar<br><span>Gizi Anak</span></h1>
        <p>Platform diagnosa gizi buruk pada anak berbasis kecerdasan buatan dengan metode Naive Bayes.</p>

        <?php
        $tot_pasien   = mysqli_num_rows(mysqli_query($con, "SELECT id_pasien FROM pasien"));
        $tot_penyakit = mysqli_num_rows(mysqli_query($con, "SELECT id_penyakit FROM penyakit"));
        $tot_diagnosa = mysqli_num_rows(mysqli_query($con, "SELECT id_hasil FROM hasil"));
        ?>
        <div class="stat-row">
            <div class="stat-box">
                <span class="num"><?= $tot_pasien ?></span>
                <span class="lbl">Pasien</span>
            </div>
            <div class="stat-box">
                <span class="num"><?= $tot_penyakit ?></span>
                <span class="lbl">Penyakit</span>
            </div>
            <div class="stat-box">
                <span class="num"><?= $tot_diagnosa ?></span>
                <span class="lbl">Diagnosa</span>
            </div>
        </div>
    </div>
</div>

<!-- RIGHT -->
<div class="right-panel">
    <div class="form-header">
        <div class="role-chip"><i class="fas fa-shield-alt"></i> Administrator</div>
        <h2>Selamat Datang</h2>
        <p>Masuk untuk mengelola sistem pakar gizi anak</p>
    </div>

    <?php if (isset($_POST['login'])):
        $user = trim(mysqli_real_escape_string($con, $_POST['username']));
        $pass = trim($_POST['password']);
        $row  = mysqli_fetch_array(mysqli_query($con, "SELECT * FROM admin WHERE username='$user'"));
        if ($row && password_verify($pass, $row['password'])):
            $_SESSION['id_admin'] = $row['id_admin'];
            $_SESSION['username'] = $user;
            echo "<script>window.location='" . base_url('Dashboard/index.php') . "';</script>";
        else: ?>
            <div class="alert-err">
                <i class="fas fa-exclamation-circle"></i>
                Username atau password salah. Silakan coba lagi.
            </div>
    <?php endif; endif; ?>

    <form method="POST" action="#" style="width:100%">
        <div class="field">
            <label>Username</label>
            <div class="input-wrap">
                <i class="fas fa-user ico"></i>
                <input type="text" name="username" placeholder="Masukkan username" required autofocus>
            </div>
        </div>
        <div class="field">
            <label>Password</label>
            <div class="input-wrap">
                <i class="fas fa-lock ico"></i>
                <input type="password" name="password" id="pw" placeholder="Masukkan password" required>
                <span class="eye" onclick="togglePw('pw','ei')"><i class="fas fa-eye" id="ei"></i></span>
            </div>
        </div>
        <button type="submit" name="login" class="btn-login">
            <i class="fas fa-sign-in-alt"></i> Masuk sebagai Admin
        </button>
    </form>

    <div class="divider">atau</div>
    <a href="loginpasien.php" class="btn-switch">
        <i class="fas fa-user-injured"></i> Login sebagai Pasien
    </a>

    <div class="foot">&copy; <?= date('Y') ?> Sistem Pakar Gizi Anak &mdash; Naive Bayes</div>
</div>

<script>
function togglePw(id, iconId) {
    const f = document.getElementById(id), e = document.getElementById(iconId);
    f.type = f.type === 'password' ? 'text' : 'password';
    e.className = f.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}
</script>
</body>
</html>
<?php } ?>
