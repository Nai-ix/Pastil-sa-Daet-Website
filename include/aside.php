<?php
$current = $active_page ?? basename($_SERVER['PHP_SELF']);
$unread_messages = isset($unread_messages) ? (int)$unread_messages : 0;

$nav_items = [
    ['file' => 'admin-dashboard.php', 'icon' => '', 'label' => 'Dashboard'],
    ['file' => 'admin-orders.php',    'icon' => '', 'label' => 'Orders'],
    ['file' => 'admin-customers.php', 'icon' => '', 'label' => 'Customers'],
    ['file' => 'admin-messages.php',  'icon' => '', 'label' => 'Messages'],
    ['file' => 'admin-products.php',  'icon' => '', 'label' => 'Products'],
    ['file' => 'admin-gallery.php',   'icon' => '', 'label' => 'Gallery'],
];

function render_sidebar_inner($current, $nav_items, $unread_messages) { ?>
    
    <!-- Brand -->
    <a href="admin-dashboard.php" class="sidebar-brand mb-2 ">
        <img src="../assets/images/logo2.jpg" alt="Logo" class="rounded-circle">
        <span class="sidebar-brand-name">Pastil sa Daet</span>
    </a>
    <div class="mb-4">
        <span class="admin-badge-pill">Admin Dashboard</span>
    </div>

    <!-- Nav -->
    <ul class="list-unstyled d-flex flex-column gap-1 flex-grow-1 mb-0">
        <?php foreach ($nav_items as $item):
            $active = ($current === $item['file']);
        ?>
        <li>
            <a href="<?= $item['file'] ?>"
               class="sidebar-nav-link <?= $active ? 'active' : '' ?>">
                <div class="d-flex align-items-center gap-2">
                    <span class="nav-icon"><?= $item['icon'] ?></span>
                    <span><?= $item['label'] ?></span>
                </div>
                <?php if ($item['label'] === 'Messages' && $unread_messages > 0): ?>
                    <span class="nav-counter"><?= $unread_messages ?></span>
                <?php endif; ?>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>

    <hr class="sidebar-divider">

    <!-- User row -->
    <div class="sidebar-user d-flex align-items-center gap-2">
        <div class="user-avatar-circle">A</div>
        <div class="d-flex flex-column overflow-hidden">
            <span class="user-name">Admin</span>
            <a href="../include/logout.php" class="user-logout-link">Sign out →</a>
        </div>
    </div>
<?php } ?>

<aside class="admin-sidebar d-none d-lg-flex flex-column">
    <?php render_sidebar_inner($current, $nav_items, $unread_messages); ?>
</aside>

<div class="offcanvas offcanvas-start admin-offcanvas d-flex flex-column p-3"
     tabindex="-1"
     id="mobileSidebar"
     aria-labelledby="mobileSidebarLabel">

    <div class="offcanvas-header align-items-start pb-0 px-0">
        <span id="mobileSidebarLabel" class="visually-hidden">Navigation</span>
        <button type="button"
                class="btn-close btn-close-white ms-auto mt-1"
                data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column p-0 pt-1">
        <?php render_sidebar_inner($current, $nav_items, $unread_messages); ?>
    </div>
</div>
<script src="../assets/js/admin-search.js" defer></script>
<script src="../assets/js/admin-filter.js" defer></script>