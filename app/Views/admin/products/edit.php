<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section style="margin-top:1.1rem;display:grid;grid-template-columns:minmax(0,1.4fr)minmax(0,1.1fr);gap:1rem;align-items:flex-start;">
    <article style="background:rgba(15,23,42,0.9);border-radius:1.1rem;padding:0.9rem 1rem;border:1px solid rgba(148,163,184,0.3);">
        <header style="margin-bottom:0.6rem;">
            <h2 style="font-size:0.86rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Tune product</h2>
            <p style="font-size:0.75rem;color:#6b7280;margin-top:0.2rem;"><?= esc($product['name']) ?> (<?= esc($product['sku']) ?>)</p>
        </header>
        <form method="post" action="<?= site_url('admin/products/' . $product['id'] . '/update') ?>" style="font-size:0.75rem;">
            <?= csrf_field() ?>
            <div style="margin-bottom:0.5rem;">
                <label for="category_id" style="display:block;color:#9ca3af;margin-bottom:0.15rem;">Category</label>
                <select id="category_id" name="category_id" style="width:100%;background:rgba(15,23,42,0.9);border-radius:0.5rem;border:1px solid rgba(51,65,85,0.9);color:#e5e7eb;font-size:0.75rem;padding:0.25rem 0.5rem;">
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= (int)$product['category_id'] === (int)$c['id'] ? 'selected' : '' ?>>
                            <?= esc($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="margin-bottom:0.5rem;display:grid;grid-template-columns:0.8fr 1.2fr;gap:0.4rem;">
                <div>
                    <label for="markup_type" style="display:block;color:#9ca3af;margin-bottom:0.15rem;">Markup type</label>
                    <select id="markup_type" name="markup_type" style="width:100%;background:rgba(15,23,42,0.9);border-radius:0.5rem;border:1px solid rgba(51,65,85,0.9);color:#e5e7eb;font-size:0.75rem;padding:0.25rem 0.5rem;">
                        <option value="flat" <?= $product['markup_type'] === 'flat' ? 'selected' : '' ?>>flat (Rp)</option>
                        <option value="percent" <?= $product['markup_type'] === 'percent' ? 'selected' : '' ?>>percent (%)</option>
                    </select>
                </div>
                <div>
                    <label for="markup_value" style="display:block;color:#9ca3af;margin-bottom:0.15rem;">Markup value</label>
                    <input type="number" step="0.01" id="markup_value" name="markup_value" value="<?= esc($product['markup_value']) ?>" style="width:100%;background:rgba(15,23,42,0.9);border-radius:0.5rem;border:1px solid rgba(51,65,85,0.9);color:#e5e7eb;font-size:0.75rem;padding:0.25rem 0.5rem;">
                </div>
            </div>
            <div style="margin-bottom:0.5rem;display:grid;grid-template-columns:1fr 1fr;gap:0.4rem;">
                <div>
                    <label for="min_price" style="display:block;color:#9ca3af;margin-bottom:0.15rem;">Min price</label>
                    <input type="number" step="1" id="min_price" name="min_price" value="<?= esc($product['min_price']) ?>" style="width:100%;background:rgba(15,23,42,0.9);border-radius:0.5rem;border:1px solid rgba(51,65,85,0.9);color:#e5e7eb;font-size:0.75rem;padding:0.25rem 0.5rem;">
                </div>
                <div>
                    <label for="max_price" style="display:block;color:#9ca3af;margin-bottom:0.15rem;">Max price</label>
                    <input type="number" step="1" id="max_price" name="max_price" value="<?= esc($product['max_price']) ?>" style="width:100%;background:rgba(15,23,42,0.9);border-radius:0.5rem;border:1px solid rgba(51,65,85,0.9);color:#e5e7eb;font-size:0.75rem;padding:0.25rem 0.5rem;">
                </div>
            </div>
            <div style="margin-bottom:0.5rem;">
                <label for="status" style="display:block;color:#9ca3af;margin-bottom:0.15rem;">Status</label>
                <select id="status" name="status" style="width:100%;background:rgba(15,23,42,0.9);border-radius:0.5rem;border:1px solid rgba(51,65,85,0.9);color:#e5e7eb;font-size:0.75rem;padding:0.25rem 0.5rem;">
                    <option value="active" <?= $product['status'] === 'active' ? 'selected' : '' ?>>active</option>
                    <option value="inactive" <?= $product['status'] === 'inactive' ? 'selected' : '' ?>>inactive</option>
                </select>
            </div>
            <button type="submit" style="margin-top:0.3rem;font-size:0.78rem;padding:0.4rem 0.85rem;border-radius:999px;border:none;background:linear-gradient(90deg,#22c55e,#14b8a6);color:#020617;cursor:pointer;">
                Simpan pengaturan
            </button>
        </form>
    </article>

    <article style="background:rgba(15,23,42,0.9);border-radius:1.1rem;padding:0.9rem 1rem;border:1px solid rgba(148,163,184,0.3);">
        <header style="margin-bottom:0.6rem;">
            <h2 style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Provider data</h2>
            <p style="font-size:0.74rem;color:#6b7280;margin-top:0.2rem;">Cuplikan data mentah dari Digiflazz (read-only).</p>
        </header>
        <pre style="background:#020617;border-radius:0.8rem;border:1px solid rgba(15,23,42,1);padding:0.6rem 0.7rem;font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, 'Liberation Mono', 'Courier New', monospace;font-size:0.74rem;color:#e5e7eb;max-height:260px;overflow:auto;">
<?= esc(json_encode($product['raw_payload'] ?? [], JSON_PRETTY_PRINT)) ?>
        </pre>
    </article>
</section>
<?= $this->endSection() ?>

