<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section style="margin-top:1.2rem;">
    <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.6rem;">
        <div>
            <h2 style="font-size:0.86rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Product catalog</h2>
            <p style="font-size:0.75rem;color:#6b7280;margin-top:0.2rem;">Katalog produk hasil sinkronisasi Digiflazz dengan pengaturan markup.</p>
        </div>
        <form method="get" action="<?= site_url('admin/products') ?>" style="display:flex;align-items:center;gap:0.4rem;font-size:0.75rem;">
            <label for="category_id" style="color:#9ca3af;">Category</label>
            <select id="category_id" name="category_id" onchange="this.form.submit()" style="background:rgba(15,23,42,0.9);border-radius:0.5rem;border:1px solid rgba(51,65,85,0.9);color:#e5e7eb;font-size:0.75rem;padding:0.25rem 0.5rem;">
                <option value="0">All</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= (int)$activeCategory === (int)$c['id'] ? 'selected' : '' ?>>
                        <?= esc($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </header>
    <div style="border-radius:0.9rem;border:1px solid rgba(51,65,85,0.8);overflow:hidden;background:rgba(15,23,42,0.9);">
        <table style="width:100%;border-collapse:collapse;font-size:0.75rem;">
            <thead>
            <tr style="background:rgba(15,23,42,0.95);">
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Product</th>
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Base / Markup</th>
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Price range</th>
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Status</th>
                <th style="text-align:right;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Action</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($products)): ?>
                <tr>
                    <td colspan="5" style="padding:0.6rem;color:#6b7280;text-align:center;">Belum ada produk tersinkron.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($products as $p): ?>
                    <tr style="border-top:1px solid rgba(30,64,175,0.4);">
                        <td style="padding:0.42rem 0.6rem;">
                            <div style="color:#e5e7eb;"><?= esc($p['name']) ?></div>
                            <div style="color:#9ca3af;font-size:0.7rem;"><?= esc($p['sku']) ?> · <?= esc($p['provider_code']) ?></div>
                        </td>
                        <td style="padding:0.42rem 0.6rem;color:#e5e7eb;">
                            Rp <?= number_format((float)$p['base_price'], 0, ',', '.') ?><br>
                            <span style="color:#9ca3af;font-size:0.7rem;">
                                Markup: <?= esc($p['markup_type']) ?> <?= (float)$p['markup_value'] ?>
                            </span>
                        </td>
                        <td style="padding:0.42rem 0.6rem;color:#e5e7eb;">
                            Rp <?= number_format((float)$p['min_price'], 0, ',', '.') ?>
                            — Rp <?= number_format((float)$p['max_price'], 0, ',', '.') ?>
                        </td>
                        <td style="padding:0.42rem 0.6rem;">
                            <?php if ($p['status'] === 'active'): ?>
                                <span style="padding:0.1rem 0.45rem;border-radius:999px;background:rgba(22,163,74,0.18);color:#4ade80;">active</span>
                            <?php else: ?>
                                <span style="padding:0.1rem 0.45rem;border-radius:999px;background:rgba(148,163,184,0.18);color:#e5e7eb;">inactive</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:0.42rem 0.6rem;text-align:right;">
                            <a href="<?= site_url('admin/products/' . $p['id'] . '/edit') ?>" style="font-size:0.72rem;color:#93c5fd;text-decoration:none;">
                                Tune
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

