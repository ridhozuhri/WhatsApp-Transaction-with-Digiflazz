<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section style="margin-top:1.1rem;display:grid;grid-template-columns:minmax(0,1.3fr)minmax(0,1.1fr);gap:1rem;align-items:flex-start;">
    <article style="background:rgba(15,23,42,0.9);border-radius:1.1rem;padding:0.9rem 1rem;border:1px solid rgba(148,163,184,0.3);">
        <header style="margin-bottom:0.6rem;">
            <h2 style="font-size:0.86rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Webhook config</h2>
            <p style="font-size:0.75rem;color:#6b7280;margin-top:0.2rem;">
                <?= esc($endpoint['event']) ?> · <?= esc($endpoint['target_url']) ?>
            </p>
        </header>
        <dl style="display:grid;grid-template-columns:130px minmax(0,1fr);gap:0.25rem;font-size:0.75rem;">
            <dt style="color:#9ca3af;">Client</dt>
            <dd><?= esc($user['company_name'] ?? 'Unknown') ?></dd>
            <dt style="color:#9ca3af;">Event</dt>
            <dd><?= esc($endpoint['event']) ?></dd>
            <dt style="color:#9ca3af;">Target URL</dt>
            <dd><?= esc($endpoint['target_url']) ?></dd>
            <dt style="color:#9ca3af;">Status</dt>
            <dd><?= esc($endpoint['status']) ?></dd>
        </dl>
        <div style="margin-top:0.7rem;padding:0.55rem 0.65rem;border-radius:0.8rem;border:1px dashed rgba(148,163,184,0.5);font-size:0.74rem;color:#9ca3af;">
            Endpoint ini akan dipanggil oleh worker webhook (belum diimplementasi)
            setiap kali event <strong><?= esc($endpoint['event']) ?></strong> terjadi. Panel ini hanya monitoring dan inspeksi.
        </div>
    </article>

    <article style="background:rgba(15,23,42,0.9);border-radius:1.1rem;padding:0.9rem 1rem;border:1px solid rgba(148,163,184,0.3);">
        <header style="margin-bottom:0.6rem;">
            <h2 style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Recent deliveries</h2>
            <p style="font-size:0.74rem;color:#6b7280;margin-top:0.2rem;">20 attempt terakhir ke endpoint ini.</p>
        </header>
        <div style="border-radius:0.8rem;border:1px solid rgba(51,65,85,0.8);max-height:260px;overflow:auto;">
            <?php if (empty($logs)): ?>
                <div style="padding:0.6rem;font-size:0.74rem;color:#6b7280;">Belum ada log webhook.</div>
            <?php else: ?>
                <?php foreach ($logs as $log): ?>
                    <div style="padding:0.5rem 0.6rem;border-bottom:1px solid rgba(30,64,175,0.4);font-size:0.74rem;">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <span style="color:#e5e7eb;"><?= esc($log['event']) ?></span>
                            <span style="color:#9ca3af;"><?= esc($log['response_code'] ?? '-') ?> · <?= esc($log['status']) ?></span>
                        </div>
                        <div style="color:#6b7280;margin-top:0.14rem;font-size:0.68rem;"><?= esc($log['created_at'] ?? '') ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </article>
</section>
<?= $this->endSection() ?>

