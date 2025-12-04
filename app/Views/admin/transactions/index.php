<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section style="margin-top:1.2rem;">
    <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.6rem;">
        <div>
            <h2 style="font-size:0.86rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Transaction grid</h2>
            <p style="font-size:0.75rem;color:#6b7280;margin-top:0.2rem;">Oversight semua transaksi terbaru yang mengalir melalui gateway.</p>
        </div>
    </header>
    <div style="border-radius:0.9rem;border:1px solid rgba(51,65,85,0.8);overflow:hidden;background:rgba(15,23,42,0.9);">
        <table style="width:100%;border-collapse:collapse;font-size:0.75rem;">
            <thead>
            <tr style="background:rgba(15,23,42,0.95);">
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Ref</th>
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Client / Product</th>
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Target</th>
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Status</th>
                <th style="text-align:right;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Amount</th>
                <th style="text-align:right;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Action</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($items)): ?>
                <tr>
                    <td colspan="6" style="padding:0.6rem;color:#6b7280;text-align:center;">Belum ada transaksi.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($items as $trx): ?>
                    <?php
                    $client  = $userMap[$trx['api_user_id']] ?? null;
                    $product = $productMap[$trx['product_id']] ?? null;
                    ?>
                    <tr style="border-top:1px solid rgba(30,64,175,0.4);">
                        <td style="padding:0.42rem 0.6rem;">
                            <div style="color:#e5e7eb;"><?= esc($trx['trx_code']) ?></div>
                            <div style="color:#9ca3af;font-size:0.7rem;">Ext: <?= esc($trx['external_ref'] ?: '—') ?></div>
                        </td>
                        <td style="padding:0.42rem 0.6rem;">
                            <div style="color:#e5e7eb;"><?= esc($client['company_name'] ?? 'Unknown') ?></div>
                            <div style="color:#9ca3af;font-size:0.7rem;"><?= esc($product['name'] ?? '') ?></div>
                        </td>
                        <td style="padding:0.42rem 0.6rem;color:#9ca3af;"><?= esc($trx['target']) ?></td>
                        <td style="padding:0.42rem 0.6rem;">
                            <?php
                            $status = $trx['status'];
                            $badge = [
                                'pending'   => ['bg' => 'rgba(234,179,8,0.16)', 'color' => '#facc15'],
                                'processing'=> ['bg' => 'rgba(59,130,246,0.18)', 'color' => '#93c5fd'],
                                'success'   => ['bg' => 'rgba(22,163,74,0.18)', 'color' => '#4ade80'],
                                'failed'    => ['bg' => 'rgba(239,68,68,0.18)', 'color' => '#fb7185'],
                                'cancelled' => ['bg' => 'rgba(148,163,184,0.18)', 'color' => '#e5e7eb'],
                                'refunded'  => ['bg' => 'rgba(56,189,248,0.18)', 'color' => '#7dd3fc'],
                            ][$status] ?? ['bg' => 'rgba(148,163,184,0.18)', 'color' => '#e5e7eb'];
                            ?>
                            <span style="padding:0.1rem 0.45rem;border-radius:999px;background:<?= $badge['bg'] ?>;color:<?= $badge['color'] ?>;">
                                <?= esc($status) ?>
                            </span>
                        </td>
                        <td style="padding:0.42rem 0.6rem;text-align:right;color:#e5e7eb;">
                            Rp <?= number_format((float)$trx['total_deducted'], 0, ',', '.') ?>
                        </td>
                        <td style="padding:0.42rem 0.6rem;text-align:right;">
                            <a href="<?= site_url('admin/transactions/' . $trx['id']) ?>" style="font-size:0.72rem;color:#93c5fd;text-decoration:none;">
                                Inspect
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

