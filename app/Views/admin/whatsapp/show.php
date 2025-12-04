<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section style="margin-top:1.1rem;display:grid;grid-template-columns:minmax(0,1.2fr)minmax(0,1.1fr);gap:1rem;align-items:flex-start;">
    <article style="background:rgba(15,23,42,0.9);border-radius:1.1rem;padding:0.9rem 1rem;border:1px solid rgba(148,163,184,0.3);">
        <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.6rem;">
            <div>
                <h2 style="font-size:0.86rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Channel detail</h2>
                <p style="font-size:0.75rem;color:#6b7280;margin-top:0.2rem;"><?= esc($account['label']) ?> · <?= esc($account['phone_number']) ?></p>
            </div>
            <div style="display:flex;gap:0.35rem;">
                <form method="post" action="<?= site_url('admin/whatsapp/' . $account['id'] . '/pair') ?>">
                    <?= csrf_field() ?>
                    <button type="submit" style="font-size:0.72rem;padding:0.3rem 0.75rem;border-radius:999px;border:1px solid rgba(34,197,94,0.8);background:transparent;color:#bbf7d0;cursor:pointer;">
                        Simulate pair
                    </button>
                </form>
                <form method="post" action="<?= site_url('admin/whatsapp/' . $account['id'] . '/disconnect') ?>">
                    <?= csrf_field() ?>
                    <button type="submit" style="font-size:0.72rem;padding:0.3rem 0.75rem;border-radius:999px;border:1px solid rgba(248,113,113,0.8);background:transparent;color:#fecaca;cursor:pointer;">
                        Disconnect
                    </button>
                </form>
            </div>
        </header>
        <dl style="display:grid;grid-template-columns:120px minmax(0,1fr);gap:0.25rem;font-size:0.75rem;">
            <dt style="color:#9ca3af;">Status</dt>
            <dd><?= esc($account['status']) ?></dd>
            <dt style="color:#9ca3af;">Provider</dt>
            <dd><?= esc($account['provider']) ?></dd>
            <dt style="color:#9ca3af;">Last connected</dt>
            <dd><?= esc($account['last_connected_at'] ?? '—') ?></dd>
        </dl>
        <div style="margin-top:0.7rem;padding:0.6rem 0.7rem;border-radius:0.8rem;border:1px dashed rgba(148,163,184,0.5);font-size:0.74rem;color:#9ca3af;">
            Mode pairing saat ini masih <strong>stub</strong>. Integrasikan endpoint gateway WhatsApp Anda (misalnya service Node/Go)
            di belakang tombol “Simulate pair” dan “Disconnect” untuk produksi.
        </div>
    </article>

    <article style="background:rgba(15,23,42,0.9);border-radius:1.1rem;padding:0.9rem 1rem;border:1px solid rgba(148,163,184,0.3);">
        <header style="margin-bottom:0.6rem;">
            <h2 style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Recent messages</h2>
            <p style="font-size:0.74rem;color:#6b7280;margin-top:0.2rem;">20 pesan terakhir yang tercatat untuk channel ini.</p>
        </header>
        <div style="border-radius:0.8rem;border:1px solid rgba(51,65,85,0.8);max-height:260px;overflow:auto;">
            <?php if (empty($messages)): ?>
                <div style="padding:0.6rem;font-size:0.74rem;color:#6b7280;">Belum ada pesan tercatat.</div>
            <?php else: ?>
                <?php foreach ($messages as $msg): ?>
                    <div style="padding:0.5rem 0.6rem;border-bottom:1px solid rgba(30,64,175,0.4);font-size:0.74rem;">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <span style="color:#e5e7eb;"><?= esc($msg['direction'] === 'out' ? '→ ' : '← ') . esc($msg['phone']) ?></span>
                            <span style="color:#9ca3af;"><?= esc($msg['status']) ?></span>
                        </div>
                        <div style="color:#9ca3af;margin-top:0.18rem;"><?= esc($msg['content'] ?? '') ?></div>
                        <div style="color:#6b7280;margin-top:0.14rem;font-size:0.68rem;"><?= esc($msg['created_at'] ?? '') ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </article>
</section>
<?= $this->endSection() ?>

