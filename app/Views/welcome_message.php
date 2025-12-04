<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WhatsApp Digital Transaction Center</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        :root {
            --bg: #020617;
            --accent: #22c55e;
            --accent-soft: rgba(34,197,94,0.15);
            --text: #e5e7eb;
            --muted: #9ca3af;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at top, #0f172a 0, #020617 45%, #000 100%),
                radial-gradient(circle at 0 0, rgba(30,64,175,0.4) 0, transparent 55%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }
        .shell {
            max-width: 1120px;
            margin: auto;
            padding: 1.8rem 1.4rem 2rem;
            width: 100%;
        }
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.4rem;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }
        .brand-orbit {
            width: 40px;
            height: 40px;
            border-radius: 999px;
            background:
                radial-gradient(circle at 30% 20%, #22c55e 0, transparent 55%),
                radial-gradient(circle at 80% 80%, #0ea5e9 0, transparent 55%);
            box-shadow: 0 0 0 1px rgba(148,163,184,0.5);
            position: relative;
        }
        .brand-orbit::before {
            content: "";
            position: absolute;
            inset: 5px;
            border-radius: inherit;
            border: 1px solid rgba(15,23,42,0.8);
        }
        .brand-title {
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 0.05em;
        }
        .brand-sub {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: var(--muted);
        }
        nav {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
        }
        nav a {
            text-decoration: none;
            color: var(--muted);
            padding: 0.3rem 0.7rem;
            border-radius: 999px;
            border: 1px solid rgba(148,163,184,0.4);
        }
        nav a.cta {
            border-color: transparent;
            background: linear-gradient(90deg,#22c55e,#14b8a6);
            color: #020617;
        }
        main {
            display: grid;
            grid-template-columns: minmax(0,1.25fr) minmax(0,1fr);
            gap: 1.6rem;
            align-items: center;
        }
        h1 {
            font-size: 1.7rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 0.6rem;
        }
        h1 span {
            color: var(--accent);
        }
        p.lead {
            font-size: 0.9rem;
            color: var(--muted);
            max-width: 460px;
            line-height: 1.5;
        }
        .pills {
            margin-top: 0.9rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            font-size: 0.72rem;
        }
        .pill {
            border-radius: 999px;
            padding: 0.25rem 0.6rem;
            border: 1px solid rgba(148,163,184,0.5);
            color: var(--muted);
        }
        .pill strong {
            color: var(--accent);
        }
        .cta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 1.1rem;
            font-size: 0.8rem;
        }
        .cta-row a {
            text-decoration: none;
            border-radius: 999px;
            padding: 0.4rem 0.9rem;
        }
        .cta-primary {
            background: linear-gradient(90deg,#22c55e,#14b8a6);
            color: #020617;
        }
        .cta-secondary {
            border: 1px solid rgba(148,163,184,0.5);
            color: var(--text);
        }
        .panel {
            border-radius: 1rem;
            border: 1px solid rgba(148,163,184,0.4);
            background: radial-gradient(circle at 0 0, rgba(34,197,94,0.22), transparent 60%), rgba(15,23,42,0.95);
            padding: 0.9rem 1rem;
            font-size: 0.75rem;
        }
        .panel header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        .panel header h2 {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: var(--muted);
        }
        .tag {
            padding: 0.15rem 0.55rem;
            border-radius: 999px;
            border: 1px solid rgba(148,163,184,0.5);
            font-size: 0.68rem;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0,1fr));
            gap: 0.45rem;
        }
        .metric {
            padding: 0.45rem 0.5rem;
            border-radius: 0.7rem;
            background: rgba(15,23,42,0.9);
            border: 1px solid rgba(31,41,55,0.9);
        }
        .metric-label {
            font-size: 0.68rem;
            color: var(--muted);
        }
        .metric-value {
            font-size: 0.95rem;
            margin-top: 0.15rem;
        }
        .metric-hint {
            font-size: 0.68rem;
            color: var(--muted);
            margin-top: 0.12rem;
        }
        @media (max-width: 900px) {
            main { grid-template-columns: minmax(0,1fr); }
        }
        @media (max-width: 640px) {
            header { flex-direction: column; align-items: flex-start; }
            nav { align-self: stretch; justify-content: flex-start; flex-wrap: wrap; }
        }
    </style>
</head>
<body>
<div class="shell">
    <header>
        <div class="brand">
            <div class="brand-orbit"></div>
            <div>
                <div class="brand-title">WhatsApp Digital Transaction Center</div>
                <div class="brand-sub">Admin Console · Open API</div>
            </div>
        </div>
        <nav>
            <a href="<?= site_url('admin/login') ?>">Admin Console</a>
            <a href="<?= site_url('api/docs') ?>">API Docs</a>
        </nav>
    </header>

    <main>
        <section>
            <h1>
                Orkestrasi transaksi digital
                <br>
                lewat <span>WhatsApp + Open API</span>
            </h1>
            <p class="lead">
                Satu pusat kendali untuk memantau saldo, transaksi Digiflazz,
                trafik WhatsApp, dan konsumsi API eksternal – dirancang khusus sebagai
                Transaction Center yang bisa diakses admin maupun developer.
            </p>
            <div class="pills">
                <div class="pill"><strong>Admin dashboard</strong> real‑time</div>
                <div class="pill">Open API v1 dengan JWT</div>
                <div class="pill">Digiflazz product sync &amp; pricing</div>
                <div class="pill">WhatsApp messaging layer (stub‑ready)</div>
            </div>
            <div class="cta-row">
                <a href="<?= site_url('admin/login') ?>" class="cta-primary">Masuk ke Admin Console</a>
                <a href="<?= site_url('api/docs') ?>" class="cta-secondary">Lihat dokumentasi API</a>
            </div>
        </section>
        <aside class="panel">
            <header>
                <h2>Snapshot cluster</h2>
                <div class="tag">development environment</div>
            </header>
            <div class="grid">
                <div class="metric">
                    <div class="metric-label">API endpoints</div>
                    <div class="metric-value">v1 · Auth · Product · Trx</div>
                    <div class="metric-hint">Siap diintegrasikan via REST</div>
                </div>
                <div class="metric">
                    <div class="metric-label">Admin modules</div>
                    <div class="metric-value">Users · Deposits · Trx · Catalog</div>
                    <div class="metric-hint">UI custom tanpa framework</div>
                </div>
                <div class="metric">
                    <div class="metric-label">Observability</div>
                    <div class="metric-value">Request log &amp; rate limit</div>
                    <div class="metric-hint">Setiap panggilan API tercatat</div>
                </div>
                <div class="metric">
                    <div class="metric-label">Extensibility</div>
                    <div class="metric-value">Digiflazz &amp; WhatsApp layer</div>
                    <div class="metric-hint">Bisa disambung ke stack Anda</div>
                </div>
            </div>
        </aside>
    </main>
</div>
</body>
</html>
