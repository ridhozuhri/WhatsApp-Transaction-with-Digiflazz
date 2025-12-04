<?php /** @var array $metrics */ ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section style="margin-top:1.1rem;display:grid;grid-template-columns:minmax(0,1.8fr)minmax(0,1.1fr);gap:1rem;align-items:flex-start;">
    <article style="background:rgba(15,23,42,0.9);border-radius:1.1rem;padding:0.9rem 1rem;border:1px solid rgba(148,163,184,0.3);">
        <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.6rem;">
            <div>
                <h2 style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Recent API usage</h2>
                <p style="font-size:0.74rem;color:#6b7280;margin-top:0.2rem;">Snapshot aktivitas dari client terakhir yang memanggil Open API.</p>
            </div>
            <button type="button" style="font-size:0.72rem;padding:0.3rem 0.8rem;border-radius:999px;border:1px solid rgba(148,163,184,0.5);background:transparent;color:#e5e7eb;cursor:pointer;">
                Export log (JSON)
            </button>
        </header>
        <div style="border-radius:0.8rem;border:1px solid rgba(51,65,85,0.8);overflow:hidden;">
            <table style="width:100%;border-collapse:collapse;font-size:0.75rem;">
                <thead style="background:rgba(15,23,42,0.9);">
                <tr>
                    <th style="text-align:left;padding:0.45rem 0.65rem;color:#9ca3af;font-weight:500;">Client</th>
                    <th style="text-align:left;padding:0.45rem 0.65rem;color:#9ca3af;font-weight:500;">Endpoint</th>
                    <th style="text-align:left;padding:0.45rem 0.65rem;color:#9ca3af;font-weight:500;">Status</th>
                    <th style="text-align:right;padding:0.45rem 0.65rem;color:#9ca3af;font-weight:500;">Latency</th>
                </tr>
                </thead>
                <tbody>
                <tr style="background:rgba(15,23,42,0.8);">
                    <td style="padding:0.4rem 0.65rem;color:#e5e7eb;">sandbox-client</td>
                    <td style="padding:0.4rem 0.65rem;color:#9ca3af;">POST /api/v1/transactions/purchase</td>
                    <td style="padding:0.4rem 0.65rem;"><span style="padding:0.1rem 0.5rem;border-radius:999px;background:rgba(22,163,74,0.12);color:#4ade80;">201</span></td>
                    <td style="padding:0.4rem 0.65rem;text-align:right;color:#9ca3af;">42 ms</td>
                </tr>
                <tr style="background:rgba(15,23,42,0.7);">
                    <td style="padding:0.4rem 0.65rem;color:#e5e7eb;">internal-monitor</td>
                    <td style="padding:0.4rem 0.65rem;color:#9ca3af;">GET /api/v1/balance</td>
                    <td style="padding:0.4rem 0.65rem;"><span style="padding:0.1rem 0.5rem;border-radius:999px;background:rgba(37,99,235,0.1);color:#60a5fa;">200</span></td>
                    <td style="padding:0.4rem 0.65rem;text-align:right;color:#9ca3af;">18 ms</td>
                </tr>
                <tr style="background:rgba(15,23,42,0.6);">
                    <td style="padding:0.4rem 0.65rem;color:#e5e7eb;">partner-x</td>
                    <td style="padding:0.4rem 0.65rem;color:#9ca3af;">GET /api/v1/products/prices</td>
                    <td style="padding:0.4rem 0.65rem;"><span style="padding:0.1rem 0.5rem;border-radius:999px;background:rgba(248,250,252,0.06);color:#e5e7eb;">stub</span></td>
                    <td style="padding:0.4rem 0.65rem;text-align:right;color:#9ca3af;">—</td>
                </tr>
                </tbody>
            </table>
        </div>
    </article>

    <article style="background:rgba(15,23,42,0.9);border-radius:1.1rem;padding:0.9rem 1rem;border:1px solid rgba(148,163,184,0.3);">
        <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.6rem;">
            <div>
                <h2 style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Admin quick palette</h2>
                <p style="font-size:0.74rem;color:#6b7280;margin-top:0.2rem;">Shortcut tindakan yang paling sering dipakai saat operasi.</p>
            </div>
        </header>
        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0.5rem;font-size:0.74rem;">
            <button type="button" style="padding:0.5rem 0.7rem;border-radius:0.8rem;border:1px dashed rgba(96,165,250,0.8);background:rgba(15,23,42,0.9);color:#e5e7eb;text-align:left;cursor:pointer;">
                Approve pending deposits
                <div style="color:#9ca3af;margin-top:0.18rem;font-size:0.7rem;">Buka daftar deposit dengan status pending dan lakukan verifikasi manual.</div>
            </button>
            <button type="button" style="padding:0.5rem 0.7rem;border-radius:0.8rem;border:1px dashed rgba(52,211,153,0.8);background:rgba(15,23,42,0.9);color:#e5e7eb;text-align:left;cursor:pointer;">
                Pair new WhatsApp node
                <div style="color:#9ca3af;margin-top:0.18rem;font-size:0.7rem;">Generate QR untuk node baru dan monitor status koneksinya.</div>
            </button>
            <button type="button" style="padding:0.5rem 0.7rem;border-radius:0.8rem;border:1px dashed rgba(251,191,36,0.8);background:rgba(15,23,42,0.9);color:#e5e7eb;text-align:left;cursor:pointer;">
                Generate API key for client
                <div style="color:#9ca3af;margin-top:0.18rem;font-size:0.7rem;">Buat atau rotasi API key dengan tier dan IP whitelist tertentu.</div>
            </button>
            <button type="button" style="padding:0.5rem 0.7rem;border-radius:0.8rem;border:1px dashed rgba(248,113,113,0.8);background:rgba(15,23,42,0.9);color:#e5e7eb;text-align:left;cursor:pointer;">
                Inspect failed webhooks
                <div style="color:#9ca3af;margin-top:0.18rem;font-size:0.7rem;">Lihat event yang gagal deliver dan jadwalkan retry.</div>
            </button>
        </div>
    </article>
</section>
<?= $this->endSection() ?>

