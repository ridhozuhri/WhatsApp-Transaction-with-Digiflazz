<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login · WA Transaction Center</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        :root {
            --bg: #020617;
            --panel: #020617;
            --accent: #22c55e;
            --text: #e5e7eb;
            --muted: #9ca3af;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at top, #0f172a 0, #020617 40%, #000 100%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            width: 100%;
            max-width: 360px;
            background: linear-gradient(145deg, rgba(15,23,42,0.98), rgba(15,23,42,0.9));
            border-radius: 1rem;
            padding: 1.2rem 1.3rem;
            border: 1px solid rgba(148,163,184,0.35);
            box-shadow: 0 24px 50px rgba(15,23,42,0.9);
        }
        h1 {
            font-size: 1rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        p {
            font-size: 0.78rem;
            color: var(--muted);
            margin-top: 0.2rem;
        }
        label {
            font-size: 0.74rem;
            color: var(--muted);
            display: block;
            margin-bottom: 0.16rem;
        }
        input {
            width: 100%;
            background: rgba(15,23,42,0.9);
            border-radius: 0.5rem;
            border: 1px solid rgba(51,65,85,0.9);
            padding: 0.35rem 0.55rem;
            color: var(--text);
            font-size: 0.8rem;
            margin-bottom: 0.55rem;
        }
        button {
            width: 100%;
            font-size: 0.8rem;
            padding: 0.4rem 0.8rem;
            border-radius: 999px;
            border: none;
            background: linear-gradient(90deg,#22c55e,#14b8a6);
            color: #020617;
            cursor: pointer;
            margin-top: 0.15rem;
        }
        .error {
            font-size: 0.72rem;
            color: #fecaca;
            background: rgba(248,113,113,0.15);
            border-radius: 0.5rem;
            padding: 0.4rem 0.5rem;
            margin-bottom: 0.6rem;
            border: 1px solid rgba(248,113,113,0.6);
        }
    </style>
</head>
<body>
<main class="card">
    <header>
        <h1>Admin console</h1>
        <p>Masuk untuk mengelola transaksi, API client, dan node WhatsApp.</p>
    </header>
    <?php if (session('error')): ?>
        <div class="error"><?= esc(session('error')) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= site_url('admin/login') ?>" autocomplete="off">
        <?= csrf_field() ?>
        <div style="margin-top:0.7rem;">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>" required>
        </div>
        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Masuk ke dashboard</button>
    </form>
</main>
</body>
</html>

