<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section style="margin-top:1.2rem;">
    <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.6rem;">
        <div>
            <h2 style="font-size:0.86rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Deposit queue</h2>
            <p style="font-size:0.75rem;color:#6b7280;margin-top:0.2rem;">Verifikasi permintaan deposit dan sinkronkan ke wallet.</p>
        </div>
    </header>

    <div style="border-radius:0.9rem;border:1px solid rgba(51,65,85,0.8);overflow:hidden;background:rgba(15,23,42,0.9);">
        <table style="width:100%;border-collapse:collapse;font-size:0.75rem;">
            <thead>
            <tr style="background:rgba(15,23,42,0.95);">
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Client</th>
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Deposit</th>
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Status</th>
                <th style="text-align:right;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($items)): ?>
                <tr>
                    <td colspan="4" style="padding:0.6rem;color:#6b7280;text-align:center;">Tidak ada request deposit.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($items as $row): ?>
                    <?php $client = $userMap[$row['api_user_id']] ?? null; ?>
                    <tr style="border-top:1px solid rgba(30,64,175,0.4);">
                        <td style="padding:0.42rem 0.6rem;">
                            <div style="color:#e5e7eb;"><?= esc($client['company_name'] ?? 'Unknown') ?></div>
                            <div style="color:#9ca3af;font-size:0.7rem;"><?= esc($client['user_code'] ?? '') ?></div>
                        </td>
                        <td style="padding:0.42rem 0.6rem;">
                            <div style="color:#e5e7eb;">Rp <?= number_format((float)$row['amount'], 0, ',', '.') ?></div>
                            <div style="color:#9ca3af;font-size:0.7rem;"><?= esc($row['deposit_code']) ?> · <?= esc($row['channel']) ?></div>
                        </td>
                        <td style="padding:0.42rem 0.6rem;">
                            <?php if ($row['status'] === 'pending'): ?>
                                <span style="padding:0.1rem 0.45rem;border-radius:999px;background:rgba(234,179,8,0.16);color:#facc15;">pending</span>
                            <?php elseif ($row['status'] === 'paid'): ?>
                                <span style="padding:0.1rem 0.45rem;border-radius:999px;background:rgba(22,163,74,0.18);color:#4ade80;">paid</span>
                            <?php else: ?>
                                <span style="padding:0.1rem 0.45rem;border-radius:999px;background:rgba(239,68,68,0.18);color:#fb7185;"><?= esc($row['status']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:0.42rem 0.6rem;text-align:right;">
                            <?php if ($row['status'] === 'pending'): ?>
                                <form method="post" action="<?= site_url('admin/deposits/' . $row['id'] . '/approve') ?>" style="display:inline;">
                                    <?= csrf_field() ?>
                                    <button type="submit" style="font-size:0.72rem;padding:0.28rem 0.7rem;border-radius:999px;border:none;background:linear-gradient(90deg,#22c55e,#14b8a6);color:#020617;cursor:pointer;margin-right:0.2rem;">
                                        Approve
                                    </button>
                                </form>
                                <form method="post" action="<?= site_url('admin/deposits/' . $row['id'] . '/reject') ?>" style="display:inline;">
                                    <?= csrf_field() ?>
                                    <button type="submit" style="font-size:0.72rem;padding:0.28rem 0.7rem;border-radius:999px;border:1px solid rgba(248,113,113,0.8);background:transparent;color:#fecaca;cursor:pointer;">
                                        Reject
                                    </button>
                                </form>
                            <?php else: ?>
                                <span style="font-size:0.7rem;color:#6b7280;">No actions</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

