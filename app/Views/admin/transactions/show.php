<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section style="margin-top:1.1rem;display:grid;grid-template-columns:minmax(0,1.4fr)minmax(0,1.1fr);gap:1rem;align-items:flex-start;">
    <article style="background:rgba(15,23,42,0.9);border-radius:1.1rem;padding:0.9rem 1rem;border:1px solid rgba(148,163,184,0.3);">
        <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.6rem;">
            <div>
                <h2 style="font-size:0.86rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Transaction detail</h2>
                <p style="font-size:0.75rem;color:#6b7280;margin-top:0.2rem;"><?= esc($trx['trx_code']) ?></p>
            </div>
        </header>
        <dl style="display:grid;grid-template-columns:120px minmax(0,1fr);gap:0.25rem;font-size:0.75rem;">
            <dt style="color:#9ca3af;">Client</dt>
            <dd><?= esc($user['company_name'] ?? 'Unknown') ?></dd>
            <dt style="color:#9ca3af;">Product</dt>
            <dd><?= esc($product['name'] ?? '') ?> (<?= esc($product['sku'] ?? '') ?>)</dd>
            <dt style="color:#9ca3af;">Target</dt>
            <dd><?= esc($trx['target']) ?></dd>
            <dt style="color:#9ca3af;">Amount</dt>
            <dd>Rp <?= number_format((float)$trx['total_deducted'], 0, ',', '.') ?></dd>
            <dt style="color:#9ca3af;">Status</dt>
            <dd><?= esc($trx['status']) ?></dd>
            <dt style="color:#9ca3af;">Provider ref</dt>
            <dd><?= esc($trx['provider_ref'] ?: '—') ?> (<?= esc($trx['provider_status'] ?: '—') ?>)</dd>
        </dl>
        <div style="margin-top:0.7rem;">
            <h3 style="font-size:0.76rem;text-transform:uppercase;letter-spacing:0.14em;color:#9ca3af;margin-bottom:0.3rem;">Timeline</h3>
            <div style="border-radius:0.8rem;border:1px solid rgba(51,65,85,0.8);max-height:210px;overflow:auto;">
                <?php if (empty($timeline)): ?>
                    <div style="padding:0.6rem;font-size:0.74rem;color:#6b7280;">Belum ada log status.</div>
                <?php else: ?>
                    <?php foreach ($timeline as $log): ?>
                        <div style="padding:0.5rem 0.6rem;border-bottom:1px solid rgba(30,64,175,0.4);font-size:0.74rem;">
                            <div style="color:#e5e7eb;"><?= esc($log['status']) ?></div>
                            <div style="color:#9ca3af;margin-top:0.1rem;"><?= esc($log['description'] ?: '') ?></div>
                            <div style="color:#6b7280;margin-top:0.12rem;font-size:0.7rem;"><?= esc($log['created_at'] ?? '') ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </article>

    <article style="background:rgba(15,23,42,0.9);border-radius:1.1rem;padding:0.9rem 1rem;border:1px solid rgba(148,163,184,0.3);">
        <header style="margin-bottom:0.6rem;">
            <h2 style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Raw payload</h2>
            <p style="font-size:0.74rem;color:#6b7280;margin-top:0.2rem;">Cuplikan payload request yang diterima dari client.</p>
        </header>
        <pre style="background:#020617;border-radius:0.8rem;border:1px solid rgba(15,23,42,1);padding:0.6rem 0.7rem;font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, 'Liberation Mono', 'Courier New', monospace;font-size:0.74rem;color:#e5e7eb;max-height:240px;overflow:auto;">
<?= esc(json_encode($trx['request_payload'] ?? [], JSON_PRETTY_PRINT)) ?>
        </pre>
    </article>
</section>
<?= $this->endSection() ?>

