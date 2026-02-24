<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Register' ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --h: 0;
            --primary: hsl(var(--h), 0%, 10%); /* Hitam Pekat */
            --primary-light: hsl(var(--h), 0%, 94%); /* Abu-abu Muda */
            --primary-dark: hsl(var(--h), 0%, 0%); /* Hitam Murni */
            --bg: hsl(var(--h), 0%, 98%); /* Background */
            --surface: #ffffff;
            --text-main: hsl(var(--h), 0%, 10%); /* Teks Utama */
            --text-muted: hsl(var(--h), 0%, 45%); /* Teks Redup */
            --border: hsla(var(--h), 0%, 0%, 0.08); /* Garis */
            --shadow: 0 20px 40px -15px hsla(var(--h), 0%, 0%, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-font-smoothing: antialiased;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, hsl(var(--h), 30%, 96%), hsl(var(--h), 30%, 99%));
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 24px;
        }

        .register-card {
            background: var(--surface);
            padding: 48px;
            border-radius: 32px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 480px;
            text-align: center;
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        .register-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
        }

        .logo {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-main);
            text-decoration: none;
            letter-spacing: -1px;
            background: linear-gradient(135deg, var(--text-main), var(--primary-dark));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 12px;
            display: inline-block;
        }

        h2 {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 32px;
            color: var(--text-main);
            letter-spacing: -0.02em;
        }

        .alert {
            padding: 16px;
            border-radius: 16px;
            margin-bottom: 24px;
            font-size: 0.95rem;
            font-weight: 600;
            text-align: left;
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .form-group {
            text-align: left;
            margin-bottom: 24px;
        }

        label {
            display: block;
            font-size: 0.9rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1.1rem;
        }

        input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            background: hsla(var(--h), 20%, 10%, 0.02);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            color: var(--text-main);
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px var(--primary-light);
        }

        button {
            width: 100%;
            padding: 16px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 8px;
            box-shadow: 0 10px 15px -3px hsla(var(--h), 0%, 0%, 0.2);
        }

        button:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 15px 20px -3px hsla(var(--h), 0%, 0%, 0.3);
        }

        .footer-text {
            margin-top: 32px;
            font-size: 0.95rem;
            color: var(--text-muted);
        }

        .footer-text a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.2s;
        }

        .footer-text a:hover {
            color: var(--primary-dark);
        }
    </style>
</head>
<body>

    <div class="register-card">
        <a href="<?= base_url('login') ?>" class="logo">SOCIAL BLOG</a>
        <h2>Daftar Akun Baru</h2>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert">
                <ul style="list-style: none;">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><i class="fa-solid fa-circle-exclamation" style="margin-right: 8px;"></i> <?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('auth/attemptRegister') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-wrapper">
                    <i class="fa-regular fa-user"></i>
                    <input type="text" name="username" id="username" placeholder="Pilih username" value="<?= old('username') ?>" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <i class="fa-regular fa-keyboard"></i>
                    <input type="password" name="password" id="password" placeholder="Minimal 8 karakter" required>
                </div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password</label>
                <div class="input-wrapper">
                    <i class="fa-regular fa-keyboard"></i>
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Ulangi password" required>
                </div>
            </div>

            <button type="submit">Daftar Sekarang</button>
        </form>

        <p class="footer-text">Sudah punya akun? <a href="<?= base_url('login') ?>">Masuk di sini</a></p>
    </div>

</body>
</html>
