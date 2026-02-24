<?= $this->extend('App\Views\usher\layout') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/style_dashboard.css') ?>">
<style>
    .profile-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 60px 24px;
        background: var(--surface);
        border-radius: 32px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-card);
        margin-bottom: 60px;
    }
    .form-card {
        background: var(--surface);
        padding: 40px;
        border-radius: 24px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-card);
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        background: var(--primary);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 24px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .profile-username {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 8px;
        color: var(--text-main);
        letter-spacing: -0.04em;
    }
    .profile-meta {
        color: var(--text-muted);
        font-size: 1.1rem;
    }

    @media (max-width: 768px) {
        .profile-header { padding: 40px 24px; margin-bottom: 40px; }
        .profile-avatar { width: 100px; height: 100px; font-size: 2.5rem; }
        .profile-username { font-size: 2rem; }
        .form-card { padding: 32px 24px; }
        .btn-group { flex-direction: column; }
    }
    .section-title {
        font-size: 1.75rem;
        font-weight: 800;
        margin-bottom: 32px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .section-title::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--border);
    }
    .blog-card {
        position: relative;
    }
    .btn-delete {
        position: absolute;
        top: 16px;
        right: 16px;
        width: 36px;
        height: 36px;
        background: rgba(220, 38, 38, 0.9);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.3s ease;
        z-index: 10;
        border: none;
        cursor: pointer;
        opacity: 0;
        transform: translateY(-10px);
    }
    .blog-card:hover .btn-delete {
        opacity: 1;
        transform: translateY(0);
    }
    .btn-delete:hover {
        background: #b91c1c;
        transform: scale(1.1) !important;
    }

    .btn-edit {
        position: absolute;
        top: 16px;
        right: 60px; /* Di sebelah kiri tombol delete */
        width: 36px;
        height: 36px;
        background: rgba(30, 30, 30, 0.9);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.3s ease;
        z-index: 10;
        border: none;
        cursor: pointer;
        opacity: 0;
        transform: translateY(-10px);
    }
    .blog-card:hover .btn-edit {
        opacity: 1;
        transform: translateY(0);
    }
    .btn-edit:hover {
        background: #000000;
        transform: scale(1.1) !important;
    }
    .blog-info h3 a {
        text-decoration: none;
        color: inherit;
        transition: color 0.2s;
    }
    .blog-info h3 a:hover {
        color: var(--primary);
    }
</style>

<div class="dashboard-container">
    <div class="profile-header">
        <div class="profile-avatar"><?= strtoupper(substr($member['username'], 0, 1)) ?></div>
        <h1 class="profile-username"><?= esc($member['username']) ?></h1>
        <p class="profile-meta">Member sejak <?= esc(date('d M Y', strtotime($member['created_at']))) ?></p>
    </div>

    <div class="posts-section">
        <h2 class="section-title">Semua Postingan</h2>

        <div class="blog-container">
            <?php if (!empty($posts) && is_array($posts)): ?>
                <?php foreach ($posts as $post): ?>
                    <div class="blog-card">
                        <div class="blog-thumb-container">
                            <a href="<?= base_url('posts/view/' . $post['post_id']) ?>">
                                <img src="<?= !empty($post['image_path']) ? base_url($post['image_path']) : base_url('assets/img/default-thumb.jpg') ?>" alt="Thumbnail" class="blog-thumb">
                            </a>
                            
                            <?php if (session()->get('member_id') == $member['member_id']): ?>
                                <a href="<?= base_url('posts/edit/' . $post['post_id']) ?>" class="btn-edit" title="Edit Postingan">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <button onclick="confirmDelete(event, '<?= base_url('posts/delete/' . $post['post_id']) ?>')" class="btn-delete" title="Hapus Postingan">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                        <div class="blog-info">
                            <h3><a href="<?= base_url('posts/view/' . $post['post_id']) ?>"><?= esc($post['title']) ?></a></h3>
                            <div class="blog-meta">
                                <span class="date"><?= esc(date('d M Y', strtotime($post['created_at']))) ?></span>
                            </div>
                            <a href="<?= base_url('posts/view/' . $post['post_id']) ?>" class="read-btn">Baca Selengkapnya</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 60px; background: var(--surface); border-radius: 24px; border: 1px dashed var(--border);">
                    <p style="color: var(--text-muted); font-size: 1.1rem;"><?= esc($member['username']) ?> belum memiliki postingan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function confirmDelete(event, url) {
    event.preventDefault();
    event.stopPropagation();
    
    if (confirm('Apakah Anda yakin ingin menghapus postingan ini? Tindakan ini tidak dapat dibatalkan.')) {
        window.location.href = url;
    }
}
</script>
<?= $this->endSection() ?>
