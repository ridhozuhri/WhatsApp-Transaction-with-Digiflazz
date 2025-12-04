<?php /** @var array $spec */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= esc($spec['title']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        :root {
            --bg: #020617;
            --panel: #020617;
            --accent: #22c55e;
            --accent-soft: rgba(34,197,94,0.16);
            --text: #e5e7eb;
            --muted: #9ca3af;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at top, #0f172a 0, #020617 40%, #000 100%);
            color: var(--text);
            min-height: 100vh;
        }
        .shell {
            max-width: 1040px;
            margin: 0 auto;
            padding: 1.4rem 1.2rem 2rem;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1.4rem;
            margin-bottom: 1.4rem;
        }
        h1 {
            font-size: 1.15rem;
            letter-spacing: 0.04em;
        }
        header p {
            font-size: 0.78rem;
            color: var(--muted);
            margin-top: 0.25rem;
            max-width: 420px;
        }
        .tag {
            font-size: 0.7rem;
            padding: 0.18rem 0.55rem;
            border-radius: 999px;
            border: 1px solid rgba(148,163,184,0.45);
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }
        .tag strong {
            color: var(--accent);
        }
        .grid {
            display: grid;
            grid-template-columns: minmax(0,1.6fr) minmax(0,1.05fr);
            gap: 1.1rem;
            align-items: flex-start;
        }
        .panel {
            background: linear-gradient(145deg, rgba(15,23,42,0.98), rgba(15,23,42,0.9));
            border-radius: 1rem;
            border: 1px solid rgba(148,163,184,0.3);
            padding: 0.85rem 0.9rem;
        }
        .panel h2 {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: var(--muted);
            margin-bottom: 0.6rem;
        }
        .endpoint-group {
            margin-bottom: 0.9rem;
        }
        .endpoint-group-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: var(--muted);
            margin-bottom: 0.3rem;
        }
        .endpoint {
            display: grid;
            grid-template-columns: 80px minmax(0,1.4fr) 1.1fr;
            gap: 0.4rem;
            align-items: center;
            padding: 0.35rem 0.4rem;
            border-radius: 0.6rem;
        }
        .endpoint:nth-child(odd) {
            background: rgba(15,23,42,0.85);
        }
        .endpoint:nth-child(even) {
            background: rgba(15,23,42,0.65);
        }
        .badge-method {
            font-size: 0.72rem;
            padding: 0.15rem 0.5rem;
            border-radius: 999px;
            text-align: center;
        }
        .badge-GET {
            background: rgba(56,189,248,0.14);
            color: #7dd3fc;
        }
        .badge-POST {
            background: rgba(34,197,94,0.18);
            color: #a7f3d0;
        }
        .path {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-size: 0.78rem;
        }
        .summary {
            font-size: 0.75rem;
            color: var(--muted);
        }
        .try {
            border-left: 1px dashed rgba(148,163,184,0.3);
            padding-left: 0.55rem;
        }
        .try label {
            font-size: 0.68rem;
            color: var(--muted);
            display: block;
            margin-bottom: 0.15rem;
        }
        .try input,
        .try textarea,
        .try select {
            width: 100%;
            background: rgba(15,23,42,0.9);
            border-radius: 0.45rem;
            border: 1px solid rgba(51,65,85,0.9);
            padding: 0.28rem 0.4rem;
            color: var(--text);
            font-size: 0.72rem;
            margin-bottom: 0.22rem;
        }
        .try textarea {
            resize: vertical;
            min-height: 70px;
        }
        .try button {
            font-size: 0.72rem;
            padding: 0.3rem 0.7rem;
            border-radius: 999px;
            border: none;
            background: linear-gradient(90deg,#22c55e,#14b8a6);
            color: #0b1120;
            cursor: pointer;
        }
        .try small {
            display: block;
            font-size: 0.66rem;
            color: var(--muted);
            margin-top: 0.18rem;
        }
        .console {
            background: #020617;
            border-radius: 0.8rem;
            border: 1px solid rgba(15,23,42,1);
            padding: 0.7rem 0.8rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-size: 0.74rem;
            color: #e5e7eb;
            min-height: 190px;
            max-height: 320px;
            overflow: auto;
        }
        .console-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.4rem;
        }
        .console-header span {
            font-size: 0.7rem;
            color: var(--muted);
        }
        .console pre {
            white-space: pre-wrap;
            word-break: break-word;
        }
        @media (max-width: 900px) {
            .grid { grid-template-columns: minmax(0,1fr); }
        }
    </style>
</head>
<body>
<div class="shell">
    <header>
        <div>
            <h1><?= esc($spec['title']) ?></h1>
            <p>Portal dokumentasi interaktif untuk Open API v1. Pilih endpoint di kiri, isi parameter minimal, lalu kirim request langsung ke gateway kamu.</p>
        </div>
        <div style="display:flex;flex-direction:column;align-items:flex-end;gap:0.4rem;">
            <div class="tag">
                <span>Base URL</span>
                <strong><?= esc($spec['baseUrl']) ?></strong>
            </div>
            <div class="tag">
                <span>Version</span>
                <strong><?= esc($spec['version']) ?></strong>
            </div>
        </div>
    </header>

    <section class="grid">
        <article class="panel">
            <h2>Endpoint catalog</h2>
            <?php foreach ($spec['endpoints'] as $group): ?>
                <div class="endpoint-group">
                    <div class="endpoint-group-title"><?= esc($group['group']) ?></div>
                    <?php foreach ($group['items'] as $item): ?>
                        <div class="endpoint" data-path="<?= esc($item['path']) ?>" data-method="<?= esc($item['method']) ?>">
                            <div class="badge-method badge-<?= esc($item['method']) ?>"><?= esc($item['method']) ?></div>
                            <div>
                                <div class="path"><?= esc($item['path']) ?></div>
                                <div class="summary"><?= esc($item['summary']) ?></div>
                            </div>
                            <div style="text-align:right;font-size:0.7rem;color:var(--muted);">
                                click to load
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </article>

        <article class="panel">
            <h2>Try it</h2>
            <form class="try" id="try-form">
                <label>Endpoint</label>
                <input type="text" id="try-path" readonly>
                <label>Method &amp; tokens</label>
                <div style="display:flex;gap:0.4rem;margin-bottom:0.25rem;">
                    <select id="try-method" style="max-width:90px;">
                        <option>GET</option>
                        <option>POST</option>
                    </select>
                    <input type="text" id="try-token" placeholder="Bearer access token (optional)">
                </div>
                <label>Body (JSON)</label>
                <textarea id="try-body" placeholder='{"example":"value"}'></textarea>
                <button type="submit">Send request</button>
                <small>Runtime ini hanya utility; gunakan di env development/sandbox, jangan di production publik.</small>
            </form>
            <div class="console" id="try-console">
                <div class="console-header">
                    <span>Response</span>
                    <span id="console-meta">—</span>
                </div>
                <pre id="console-body">Select endpoint di kiri, lalu klik "Send request".</pre>
            </div>
        </article>
    </section>
</div>
<script>
    const baseUrl = <?= json_encode($spec['baseUrl']) ?>;
    const endpoints = document.querySelectorAll('.endpoint');
    const pathInput = document.getElementById('try-path');
    const methodSelect = document.getElementById('try-method');
    const bodyInput = document.getElementById('try-body');
    const tokenInput = document.getElementById('try-token');
    const form = document.getElementById('try-form');
    const consoleBody = document.getElementById('console-body');
    const consoleMeta = document.getElementById('console-meta');

    endpoints.forEach(ep => {
        ep.addEventListener('click', () => {
            const path = ep.dataset.path;
            const method = ep.dataset.method || 'GET';
            pathInput.value = path;
            methodSelect.value = method;
            if (method === 'GET') {
                bodyInput.value = '';
            }
        });
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const path = pathInput.value || '/status/health';
        const method = methodSelect.value || 'GET';
        const token = tokenInput.value.trim();
        let body = bodyInput.value.trim();

        const url = baseUrl.replace(/\/$/, '') + path;

        const headers = {
            'Accept': 'application/json',
        };
        if (token) {
            headers['Authorization'] = token.startsWith('Bearer') ? token : 'Bearer ' + token;
        }
        let options = { method, headers };
        if (method !== 'GET' && body) {
            try {
                JSON.parse(body);
                options.body = body;
                headers['Content-Type'] = 'application/json';
            } catch (err) {
                alert('Body bukan JSON valid.');
                return;
            }
        }
        const started = performance.now();
        consoleMeta.textContent = 'Sending…';
        consoleBody.textContent = '';
        try {
            const res = await fetch(url, options);
            const elapsed = Math.round(performance.now() - started);
            consoleMeta.textContent = res.status + ' · ' + elapsed + ' ms';
            let text = await res.text();
            try {
                const json = JSON.parse(text);
                text = JSON.stringify(json, null, 2);
            } catch (_) {}
            consoleBody.textContent = text;
        } catch (err) {
            consoleMeta.textContent = 'network error';
            consoleBody.textContent = String(err);
        }
    });
</script>
</body>
</html>

