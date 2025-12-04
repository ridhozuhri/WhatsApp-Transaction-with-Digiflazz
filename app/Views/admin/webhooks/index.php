<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<section style="margin-top:1.2rem;">
    <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.6rem;">
        <div>
            <h2 style="font-size:0.86rem;text-transform:uppercase;letter-spacing:0.16em;color:#9ca3af;">Webhook endpoints</h2>
            <p style="font-size:0.75rem;color:#6b7280;margin-top:0.2rem;">Endpoint callback yang dikonfigurasi oleh API client untuk menerima event.</p>
        </div>
    </header>
    <div style="border-radius:0.9rem;border:1px solid rgba(51,65,85,0.8);overflow:hidden;background:rgba(15,23,42,0.9);">
        <table style="width:100%;border-collapse:collapse;font-size:0.75rem;">
            <thead>
            <tr style="background:rgba(15,23,42,0.95);">
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Client</th>
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Event</th>
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Target URL</th>
                <th style="text-align:left;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Status</th>
                <th style="text-align:right;padding:0.45rem 0.6rem;color:#9ca3af;font-weight:500;">Action</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($endpoints)): ?>
                <tr>
                    <td colspan="5" style="padding:0.6rem;color:#6b7280;text-align:center;">Belum ada webhook endpoint.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($endpoints as $ep): ?>
                    <?php $client = $userMap[$ep['api_user_id']] ?? null; ?>
                    <tr style="border-top:1px solid rgba(30,64,175,0.4);">
                        <td style="padding:0.42rem 0.6rem;">
                            <div style="color:#e5e7eb;"><?= esc($client['company_name'] ?? 'Unknown') ?></div>
                            <div style="color:#9ca3af;font-size:0.7rem;"><?= esc($client['user_code'] ?? '') ?></div>
                        </td>
                        <td style="padding:0.42rem 0.6rem;color:#e5e7eb;"><?= esc($ep['event']) ?></td>
                        <td style="padding:0.42rem 0.6rem;color:#9ca3af;"><?= esc($ep['target_url']) ?></td>
                        <td style="padding:0.42rem 0.6rem;">
                            <?php if ($ep['status'] === 'active'): ?>
                                <span style="padding:0.1rem 0.45rem;border-radius:999px;background:rgba(22,163,74,0.18);color:#4ade80;">active</span>
                            <?php else: ?>
                                <span style="padding:0.1rem 0.45rem;border-radius:999px;background:rgba(148,163,184,0.18);color:#e5e7eb;">inactive</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:0.42rem 0.6rem;text-align:right;">
                            <a href="<?= site_url('admin/webhooks/' . $ep['id']) ?>" style="font-size:0.72rem;color:#93c5fd;text-decoration:none;">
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

