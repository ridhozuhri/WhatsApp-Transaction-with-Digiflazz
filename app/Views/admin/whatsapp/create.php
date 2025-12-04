<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section style="margin-top:1.1rem;max-width:520px;">
    <article style="background:rgba(15,23,42,0.9);border-radius:1.1rem;padding:0.9rem 1rem;border:1px solid rgba(148,163,184,0.3);">
        <header style="margin-bottom:0.6rem;">
            <h2 style="font-size:0.86rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Add WhatsApp channel</h2>
            <p style="font-size:0.75rem;color:#6b7280;margin-top:0.2rem;">Definisikan label, nomor, dan provider sebelum pairing.</p>
        </header>
        <form method="post" action="<?= site_url('admin/whatsapp/store') ?>" style="font-size:0.75rem;">
            <?= csrf_field() ?>
            <div style="margin-bottom:0.5rem;">
                <label for="label" style="display:block;color:#9ca3af;margin-bottom:0.15rem;">Label</label>
                <input id="label" name="label" required style="width:100%;background:rgba(15,23,42,0.9);border-radius:0.5rem;border:1px solid rgba(51,65,85,0.9);color:#e5e7eb;font-size:0.75rem;padding:0.25rem 0.5rem;">
            </div>
            <div style="margin-bottom:0.5rem;">
                <label for="phone_number" style="display:block;color:#9ca3af;margin-bottom:0.15rem;">Phone number (MSISDN)</label>
                <input id="phone_number" name="phone_number" placeholder="628xxxxxxxxxx" required style="width:100%;background:rgba(15,23,42,0.9);border-radius:0.5rem;border:1px solid rgba(51,65,85,0.9);color:#e5e7eb;font-size:0.75rem;padding:0.25rem 0.5rem;">
            </div>
            <div style="margin-bottom:0.6rem;">
                <label for="provider" style="display:block;color:#9ca3af;margin-bottom:0.15rem;">Provider</label>
                <select id="provider" name="provider" style="width:100%;background:rgba(15,23,42,0.9);border-radius:0.5rem;border:1px solid rgba(51,65,85,0.9);color:#e5e7eb;font-size:0.75rem;padding:0.25rem 0.5rem;">
                    <option value="stub">Stub (dev)</option>
                    <option value="baileys">Baileys / Node</option>
                    <option value="official_api">WhatsApp Cloud API</option>
                </select>
            </div>
            <div style="margin-bottom:0.6rem;">
                <label for="cloud_phone_id" style="display:block;color:#9ca3af;margin-bottom:0.15rem;">Cloud phone ID (opsional)</label>
                <input id="cloud_phone_id" name="cloud_phone_id" placeholder="phone_number_id dari Cloud API" style="width:100%;background:rgba(15,23,42,0.9);border-radius:0.5rem;border:1px solid rgba(51,65,85,0.9);color:#e5e7eb;font-size:0.75rem;padding:0.25rem 0.5rem;">
                <div style="margin-top:0.18rem;color:#6b7280;font-size:0.68rem;">
                    Jika menggunakan WhatsApp Cloud API, isi phone_number_id di sini atau di env `wa.cloud.phone_id`.
                </div>
            </div>
            <button type="submit" style="margin-top:0.3rem;font-size:0.78rem;padding:0.4rem 0.85rem;border-radius:999px;border:none;background:linear-gradient(90deg,#22c55e,#14b8a6);color:#020617;cursor:pointer;">
                Simpan channel
            </button>
        </form>
    </article>
</section>
<?= $this->endSection() ?>
