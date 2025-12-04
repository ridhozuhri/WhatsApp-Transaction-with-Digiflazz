<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'WA Transaction Center') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        :root {
            --bg: #050816;
            --bg-elevated: #070b1f;
            --accent: #42e8e0;
            --accent-soft: rgba(66,232,224,0.12);
            --danger: #ff4b6a;
            --text: #f5f7ff;
            --muted: #8f9bb8;
            --grid: radial-gradient(circle at 0 0, #1b2140 0, transparent 55%);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at top, #111827 0, #020617 42%, #000 100%), var(--grid);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }
        .shell {
            display: grid;
            grid-template-columns: 260px minmax(0,1fr);
            width: 100%;
        }
        .sidebar {
            border-right: 1px solid rgba(148,163,184,0.25);
            background: linear-gradient(180deg, rgba(15,23,42,0.95), rgba(15,23,42,0.8));
            backdrop-filter: blur(16px);
            padding: 1.5rem 1.4rem;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }
        .brand-orbit {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            background:
                radial-gradient(circle at 30% 20%, #a855f7 0, transparent 55%),
                radial-gradient(circle at 80% 80%, #22d3ee 0, transparent 55%);
            box-shadow: 0 0 0 1px rgba(148,163,184,0.4);
            position: relative;
        }
        .brand-orbit::before {
            content: "";
            position: absolute;
            inset: 4px;
            border-radius: inherit;
            border: 1px solid rgba(15,23,42,0.8);
        }
        .brand-title {
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 0.04em;
        }
        .brand-sub {
            font-size: 0.7rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.18em;
        }
        .nav {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
        .nav-group-label {
            color: var(--muted);
            font-size: 0.7rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin: 0.5rem 0 0.25rem;
        }
        .nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.8rem;
            color: var(--muted);
            padding: 0.42rem 0.65rem;
            border-radius: 0.5rem;
            text-decoration: none;
            transition: background 0.15s ease, color 0.15s ease, transform 0.1s ease;
        }
        .nav-link span {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .nav-link-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: rgba(148,163,184,0.4);
        }
        .nav-link.active,
        .nav-link:hover {
            background: var(--accent-soft);
            color: var(--text);
            transform: translateX(1px);
        }
        .nav-link.active .nav-link-dot {
            background: var(--accent);
        }
        .nav-pill {
            font-size: 0.65rem;
            padding: 0.16rem 0.5rem;
            border-radius: 999px;
            border: 1px solid rgba(148,163,184,0.4);
        }
        .nav-pill.hot {
            border-color: var(--danger);
            color: var(--danger);
        }
        .sidebar-footer {
            margin-top: auto;
            font-size: 0.7rem;
            color: var(--muted);
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }
        .sidebar-footer span:nth-child(1) {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.18em;
        }
        .sidebar-footer span:nth-child(2) {
            color: #e5e7eb;
        }
        .main {
            padding: 1.2rem 1.8rem 1.6rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .main-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .main-title {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
        .main-title h1 {
            font-size: 1.05rem;
            font-weight: 600;
            letter-spacing: 0.04em;
        }
        .main-title p {
            font-size: 0.75rem;
            color: var(--muted);
        }
        .live-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.7rem;
            padding: 0.18rem 0.55rem;
            border-radius: 999px;
            border: 1px solid rgba(148,163,184,0.5);
            background: radial-gradient(circle at 0 0, rgba(34,197,94,0.25), transparent 60%);
        }
        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #22c55e;
            box-shadow: 0 0 0 5px rgba(34,197,94,0.34);
        }
        .main-toolbar {
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .toolbar-chip {
            font-size: 0.72rem;
            padding: 0.25rem 0.6rem;
            border-radius: 999px;
            border: 1px solid rgba(148,163,184,0.4);
            color: var(--muted);
        }
        .toolbar-chip strong {
            color: var(--accent);
        }
        .toolbar-btn {
            font-size: 0.72rem;
            padding: 0.32rem 0.85rem;
            border-radius: 999px;
            border: none;
            background: linear-gradient(90deg, #2563eb, #22d3ee);
            color: white;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(37,99,235,0.5);
        }
        .grid {
            display: grid;
            grid-template-columns: minmax(0,2.15fr) minmax(0,1.1fr);
            gap: 1rem;
            align-items: flex-start;
        }
        .panel {
            background: radial-gradient(circle at 0 0, rgba(56,189,248,0.12), transparent 55%), var(--bg-elevated);
            border-radius: 1.1rem;
            padding: 0.95rem 1rem;
            border: 1px solid rgba(148,163,184,0.3);
            box-shadow:
                0 22px 45px rgba(15,23,42,0.9),
                0 0 0 1px rgba(15,23,42,0.9);
        }
        .panel header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.6rem;
        }
        .panel header h2 {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: var(--muted);
        }
        .sparkline {
            display: flex;
            gap: 2px;
            align-items: flex-end;
            height: 20px;
        }
        .sparkline span {
            flex: 1;
            border-radius: 999px;
            background: linear-gradient(to top, var(--accent), transparent);
            opacity: 0.7;
        }
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0,1fr));
            gap: 0.45rem;
            margin-top: 0.6rem;
        }
        .metric {
            padding: 0.55rem 0.55rem;
            border-radius: 0.7rem;
            background: radial-gradient(circle at 0 0, rgba(56,189,248,0.12), transparent 60%);
            border: 1px solid rgba(148,163,184,0.22);
        }
        .metric-label {
            font-size: 0.68rem;
            color: var(--muted);
            margin-bottom: 0.2rem;
        }
        .metric-value {
            font-size: 0.98rem;
            font-weight: 600;
        }
        .metric-hint {
            font-size: 0.68rem;
            color: var(--muted);
            margin-top: 0.12rem;
        }
        .metric-hint strong {
            color: var(--accent);
        }
        .river {
            margin-top: 0.75rem;
            padding: 0.65rem 0.75rem;
            border-radius: 0.9rem;
            background: radial-gradient(circle at 100% 0, rgba(96,165,250,0.2), transparent 60%);
            border: 1px dashed rgba(148,163,184,0.45);
            display: grid;
            grid-template-columns: 110px minmax(0,1fr) 90px;
            gap: 0.7rem;
            align-items: center;
        }
        .river-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: var(--muted);
        }
        .river-stream {
            display: flex;
            gap: 0.18rem;
        }
        .river-pill {
            flex: 1;
            height: 12px;
            border-radius: 999px;
            background: linear-gradient(90deg, rgba(59,130,246,0.7), rgba(236,72,153,0.8));
            opacity: 0.8;
            position: relative;
            overflow: hidden;
        }
        .river-pill::after {
            content: "";
            position: absolute;
            inset-inline-start: -40%;
            inset-block: 0;
            background: linear-gradient(90deg, transparent, rgba(248,250,252,0.5), transparent);
            animation: river-sheen 3.2s linear infinite;
        }
        .river-pill:nth-child(2) { opacity: 0.5; }
        .river-pill:nth-child(3) { opacity: 0.35; }
        .river-stat {
            font-size: 0.78rem;
            text-align: right;
        }
        .river-stat span {
            display: block;
            color: var(--muted);
        }
        .river-stat strong {
            font-size: 0.9rem;
        }
        .panel-secondary {
            background: radial-gradient(circle at 100% 0, rgba(244,63,94,0.16), transparent 60%), var(--bg-elevated);
        }
        .status-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0,1fr));
            gap: 0.45rem;
            margin-top: 0.5rem;
            font-size: 0.72rem;
        }
        .status-card {
            padding: 0.55rem 0.55rem;
            border-radius: 0.7rem;
            border: 1px solid rgba(148,163,184,0.3);
        }
        .status-label {
            color: var(--muted);
            margin-bottom: 0.16rem;
        }
        .status-value {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .bar {
            width: 54%;
            height: 5px;
            border-radius: 999px;
            background: linear-gradient(90deg, #22c55e, #eab308);
        }
        @keyframes river-sheen {
            to { transform: translateX(260%); }
        }
        @media (max-width: 960px) {
            .shell { grid-template-columns: 1fr; }
            .sidebar { display: none; }
        }
        @media (max-width: 720px) {
            .main { padding: 1rem; }
            .grid { grid-template-columns: minmax(0,1fr); }
        }
    </style>
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-orbit"></div>
            <div>
                <div class="brand-title">WhatsApp Transaction Center</div>
                <div class="brand-sub">Signal Console</div>
            </div>
        </div>
        <nav class="nav">
            <div class="nav-group-label">Core</div>
            <a class="nav-link active" href="<?= site_url('admin') ?>">
                <span>
                    <span class="nav-link-dot"></span>
                    Overview Stream
                </span>
                <span class="nav-pill">live</span>
            </a>
            <a class="nav-link" href="<?= site_url('admin/transactions') ?>">
                <span>
                    <span class="nav-link-dot"></span>
                    Transactions Grid
                </span>
                <span class="nav-pill">F4</span>
            </a>
            <a class="nav-link" href="<?= site_url('admin/api-users') ?>">
                <span>
                    <span class="nav-link-dot"></span>
                    API Keys & Clients
                </span>
                <span class="nav-pill">admin</span>
            </a>
            <div class="nav-group-label">Messaging</div>
            <a class="nav-link" href="<?= site_url('admin/products') ?>">
                <span>
                    <span class="nav-link-dot"></span>
                    Product Catalog
                </span>
                <span class="nav-pill hot">multi-node</span>
            </a>
            <a class="nav-link" href="<?= site_url('admin/whatsapp') ?>">
                <span>
                    <span class="nav-link-dot"></span>
                    WhatsApp Channels
                </span>
                <span class="nav-pill">nodes</span>
            </a>
            <a class="nav-link" href="<?= site_url('admin/webhooks') ?>">
                <span>
                    <span class="nav-link-dot"></span>
                    Webhook Monitor
                </span>
                <span class="nav-pill">callbacks</span>
            </a>
        </nav>
        <div class="sidebar-footer">
            <span>cluster status</span>
            <span>Node: edge-wa-01 · Latency &lt; 40ms</span>
        </div>
    </aside>
    <main class="main">
        <header class="main-header">
            <div class="main-title">
                <h1>Control Surface</h1>
                <p>Monitor transaksi digital, sinyal WhatsApp, dan konsumsi API dalam satu kanvas.</p>
            </div>
            <div class="main-toolbar">
                <div class="live-badge">
                    <div class="pulse-dot"></div>
                    Stream: healthy
                </div>
                <div class="toolbar-chip">
                    24h throughput · <strong><?= esc($metrics['today_transactions'] ?? 0) ?></strong> trx
                </div>
                <button class="toolbar-btn" type="button">Simulate sandbox call</button>
            </div>
        </header>

        <section class="grid">
            <section class="panel">
                <header>
                    <h2>Live Transaction Field</h2>
                    <div class="sparkline" aria-hidden="true">
                        <span style="height: 12px"></span>
                        <span style="height: 18px"></span>
                        <span style="height: 9px"></span>
                        <span style="height: 16px"></span>
                        <span style="height: 7px"></span>
                        <span style="height: 14px"></span>
                    </div>
                </header>
                <div class="metrics-grid">
                    <article class="metric">
                        <div class="metric-label">Active API users</div>
                        <div class="metric-value"><?= esc($metrics['active_api_users'] ?? 0) ?></div>
                        <div class="metric-hint"><strong>Tiered</strong> access in effect</div>
                    </article>
                    <article class="metric">
                        <div class="metric-label">Trx today</div>
                        <div class="metric-value"><?= esc($metrics['today_transactions'] ?? 0) ?></div>
                        <div class="metric-hint">Realtime rate-limiter engaged</div>
                    </article>
                    <article class="metric">
                        <div class="metric-label">Pending deposits</div>
                        <div class="metric-value"><?= esc($metrics['pending_deposits'] ?? 0) ?></div>
                        <div class="metric-hint">Awaiting manual verification</div>
                    </article>
                    <article class="metric">
                        <div class="metric-label">WA out (today)</div>
                        <div class="metric-value"><?= esc($metrics['wa_outgoing_today'] ?? 0) ?></div>
                        <div class="metric-hint">Webhook callbacks queued</div>
                    </article>
                </div>
                <div class="river">
                    <div>
                        <div class="river-label">Transaction river</div>
                        <p style="font-size:0.72rem;color:var(--muted);margin-top:0.25rem;">
                            Visualisasi lintasan permintaan dari REST API → Digiflazz → WhatsApp.
                        </p>
                    </div>
                    <div class="river-stream">
                        <div class="river-pill"></div>
                        <div class="river-pill"></div>
                        <div class="river-pill"></div>
                    </div>
                    <div class="river-stat">
                        <span>Current load</span>
                        <strong>moderate · 43%</strong>
                    </div>
                </div>
            </section>

            <section class="panel panel-secondary">
                <header>
                    <h2>Signal Health</h2>
                </header>
                <div class="status-grid">
                    <article class="status-card">
                        <div class="status-label">API gateway</div>
                        <div class="status-value">
                            <span>Operational</span>
                            <div class="bar"></div>
                        </div>
                    </article>
                    <article class="status-card">
                        <div class="status-label">Digiflazz link</div>
                        <div class="status-value">
                            <span>Stubbed</span>
                            <div class="bar" style="background:linear-gradient(90deg,#eab308,#f97316)"></div>
                        </div>
                    </article>
                    <article class="status-card">
                        <div class="status-label">WhatsApp nodes</div>
                        <div class="status-value">
                            <span>Idle</span>
                            <div class="bar" style="background:linear-gradient(90deg,#22c55e,#22c55e)"></div>
                        </div>
                    </article>
                    <article class="status-card">
                        <div class="status-label">Webhook queue</div>
                        <div class="status-value">
                            <span>Draining</span>
                            <div class="bar" style="background:linear-gradient(90deg,#f97316,#ef4444)"></div>
                        </div>
                    </article>
                </div>
            </section>
        </section>

        <?= $this->renderSection('content') ?>
    </main>
</div>
<script>
    // Small UX detail: shimmer effect reset on visibility change
    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') {
            const pills = document.querySelectorAll('.river-pill::after');
            // CSS pseudo elements are not directly accessible; left intentionally decorative.
        }
    });
</script>
</body>
</html>
