<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section style="margin-top:1.1rem;display:grid;grid-template-columns:minmax(0,1.4fr)minmax(0,1.1fr);gap:1rem;align-items:flex-start;">
    <article style="background:rgba(15,23,42,0.9);border-radius:1.1rem;padding:0.9rem 1rem;border:1px solid rgba(148,163,184,0.3);">
        <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.6rem;">
            <div>
                <h2 style="font-size:0.86rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Client profile</h2>
                <p style="font-size:0.75rem;color:#6b7280;margin-top:0.2rem;"><?= esc($user['company_name']) ?></p>
            </div>
            <form method="post" action="<?= site_url('admin/api-users/' . $user['id'] . '/toggle-status') ?>">
                <?= csrf_field() ?>
                <button type="submit" style="font-size:0.72rem;padding:0.3rem 0.8rem;border-radius:999px;border:1px solid rgba(148,163,184,0.5);background:transparent;color:#e5e7eb;cursor:pointer;">
                    <?= $user['status'] === 'active' ? 'Suspend' : 'Activate' ?>
                </button>
            </form>
        </header>
        <dl style="display:grid;grid-template-columns:110px minmax(0,1fr);gap:0.25rem;font-size:0.75rem;">
            <dt style="color:#9ca3af;">Code</dt>
            <dd><?= esc($user['user_code']) ?></dd>
            <dt style="color:#9ca3af;">Email</dt>
            <dd><?= esc($user['contact_email']) ?></dd>
            <dt style="color:#9ca3af;">Phone</dt>
            <dd><?= esc($user['contact_phone'] ?: '—') ?></dd>
            <dt style="color:#9ca3af;">Tier</dt>
            <dd><?= esc(strtoupper($user['tier'])) ?></dd>
            <dt style="color:#9ca3af;">Status</dt>
            <dd><?= esc($user['status']) ?></dd>
        </dl>
        <?php if (! empty($user['notes'])): ?>
            <div style="margin-top:0.7rem;padding:0.5rem 0.6rem;border-radius:0.8rem;border:1px dashed rgba(148,163,184,0.5);font-size:0.74rem;color:#e5e7eb;">
                <?= nl2br(esc($user['notes'])) ?>
            </div>
        <?php endif; ?>
    </article>

    <article style="background:rgba(15,23,42,0.9);border-radius:1.1rem;padding:0.9rem 1rem;border:1px solid rgba(148,163,184,0.3);">
        <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.6rem;">
            <div>
                <h2 style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Keys & balance</h2>
                <p style="font-size:0.74rem;color:#6b7280;margin-top:0.2rem;">Kelola API key dan saldo wallet untuk client ini.</p>
            </div>
            <form method="post" action="<?= site_url('admin/api-users/' . $user['id'] . '/generate-key') ?>">
                <?= csrf_field() ?>
                <button type="submit" style="font-size:0.72rem;padding:0.3rem 0.8rem;border-radius:999px;border:none;background:linear-gradient(90deg,#22c55e,#14b8a6);color:#020617;cursor:pointer;">
                    Generate key
                </button>
            </form>
        </header>
        <div style="margin-bottom:0.6rem;font-size:0.75rem;color:#9ca3af;">
            <div>Current balance: <strong style="color:#e5e7eb;">Rp <?= number_format((float)($wallet['current_balance'] ?? 0), 0, ',', '.') ?></strong></div>
        </div>
        <div style="border-radius:0.8rem;border:1px solid rgba(51,65,85,0.8);overflow:hidden;">
            <table style="width:100%;border-collapse:collapse;font-size:0.74rem;">
                <thead>
                <tr style="background:rgba(15,23,42,0.95);">
                    <th style="text-align:left;padding:0.4rem 0.55rem;color:#9ca3af;font-weight:500;">Key</th>
                    <th style="text-align:left;padding:0.4rem 0.55rem;color:#9ca3af;font-weight:500;">Type</th>
                    <th style="text-align:left;padding:0.4rem 0.55rem;color:#9ca3af;font-weight:500;">Tier</th>
                    <th style="text-align:left;padding:0.4rem 0.55rem;color:#9ca3af;font-weight:500;">Status</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($keys)): ?>
                    <tr>
                        <td colspan="4" style="padding:0.55rem;color:#6b7280;text-align:center;">Belum ada API key.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($keys as $k): ?>
                        <tr style="border-top:1px solid rgba(30,64,175,0.4);">
                            <td style="padding:0.42rem 0.55rem;">
                                <div style="color:#e5e7eb;"><?= esc(substr($k['key'], 0, 16)) ?>…</div>
                                <div style="color:#9ca3af;font-size:0.68rem;">Label: <?= esc($k['label'] ?: '—') ?></div>
                            </td>
                            <td style="padding:0.42rem 0.55rem;color:#9ca3af;"><?= esc($k['type']) ?></td>
                            <td style="padding:0.42rem 0.55rem;color:#9ca3af;"><?= esc($k['rate_limit_tier']) ?></td>
                            <td style="padding:0.42rem 0.55rem;">
                                <?php if ($k['status'] === 'active'): ?>
                                    <span style="padding:0.1rem 0.45rem;border-radius:999px;background:rgba(22,163,74,0.18);color:#4ade80;">active</span>
                                <?php elseif ($k['status'] === 'revoked'): ?>
                                    <span style="padding:0.1rem 0.45rem;border-radius:999px;background:rgba(239,68,68,0.18);color:#fb7185;">revoked</span>
                                <?php else: ?>
                                    <span style="padding:0.1rem 0.45rem;border-radius:999px;background:rgba(148,163,184,0.18);color:#e5e7eb;">expired</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (session('generated_key')): ?>
            <div style="margin-top:0.7rem;padding:0.55rem 0.65rem;border-radius:0.8rem;border:1px dashed rgba(34,197,94,0.8);font-size:0.74rem;color:#e5e7eb;">
                <div style="margin-bottom:0.2rem;color:#bbf7d0;">API key baru berhasil dibuat. Simpan credential ini dengan aman:</div>
                <div>Key: <code style="font-size:0.7rem;"><?= esc(session('generated_key')) ?></code></div>
                <div>Secret: <code style="font-size:0.7rem;"><?= esc(session('generated_secret')) ?></code></div>
            </div>
        <?php endif; ?>
    </article>
</section>
<?= $this->endSection() ?>

