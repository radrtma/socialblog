<?= $this->extend('App\Views\usher\layout') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/style_dashboard.css') ?>">
<style>
    .form-container {
        max-width: 800px;
        margin: 0 auto;
    }
    .form-card {
        background: var(--surface);
        padding: 40px;
        border-radius: 24px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-card);
    }
    .form-group {
        margin-bottom: 24px;
    }
    .form-group label {
        display: block;
        font-weight: 700;
        margin-bottom: 8px;
        color: var(--text-main);
    }
    .form-input {
        width: 100%;
        padding: 14px 16px;
        border-radius: 12px;
        border: 1px solid var(--border);
        background: hsla(var(--h), 20%, 10%, 0.02);
        font-family: inherit;
        font-size: 1rem;
        transition: all 0.2s;
    }
    .form-input:focus {
        outline: none;
        border-color: var(--primary);
        background: white;
        box-shadow: 0 0 0 4px var(--primary-light);
    }
    .btn-group {
        display: flex;
        gap: 16px;
        margin-top: 32px;
    }
    .btn-submit {
        flex: 2;
        background: var(--primary);
        color: white;
        border: none;
        padding: 16px;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-submit:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
    }
    .btn-cancel {
        flex: 1;
        background: var(--primary-light);
        color: var(--primary-dark);
        text-align: center;
        text-decoration: none;
        padding: 16px;
        border-radius: 12px;
        font-weight: 700;
        transition: all 0.2s;
    }
    .btn-cancel:hover {
        background: #e2e8f0;
    }

    .current-image {
        margin-top: 12px;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--border);
        max-width: 200px;
    }
    .current-image img {
        width: 100%;
        display: block;
    }

    @media (max-width: 768px) {
        .form-card { padding: 32px 24px; }
        .btn-group { flex-direction: column; }
    }
</style>

<div class="dashboard-container">
    <div class="welcome-section">
        <h1 class="welcome-title">Edit Postingan</h1>
        <p class="welcome-text">Sesuaikan konten postingan Anda di bawah ini.</p>
    </div>

    <div class="form-container">
        <div class="form-card">
            <?php if (session()->getFlashdata('errors')): ?>
                <div style="background: #fee2e2; color: #dc2626; padding: 16px; border-radius: 12px; margin-bottom: 24px;">
                    <ul>
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('posts/update/' . $post['post_id']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <div class="form-group">
                    <label for="title">Judul Postingan</label>
                    <input type="text" name="title" id="title" class="form-input" placeholder="Masukkan judul..." value="<?= old('title', $post['title']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="content">Konten / Isi</label>
                    <textarea name="content" id="content" rows="10" class="form-input" placeholder="Tuliskan isi..." required><?= old('content', $post['content']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="image">Ganti Gambar (Opsional)</label>
                    <?php if (!empty($post['image_path'])): ?>
                        <div class="current-image">
                            <img src="<?= base_url($post['image_path']) ?>" alt="Current Image">
                        </div>
                        <p style="font-size: 0.85rem; color: var(--text-muted); margin: 8px 0;">Gambar saat ini. Pilih file baru untuk mengganti.</p>
                    <?php endif; ?>
                    <input type="file" name="image" id="image" class="form-input" accept="image/*">
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: 8px;">Format: jpg, jpeg, png. Maks: 2MB.</p>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn-submit">Simpan Perubahan</button>
                    <a href="<?= base_url('members/profile/' . session()->get('member_id')) ?>" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
