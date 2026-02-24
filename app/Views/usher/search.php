<?= $this->extend('App\Views\usher\layout') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/style_dashboard.css') ?>">
<style>
    .search-meta {
        margin-top: -40px;
        margin-bottom: 60px;
        text-align: center;
        color: var(--text-muted);
        font-size: 1.1rem;
    }
    
    .member-card {
        padding: 32px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 20px;
    }
    
    .member-avatar {
        width: 80px;
        height: 80px;
        background: var(--primary-light);
        color: var(--primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 800;
        border: 2px solid var(--border);
    }
    
    .member-info h3 {
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 4px;
        color: var(--text-main);
    }
    
    .member-info p {
        color: var(--text-muted);
        font-size: 0.95rem;
    }
    
    .no-results {
        grid-column: 1 / -1;
        background: var(--surface);
        padding: 80px 40px;
        border-radius: 32px;
        border: 1px dashed var(--border);
        text-align: center;
    }
    
    .no-results i {
        font-size: 3rem;
        color: var(--text-muted);
        margin-bottom: 20px;
        opacity: 0.5;
    }
</style>

<div class="dashboard-container">
    <div class="welcome-section">
        <h1 class="welcome-title">Cari Member</h1>
    </div>
    <p class="search-meta">
        Hasil pencarian untuk: <strong>"<?= esc($keyword) ?>"</strong>
    </p>

    <div class="blog-container">
        <?php if (!empty($members) && is_array($members)): ?>
            <?php foreach ($members as $mem): ?>
                <a href="<?= base_url('members/profile/' . $mem['member_id']) ?>" class="blog-card">
                    <div class="member-card">
                        <div class="member-avatar"><?= strtoupper(substr($mem['username'], 0, 1)) ?></div>
                        <div class="member-info">
                            <h3><?= esc($mem['username']) ?></h3>
                            <p>Bergabung sejak <?= esc(date('M Y', strtotime($mem['created_at']))) ?></p>
                        </div>
                        <div class="read-btn" style="width: 100%; margin-top: 10px;">Lihat Profil</div>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-results">
                <i class="fa-solid fa-magnifying-glass"></i>
                <h3 style="color: var(--text-main); font-size: 1.5rem; font-weight: 800; margin-bottom: 8px;">Tidak Ada Hasil</h3>
                <p style="color: var(--text-muted);">Tidak ada member yang ditemukan untuk kata kunci "<?= esc($keyword) ?>".</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
