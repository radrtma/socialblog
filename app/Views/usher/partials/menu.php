<div class="menu">
    <div class="menu-container">
        <a href="<?= base_url('dashboard') ?>" class="logo">SOCIAL BLOG</a>
        
        <input type="checkbox" id="menu-toggle" class="menu-toggle">
        <label for="menu-toggle" class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </label>

        <form action="<?= base_url('posts/search') ?>" method="get" class="search-form">
            <input type="text" name="keyword" placeholder="Cari member..." class="search-input">
            <button type="submit" class="search-btn">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>

        <nav>
            <?php $uri = service('uri')->getSegment(1); ?>
            <a href="<?= base_url('dashboard') ?>" class="<?= ($uri == 'dashboard' || $uri == '') ? 'active' : '' ?>">Home</a>
            <a href="<?= base_url('posts/create') ?>" class="<?= ($uri == 'posts' && service('uri')->getSegment(2) == 'create') ? 'active' : '' ?>">Create</a>
            <a href="<?= base_url('profile') ?>" class="<?= ($uri == 'profile' || $uri == 'members') ? 'active' : '' ?>">Profile</a>
            <a href="<?= base_url('auth/logout') ?>" class="nav-logout">Logout</a>
        </nav>
    </div>
</div>
