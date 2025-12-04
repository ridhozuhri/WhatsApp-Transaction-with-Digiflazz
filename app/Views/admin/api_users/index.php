<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section style="margin-top:1.2rem;">
    <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.6rem;">
        <div>
            <h2 style="font-size:0.86rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">API clients</h2>
            <p style="font-size:0.75rem;color:#6b7280;margin-top:0.2rem;">Daftar singkat semua API user yang terhubung ke Open API.</p>
        </div>
    </header>
    <div style="border-radius:0.9rem;border:1px solid rgba(51,65,85,0.8);overflow:hidden;background:rgba(15,23,42,0.9);">
        <table style="width:100%;border-collapse:collapse;font-size:0.75rem;">
            <thead>
            <tr style="background:rgba(15,23,42,0.95);">
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Client</th>
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Tier</th>
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Status</th>
                <th style="text-align:right;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Balance</th>
                <th style="text-align:right;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="5" style="padding:0.6rem;color:#6b7280;text-align:center;">
                        Belum ada API user terdaftar.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $user): ?>
                    <?php
                    $wallet = $walletMap[$user['id']] ?? null;
                    $balance = $wallet ? (float) $wallet['current_balance'] : 0;
                    ?>
                    <tr style="border-top:1px solid rgba(30,64,175,0.4);">
                        <td style="padding:0.4rem 0.6rem;">
                            <div style="color:#e5e7eb;"><?= esc($user['company_name']) ?></div>
                            <div style="color:#9ca3af;font-size:0.7rem;"><?= esc($user['user_code']) ?> · <?= esc($user['contact_email']) ?></div>
                        </td>
                        <td style="padding:0.4rem 0.6rem;color:#9ca3af;"><?= esc(strtoupper($user['tier'])) ?></td>
                        <td style="padding:0.4rem 0.6rem;">
                            <?php if ($user['status'] === 'active'): ?>
                                <span style="padding:0.1rem 0.5rem;border-radius:999px;background:rgba(22,163,74,0.18);color:#4ade80;">active</span>
                            <?php elseif ($user['status'] === 'pending'): ?>
                                <span style="padding:0.1rem 0.5rem;border-radius:999px;background:rgba(234,179,8,0.16);color:#facc15;">pending</span>
                            <?php else: ?>
                                <span style="padding:0.1rem 0.5rem;border-radius:999px;background:rgba(239,68,68,0.18);color:#fb7185;">suspended</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:0.4rem 0.6rem;text-align:right;color:#e5e7eb;">
                            Rp <?= number_format($balance, 0, ',', '.') ?>
                        </td>
                        <td style="padding:0.4rem 0.6rem;text-align:right;">
                            <a href="<?= site_url('admin/api-users/' . $user['id']) ?>" style="font-size:0.72rem;color:#93c5fd;text-decoration:none;">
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

