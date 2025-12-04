<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section style="margin-top:1.2rem;">
    <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.6rem;">
        <div>
            <h2 style="font-size:0.86rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">WhatsApp channels</h2>
            <p style="font-size:0.75rem;color:#6b7280;margin-top:0.2rem;">Daftar node WhatsApp yang terhubung ke Transaction Center.</p>
        </div>
        <a href="<?= site_url('admin/whatsapp/create') ?>" style="font-size:0.78rem;padding:0.35rem 0.9rem;border-radius:999px;border:none;background:linear-gradient(90deg,#22c55e,#14b8a6);color:#020617;text-decoration:none;">
            Add channel
        </a>
    </header>
    <div style="border-radius:0.9rem;border:1px solid rgba(51,65,85,0.8);overflow:hidden;background:rgba(15,23,42,0.9);">
        <table style="width:100%;border-collapse:collapse;font-size:0.75rem;">
            <thead>
            <tr style="background:rgba(15,23,42,0.95);">
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Channel</th>
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Provider</th>
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Status</th>
                <th style="text-align:right;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Action</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($accounts)): ?>
                <tr>
                    <td colspan="4" style="padding:0.6rem;color:#6b7280;text-align:center;">Belum ada channel WhatsApp.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($accounts as $acc): ?>
                    <tr style="border-top:1px solid rgba(30,64,175,0.4);">
                        <td style="padding:0.42rem 0.6rem;">
                            <div style="color:#e5e7eb;"><?= esc($acc['label']) ?></div>
                            <div style="color:#9ca3af;font-size:0.7rem;"><?= esc($acc['phone_number']) ?></div>
                        </td>
                        <td style="padding:0.42rem 0.6rem;color:#9ca3af;"><?= esc($acc['provider']) ?></td>
                        <td style="padding:0.42rem 0.6rem;">
                            <?php
                            $status = $acc['status'];
                            $badge = [
                                'connected'    => ['bg' => 'rgba(34,197,94,0.2)', 'color' => '#4ade80'],
                                'connecting'   => ['bg' => 'rgba(59,130,246,0.18)', 'color' => '#93c5fd'],
                                'disconnected' => ['bg' => 'rgba(148,163,184,0.18)', 'color' => '#e5e7eb'],
                                'error'        => ['bg' => 'rgba(239,68,68,0.18)', 'color' => '#fb7185'],
                            ][$status] ?? ['bg' => 'rgba(148,163,184,0.18)', 'color' => '#e5e7eb'];
                            ?>
                            <span style="padding:0.1rem 0.45rem;border-radius:999px;background:<?= $badge['bg'] ?>;color:<?= $badge['color'] ?>;">
                                <?= esc($status) ?>
                            </span>
                        </td>
                        <td style="padding:0.42rem 0.6rem;text-align:right;">
                            <a href="<?= site_url('admin/whatsapp/' . $acc['id']) ?>" style="font-size:0.72rem;color:#93c5fd;text-decoration:none;">
                                Open
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

