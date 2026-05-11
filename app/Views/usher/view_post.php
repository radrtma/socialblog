<?= $this->extend('App\Views\usher\layout') ?>

<?= $this->section('content') ?>
<?php
/**
 * @var array $post
 * @var array $comments
 * @var int $likeCount
 * @var int $commentCount
 * @var bool $isLiked
 */
?>

<link rel="stylesheet" href="<?= base_url('assets/css/style_dashboard.css') ?>">
<style>
    .dashboard-container {
        margin-top: 0;
    }

    .post-hero {
        padding: 40px 0;
        text-align: center;
        max-width: 900px;
        margin: 0 auto;
    }
    
    .post-tag {
        display: inline-block;
        background: var(--primary-light);
        color: var(--primary);
        padding: 6px 16px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 0.8rem;
        text-transform: uppercase;
        margin-bottom: 24px;
        letter-spacing: 1px;
    }
    
    .post-hero h1 {
        font-size: 3.5rem;
        line-height: 1.1;
        margin-bottom: 32px;
        color: var(--text-main);
        letter-spacing: -0.05em;
    }
    
    .post-author-box {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 16px;
    }
    
    .author-avatar {
        width: 48px;
        height: 48px;
        background: var(--primary);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        font-weight: 800;
    }
    
    .author-meta {
        text-align: left;
    }
    
    .author-name {
        display: block;
        font-weight: 800;
        font-size: 1.1rem;
        color: var(--text-main);
        text-decoration: none;
    }
    
    .post-date {
        color: var(--text-muted);
        font-size: 0.9rem;
    }
    
    .post-main-img {
        width: 100%;
        max-width: 800px; /* Reduced from 900px */
        margin: 0 auto 60px;
        border-radius: 24px;
        overflow: hidden;
        display: flex;
        justify-content: center;
    }
    
    .post-main-img img {
        max-width: 100%;
        max-height: 450px; /* Consistently reduced height */
        width: auto;
        height: auto;
        border-radius: 24px;
        box-shadow: var(--shadow-strong);
    }
    
    .post-body {
        max-width: 740px;
        margin: 0 auto;
        font-size: 1.15rem; /* Slightly smaller for better readability */
        line-height: 1.8;
        color: var(--text-main);
    }
    
    .post-body p {
        margin-bottom: 24px;
    }
    
    .interaction-bar {
        border-top: 1px solid var(--border);
        margin-top: 60px;
        padding-top: 40px;
        display: flex;
        justify-content: center;
        gap: 20px;
    }
    
    .interact-btn {
        background: var(--surface);
        border: 1px solid var(--border);
        padding: 10px 24px;
        border-radius: 100px;
        font-weight: 700;
        color: var(--text-main);
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    
    .interact-btn:hover {
        background: var(--primary-light);
        border-color: var(--primary);
        color: var(--primary);
        transform: scale(1.05);
    }

    .interact-btn.liked {
        color: #dc2626;
        border-color: rgba(220, 38, 38, 0.2);
        background: rgba(220, 38, 38, 0.05);
    }
    
    .interact-btn.liked:hover {
        background: rgba(220, 38, 38, 0.1);
        border-color: #dc2626;
    }

    /* COMMENT ACCORDION */
    .comment-accordion {
        max-width: 740px;
        margin: 24px auto 0;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 20px;
        overflow: hidden;
        display: none; /* Hidden by default */
        box-shadow: var(--shadow-soft);
    }

    .comment-accordion.active {
        display: block;
        animation: slideDown 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .comment-list {
        padding: 24px;
        max-height: 400px;
        overflow-y: auto;
    }

    .comment-item {
        display: flex;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--border);
    }

    .comment-item:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }

    .comment-avatar {
        width: 36px;
        height: 36px;
        background: var(--primary-light);
        color: var(--primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .comment-content {
        flex-grow: 1;
    }

    .comment-user {
        font-weight: 700;
        font-size: 0.95rem;
        color: var(--text-main);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .comment-actions {
        display: flex;
        gap: 8px;
    }

    .btn-delete-comment {
        background: transparent;
        border: none;
        color: var(--text-muted);
        cursor: pointer;
        font-size: 0.8rem;
        padding: 4px;
        transition: all 0.2s;
        opacity: 0.6;
    }

    .btn-delete-comment:hover {
        color: #dc2626;
        opacity: 1;
        transform: scale(1.1);
    }

    .comment-date {
        font-weight: 400;
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    .comment-text {
        font-size: 0.95rem;
        color: var(--text-main);
        margin-top: 4px;
    }

    .comment-input-area {
        padding: 20px 24px;
        background: var(--primary-light);
        border-top: 1px solid var(--border);
    }

    .comment-form {
        display: flex;
        gap: 12px;
    }

    .comment-input {
        flex-grow: 1;
        padding: 12px 16px;
        border-radius: 10px;
        border: 1px solid var(--border);
        font-family: inherit;
        resize: none;
    }

    .comment-input:focus {
        outline: none;
        border-color: var(--primary);
    }

    .btn-send-comment {
        background: var(--primary);
        color: white;
        border: none;
        width: 44px;
        height: 44px;
        border-radius: 10px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .btn-send-comment:hover {
        background: var(--primary-dark);
        transform: scale(1.05);
    }
    
    .back-nav {
        margin-top: 60px;
        text-align: center;
    }

    .btn-secondary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        background: var(--primary-light);
        color: var(--primary-dark);
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        transform: scale(1.05);
        box-shadow: var(--shadow-soft);
    }

    /* DISCUSSION ENHANCEMENTS */
    .author-badge {
        background: var(--primary);
        color: white;
        font-size: 0.7rem;
        padding: 2px 8px;
        border-radius: 4px;
        margin-left: 6px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .comment-interact-bar {
        display: flex;
        gap: 16px;
        margin-top: 8px;
    }

    .comment-interact-btn {
        background: transparent;
        border: none;
        color: var(--text-muted);
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 0;
        transition: all 0.2s;
    }

    .comment-interact-btn:hover {
        color: var(--primary);
    }

    .comment-interact-btn.liked {
        color: #dc2626;
    }

    .reply-list {
        margin-left: 48px;
        margin-top: 12px;
        border-left: 2px solid var(--border);
        padding-left: 16px;
    }

    .reply-item {
        display: flex;
        gap: 10px;
        margin-bottom: 12px;
        animation: slideIn 0.3s ease forwards;
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-10px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .reply-avatar {
        width: 28px;
        height: 28px;
        background: var(--border);
        color: var(--text-main);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.75rem;
        flex-shrink: 0;
    }

    .reply-content {
        flex-grow: 1;
    }

    .reply-user {
        font-weight: 700;
        font-size: 0.85rem;
        color: var(--text-main);
    }

    .reply-text {
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    .reply-form-container {
        display: none;
        margin-top: 12px;
        margin-left: 48px;
    }

    .reply-form-container.active {
        display: block;
    }

    .reply-form {
        display: flex;
        gap: 8px;
    }

    .reply-input {
        flex-grow: 1;
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid var(--border);
        font-family: inherit;
        font-size: 0.85rem;
    }

    @media (max-width: 768px) {
        .post-hero { padding: 40px 0; }
        .post-hero h1 { font-size: 2.25rem; }
        .post-main-img { margin-bottom: 40px; }
        .post-main-img img { max-height: 300px; }
        .post-body { font-size: 1rem; line-height: 1.7; }
        .interaction-bar { gap: 12px; margin-top: 40px; padding-top: 32px; }
        .interact-btn { padding: 8px 16px; font-size: 0.9rem; }
        .comment-accordion { border-radius: 0; border-left: none; border-right: none; }
    }
</style>

<div class="dashboard-container">
    <div class="post-hero">
        <span class="post-tag">Postingan</span>
        <h1><?= esc((string)$post['title']) ?></h1>
        
        <div class="post-author-box">
            <div class="author-avatar"><?= strtoupper(substr((string)($post['username'] ?? 'U'), 0, 1)) ?></div>
            <div class="author-meta">
                <a href="<?= base_url('members/profile/' . $post['member_id']) ?>" class="author-name"><?= esc((string)($post['username'] ?? 'Unknown User')) ?></a>
                <span class="post-date"><?= esc(date('d F Y', strtotime((string)$post['created_at']))) ?></span>
            </div>
        </div>
    </div>

    <?php if (!empty($post['image_path'])): ?>
        <div class="post-main-img">
            <img src="<?= base_url((string)$post['image_path']) ?>" alt="<?= esc((string)$post['title']) ?>">
        </div>
    <?php endif; ?>

    <div class="post-body">
        <?= nl2br(esc((string)$post['content'])) ?>
    </div>

    <div class="interaction-bar">
        <button id="likeBtn" class="interact-btn <?= $isLiked ? 'liked' : '' ?>" data-id="<?= $post['post_id'] ?>">
            <i class="<?= $isLiked ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i> <span id="likeCount"><?= $likeCount ?> Likes</span>
        </button>
        <button id="commentToggle" class="interact-btn">
            <i class="fa-regular fa-comment"></i> <span id="commentCountText"><?= $commentCount ?> Comments</span>
        </button>
        
        <?php if (session()->get('member_id') == $post['member_id']): ?>
            <button id="toggleCommentsBtn" class="interact-btn <?= $post['allow_comments'] == 0 ? 'disabled-state' : '' ?>" data-status="<?= $post['allow_comments'] ?>">
                <i class="fa-solid <?= $post['allow_comments'] == 1 ? 'fa-comment-slash' : 'fa-comment' ?>"></i>
                <span><?= $post['allow_comments'] == 1 ? 'Matikan Komentar' : 'Aktifkan Komentar' ?></span>
            </button>
        <?php endif; ?>
    </div>

    <!-- COMMENT ACCORDION -->
    <div class="comment-accordion" id="commentAccordion">
        <div class="comment-list" id="commentList">
            <?php if (!empty($comments)): ?>
                <?php foreach ($comments as $comment): ?>
                    <div class="comment-item" id="comment-<?= $comment['comment_id'] ?>" style="flex-direction: column; gap: 0;">
                        <div style="display: flex; gap: 12px;">
                            <div class="comment-avatar"><?= strtoupper(substr((string)($comment['username'] ?? 'U'), 0, 1)) ?></div>
                            <div class="comment-content">
                                <div class="comment-user">
                                    <div style="display: flex; align-items: center;">
                                        <span><?= esc((string)($comment['username'] ?? 'User')) ?></span>
                                        <?php if ($comment['member_id'] == $post['member_id']): ?>
                                            <span class="author-badge">Author</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="comment-actions">
                                        <span class="comment-date"><?= esc(date('d M Y', strtotime((string)$comment['created_at']))) ?></span>
                                        <?php 
                                            $isPostOwner = (session()->get('member_id') == $post['member_id']);
                                            $isCommentAuthor = (session()->get('member_id') == $comment['member_id']);
                                            if ($isPostOwner || $isCommentAuthor): 
                                        ?>
                                            <button class="btn-delete-comment" onclick="deleteComment(<?= $comment['comment_id'] ?>)" title="Hapus Komentar">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="comment-text"><?= esc((string)$comment['comment_text']) ?></div>
                                
                                <div class="comment-interact-bar">
                                    <button class="comment-interact-btn <?= $comment['isLiked'] ? 'liked' : '' ?>" onclick="toggleCommentLike(<?= $comment['comment_id'] ?>, this)">
                                        <i class="<?= $comment['isLiked'] ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                                        <span class="clike-count"><?= $comment['likeCount'] ?></span>
                                    </button>
                                    <button class="comment-interact-btn" onclick="toggleReplyForm(<?= $comment['comment_id'] ?>)">
                                        <i class="fa-regular fa-comment-dots"></i> Balas
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- REPLIES LIST -->
                        <div class="reply-list" id="replyList-<?= $comment['comment_id'] ?>" style="<?= empty($comment['replies']) ? 'display: none;' : '' ?>">
                            <?php if (!empty($comment['replies'])): ?>
                                <?php foreach ($comment['replies'] as $reply): ?>
                                    <div class="reply-item">
                                        <div class="reply-avatar"><?= strtoupper(substr((string)($reply['username'] ?? 'U'), 0, 1)) ?></div>
                                        <div class="reply-content">
                                            <div class="reply-user">
                                                <?= esc((string)($reply['username'] ?? 'User')) ?>
                                                <?php if ($reply['member_id'] == $post['member_id']): ?>
                                                    <span class="author-badge" style="font-size: 0.6rem; padding: 1px 6px;">Author</span>
                                                <?php endif; ?>

                                                <?php 
                                                    $isPostOwner = (session()->get('member_id') == $post['member_id']);
                                                    $isReplyAuthor = (session()->get('member_id') == $reply['member_id']);
                                                    if ($isPostOwner || $isReplyAuthor): 
                                                ?>
                                                    <button class="btn-delete-comment" onclick="deleteReply(<?= $reply['ctc_id'] ?>)" title="Hapus Balasan" style="margin-left: auto;">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                            <div class="reply-text"><?= esc((string)$reply['reply_text']) ?></div>
                                            <button class="comment-interact-btn" style="margin-top: 4px; font-size: 0.75rem;" onclick="toggleReplyFocus(<?= $comment['comment_id'] ?>)">
                                                <i class="fa-regular fa-comment-dots"></i> Balas
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <!-- REPLY FORM -->
                        <div class="reply-form-container" id="replyForm-<?= $comment['comment_id'] ?>">
                            <form class="reply-form" onsubmit="submitReply(event, <?= $comment['comment_id'] ?>)">
                                <input type="text" class="reply-input" placeholder="Tulis balasan..." required>
                                <button type="submit" class="btn-send-comment" style="width: 32px; height: 32px; border-radius: 6px;">
                                    <i class="fa-solid fa-paper-plane" style="font-size: 0.8rem;"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p id="noCommentsText" style="text-align: center; color: var(--text-muted); padding: 20px;">Belum ada komentar. Jadilah yang pertama!</p>
            <?php endif; ?>
        </div>

        <div class="comment-input-area" id="commentInputArea" style="<?= $post['allow_comments'] == 0 ? 'display: none;' : '' ?>">
            <form id="commentForm" class="comment-form">
                <input type="hidden" name="post_id" value="<?= $post['post_id'] ?>">
                <textarea name="comment_text" class="comment-input" placeholder="Tulis komentar..." rows="1" required></textarea>
                <button type="submit" class="btn-send-comment">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        </div>
        
        <div id="commentsDisabledMsg" style="text-align: center; color: var(--text-muted); padding: 20px; background: var(--primary-light); <?= $post['allow_comments'] == 1 ? 'display: none;' : '' ?>">
            <i class="fa-solid fa-lock" style="margin-right: 8px;"></i> Komentar telah dinonaktifkan untuk postingan ini.
        </div>
    </div>

    <div class="back-nav">
        <a href="<?= base_url('dashboard') ?>" class="btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

<script>
// Toggle Accordion
document.getElementById('commentToggle').addEventListener('click', function() {
    const accordion = document.getElementById('commentAccordion');
    accordion.classList.toggle('active');
});

// Like Button Logic (Optimistic UI)
document.getElementById('likeBtn').addEventListener('click', function() {
    const btn = this;
    const icon = btn.querySelector('i');
    const countSpan = document.getElementById('likeCount');
    const postId = btn.getAttribute('data-id');

    const wasLiked = btn.classList.contains('liked');
    const oldHTML = countSpan.textContent;
    let currentCount = parseInt(oldHTML);

    if (!wasLiked) {
        btn.classList.add('liked');
        icon.classList.replace('fa-regular', 'fa-solid');
        currentCount++;
    } else {
        btn.classList.remove('liked');
        icon.classList.replace('fa-solid', 'fa-regular');
        currentCount--;
    }
    countSpan.textContent = currentCount + ' Likes';

    const formData = new FormData();
    formData.append('post_id', postId);

    fetch('<?= base_url('posts/toggleLike') ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status !== 'success') throw new Error('Server error');
        countSpan.textContent = data.likeCount + ' Likes';
    })
    .catch(error => {
        console.error('Like failed:', error);
        if (wasLiked) {
            btn.classList.add('liked');
            icon.classList.replace('fa-regular', 'fa-solid');
        } else {
            btn.classList.remove('liked');
            icon.classList.replace('fa-solid', 'fa-regular');
        }
        countSpan.textContent = oldHTML;
    });
});

// Comment Form Logic (AJAX)
document.getElementById('commentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const formData = new FormData(form);
    const commentList = document.getElementById('commentList');
    const commentCountText = document.getElementById('commentCountText');
    const noCommentsText = document.getElementById('noCommentsText');
    const input = form.querySelector('.comment-input');

    if (!input.value.trim()) return;

    fetch('<?= base_url('posts/addComment') ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            // Remove "No comments" text if it exists
            if (noCommentsText) noCommentsText.remove();

            // Create new comment element
            const newComment = document.createElement('div');
            newComment.className = 'comment-item';
            newComment.id = `comment-${data.comment.id}`; // We'll need the ID from server
            newComment.style.animation = 'slideDown 0.3s ease forwards';
            
            // Check if current user is owner OR comment author to show delete button
            const currentMemberId = <?= session()->get('member_id') ?? 0 ?>;
            const postOwnerId = <?= $post['member_id'] ?? 0 ?>;
            
            const isPostOwner = (currentMemberId == postOwnerId);
            const isCommentAuthor = true; // Since the user just posted it
            
            const deleteBtn = (isPostOwner || isCommentAuthor) ? `
                <button class="btn-delete-comment" onclick="deleteComment(${data.comment.id})" title="Hapus Komentar">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            ` : '';

            const authorBadge = (currentMemberId == postOwnerId) ? '<span class="author-badge">Author</span>' : '';

            newComment.innerHTML = `
                <div style="display: flex; gap: 12px;">
                    <div class="comment-avatar">${data.comment.avatar}</div>
                    <div class="comment-content">
                        <div class="comment-user">
                            <div style="display: flex; align-items: center;">
                                <span>${data.comment.username}</span>
                                ${authorBadge}
                            </div>
                            <div class="comment-actions">
                                <span class="comment-date">${data.comment.date}</span>
                                ${deleteBtn}
                            </div>
                        </div>
                        <div class="comment-text">${data.comment.text}</div>
                        
                        <div class="comment-interact-bar">
                            <button class="comment-interact-btn" onclick="toggleCommentLike(${data.comment.id}, this)">
                                <i class="fa-regular fa-heart"></i>
                                <span class="clike-count">0</span>
                            </button>
                            <button class="comment-interact-btn" onclick="toggleReplyForm(${data.comment.id})">
                                <i class="fa-regular fa-comment-dots"></i> Balas
                            </button>
                        </div>
                    </div>
                </div>

                <div class="reply-list" id="replyList-${data.comment.id}" style="display: none;"></div>

                <div class="reply-form-container" id="replyForm-${data.comment.id}">
                    <form class="reply-form" onsubmit="submitReply(event, ${data.comment.id})">
                        <input type="text" class="reply-input" placeholder="Tulis balasan..." required>
                        <button type="submit" class="btn-send-comment" style="width: 32px; height: 32px; border-radius: 6px;">
                            <i class="fa-solid fa-paper-plane" style="font-size: 0.8rem;"></i>
                        </button>
                    </form>
                </div>
            `;
            newComment.style.flexDirection = 'column';
            newComment.style.gap = '0';

            // Prepends to list
            commentList.insertBefore(newComment, commentList.firstChild);
            
            // Update count
            commentCountText.textContent = data.commentCount + ' Comments';
            
            // Reset input
            form.reset();
        } else {
            alert('Gagal mengirim komentar: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Comment error:', error);
        alert('Terjadi kesalahan saat mengirim komentar.');
    });
});

function deleteComment(commentId) {
    if (!confirm('Hapus komentar ini?')) return;

    const formData = new FormData();
    formData.append('comment_id', commentId);

    fetch('<?= base_url('posts/deleteComment') ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            const commentItem = document.getElementById(`comment-${commentId}`);
            if (commentItem) {
                commentItem.style.opacity = '0';
                commentItem.style.transform = 'translateX(20px)';
                commentItem.style.transition = 'all 0.3s ease';
                setTimeout(() => {
                    commentItem.remove();
                    // Update count
                    document.getElementById('commentCountText').textContent = data.commentCount + ' Comments';
                    
                    // Show "no comments" if empty
                    const commentList = document.getElementById('commentList');
                    if (commentList.children.length === 0) {
                        commentList.innerHTML = '<p id="noCommentsText" style="text-align: center; color: var(--text-muted); padding: 20px;">Belum ada komentar. Jadilah yang pertama!</p>';
                    }
                }, 300);
            }
        } else {
            alert('Gagal menghapus komentar: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Delete error:', error);
        alert('Terjadi kesalahan saat menghapus komentar.');
    });
}

function toggleCommentLike(commentId, btn) {
    const icon = btn.querySelector('i');
    const countSpan = btn.querySelector('.clike-count');
    const formData = new FormData();
    formData.append('comment_id', commentId);

    fetch('<?= base_url('posts/toggleCommentLike') ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            if (data.action === 'liked') {
                btn.classList.add('liked');
                icon.classList.replace('fa-regular', 'fa-solid');
            } else {
                btn.classList.remove('liked');
                icon.classList.replace('fa-solid', 'fa-regular');
            }
            countSpan.textContent = data.likeCount;
        }
    });
}

function deleteReply(replyId) {
    if (!confirm('Hapus balasan ini?')) return;

    const formData = new FormData();
    formData.append('reply_id', replyId);

    fetch('<?= base_url('posts/deleteReply') ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            // Find the reply item to remove
            const replyBtn = document.querySelector(`button[onclick="deleteReply(${replyId})"]`);
            if (replyBtn) {
                const replyItem = replyBtn.closest('.reply-item');
                replyItem.style.opacity = '0';
                replyItem.style.transform = 'translateX(10px)';
                replyItem.style.transition = 'all 0.3s ease';
                setTimeout(() => {
                    const parentList = replyItem.parentElement;
                    replyItem.remove();
                    // Hide list if no more replies
                    if (parentList.children.length === 0) {
                        parentList.style.display = 'none';
                    }
                }, 300);
            }
        } else {
            alert('Gagal menghapus balasan: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Delete reply error:', error);
        alert('Terjadi kesalahan saat menghapus balasan.');
    });
}

function toggleReplyForm(commentId) {
    const form = document.getElementById(`replyForm-${commentId}`);
    form.classList.toggle('active');
    if (form.classList.contains('active')) {
        form.querySelector('input').focus();
    }
}

function toggleReplyFocus(commentId) {
    const form = document.getElementById(`replyForm-${commentId}`);
    if (!form.classList.contains('active')) {
        form.classList.add('active');
    }
    form.querySelector('input').focus();
}

function submitReply(event, commentId) {
    event.preventDefault();
    const form = event.target;
    const input = form.querySelector('input');
    const text = input.value.trim();
    if (!text) return;

    const formData = new FormData();
    formData.append('comment_id', commentId);
    formData.append('reply_text', text);

    fetch('<?= base_url('posts/addReply') ?>', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            const replyList = document.getElementById(`replyList-${commentId}`);
            replyList.style.display = 'block';
            
            const postOwnerId = <?= $post['member_id'] ?? 0 ?>;
            const currentMemberId = <?= session()->get('member_id') ?? 0 ?>;
            const authorBadge = (currentMemberId == postOwnerId) ? '<span class="author-badge" style="font-size: 0.6rem; padding: 1px 6px;">Author</span>' : '';

            const newReply = document.createElement('div');
            newReply.className = 'reply-item';
            newReply.innerHTML = `
                <div class="reply-avatar">${data.reply.avatar}</div>
                <div class="reply-content">
                    <div class="reply-user">
                        ${data.reply.username} 
                        ${authorBadge}
                        <button class="btn-delete-comment" onclick="deleteReply(${data.reply.id})" title="Hapus Balasan" style="margin-left: auto;">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                    <div class="reply-text">${data.reply.text}</div>
                    <button class="comment-interact-btn" style="margin-top: 4px; font-size: 0.75rem;" onclick="toggleReplyFocus(${commentId})">
                        <i class="fa-regular fa-comment-dots"></i> Balas
                    </button>
                </div>
            `;
            replyList.appendChild(newReply);
            form.reset();
            form.classList.remove('active');
        }
    });
}

// Toggle Comments Logic
if (document.getElementById('toggleCommentsBtn')) {
    document.getElementById('toggleCommentsBtn').addEventListener('click', function() {
        const btn = this;
        const icon = btn.querySelector('i');
        const text = btn.querySelector('span');
        const postId = <?= $post['post_id'] ?? 0 ?>;
        const inputArea = document.getElementById('commentInputArea');
        const disabledMsg = document.getElementById('commentsDisabledMsg');

        const formData = new FormData();
        formData.append('post_id', postId);

        fetch('<?= base_url('posts/toggleComments') ?>', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                if (data.allow_comments == 1) {
                    icon.className = 'fa-solid fa-comment-slash';
                    text.textContent = 'Matikan Komentar';
                    btn.classList.remove('disabled-state');
                    inputArea.style.display = 'block';
                    disabledMsg.style.display = 'none';
                } else {
                    icon.className = 'fa-solid fa-comment';
                    text.textContent = 'Aktifkan Komentar';
                    btn.classList.add('disabled-state');
                    inputArea.style.display = 'none';
                    disabledMsg.style.display = 'block';
                }
            } else {
                alert('Gagal mengubah status komentar: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Toggle error:', error);
            alert('Terjadi kesalahan saat memproses permintaan.');
        });
    });
}
</script>
<?= $this->endSection() ?>
