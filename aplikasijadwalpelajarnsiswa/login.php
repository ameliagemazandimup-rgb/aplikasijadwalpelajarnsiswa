<?php
session_start();
require_once 'Auth.php';

$auth = new Auth();

if (isset($_POST['login'])) {
    if ($auth->login($_POST['username'], $_POST['password'])) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah! Gunakan admin / 123";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login — EduSchedule OOP</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body {
            margin: 0; height: 100vh; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #1e293b 0%, #3b82f6 100%);
        }
        .login-box {
            background: #ffffff; padding: 35px; border-radius: 16px; width: 100%; max-width: 380px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        h2 { margin: 0 0 5px 0; text-align: center; color: #2563eb; }
        p.sub { margin: 0 0 25px 0; text-align: center; color: #64748b; font-size: 13px; }
        .alert { background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 8px; font-size: 13px; text-align: center; margin-bottom: 15px; }
        label { display: block; font-size: 13px; font-weight: bold; color: #334155; margin-bottom: 5px; }
        input {
            width: 100%; padding: 10px 12px; margin-bottom: 15px; border: 1px solid #cbd5e1;
            border-radius: 8px; font-size: 14px; outline: none;
        }
        input:focus { border-color: #2563eb; }
        button {
            width: 100%; padding: 12px; background: #2563eb; color: white; border: none;
            border-radius: 8px; font-size: 15px; font-weight: bold; cursor: pointer;
        }
        button:hover { background: #1d4ed8; }
        .demo { margin-top: 20px; text-align: center; font-size: 12px; color: #64748b; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>🎓 EduSchedule</h2>
        <p class="sub">Sistem Informasi Jadwal & Tugas Kelas</p>
        
        <?php if(isset($error)): ?>
            <div class="alert"><?= $error; ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <label>Username</label>
            <input type="text" name="username" placeholder="Ketik: admin atau budi" required>
            
            <label>Password</label>
            <input type="password" name="password" placeholder="Ketik: 123" required>
            
            <button type="submit" name="login">Masuk ke Dashboard</button>
        </form>
        <div class="demo">
            Demo Akun:<br><b>admin</b> (pass: 123) | <b>budi</b> (pass: 123)
        </div>
    </div>
</body>
</html>
