<?php require_once __DIR__ . '/../core/functions.php'; ?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang']; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('site_title'); ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;700&family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="page-wrapper">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fa-solid fa-book-bookmark"></i> LMS</h3>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="index.php"><i class="fa-solid fa-tachometer-alt"></i> <span><?php echo t('dashboard'); ?></span></a></li>
                    <li><a href="books.php"><i class="fa-solid fa-book"></i> <span><?php echo t('menu_books'); ?></span></a></li>
                    <li><a href="members.php"><i class="fa-solid fa-users"></i> <span><?php echo t('menu_members'); ?></span></a></li>
                    <li><a href="borrows.php"><i class="fa-solid fa-right-left"></i> <span><?php echo t('menu_borrows'); ?></span></a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="main-content">
            <header class="main-header">
                <div class="lang-switcher">
                    <i class="fa-solid fa-language"></i>
                    <a href="?lang=en" class="<?php echo $_SESSION['lang'] == 'en' ? 'active' : ''; ?>"><?php echo t('english'); ?></a> |
                    <a href="?lang=kh" class="<?php echo $_SESSION['lang'] == 'kh' ? 'active' : ''; ?>"><?php echo t('khmer'); ?></a>
                </div>
            </header>

            <main class="content-body">
                <?php
                // Flash Message Display System
                if (isset($_SESSION['message']) && !empty($_SESSION['message'])) {
                    echo '<div class="message ' . htmlspecialchars($_SESSION['message_type']) . '">' . htmlspecialchars($_SESSION['message']) . '</div>';
                    unset($_SESSION['message']);
                    unset($_SESSION['message_type']);
                }
                ?>