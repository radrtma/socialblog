<?= $this->extend('App\Views\usher\layout') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/style_dashboard.css') ?>">
<div class="dashboard-container">
    <div class="welcome-section">
        <h1 class="welcome-title">Halo, <?= session()->get('username') ?> 👋</h1>
        <p class="welcome-text">Inilah hal-hal seru yang sedang dibicarakan hari ini.</p>
    </div>

    <div class="blog-container">
        <?php if (!empty($posts) && is_array($posts)): ?>
            <?php foreach ($posts as $post): ?>
                <a href="<?= base_url('posts/view/' . $post['post_id']) ?>" class="blog-card">
                    <div class="blog-thumb-container">
                        <img src="<?= !empty($post['image_path']) ? base_url($post['image_path']) : base_url('assets/img/default-thumb.jpg') ?>" alt="Thumbnail" class="blog-thumb">
                    </div>
                    <div class="blog-info">
                        <h3><?= esc($post['title']) ?></h3>
                        <div class="blog-meta">
                            <div class="creator-avatar"><?= strtoupper(substr($post['username'] ?? 'U', 0, 1)) ?></div>
                            <span class="creator"><?= esc($post['username'] ?? 'Unknown') ?></span>
                            <span class="date"><?= esc(date('d M', strtotime($post['created_at']))) ?></span>
                        </div>
                        <div class="read-btn">Baca Selengkapnya</div>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Tidak ada postingan untuk ditampilkan.</p>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
