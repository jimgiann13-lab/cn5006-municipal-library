<?php require_once __DIR__ . '/lang.php'; ?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['page_title']) ?></title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Leaflet.js CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Δικό μας CSS -->
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bl-navbar py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <span class="bl-brand-badge">ΔΒ</span>
            <span><?= htmlspecialchars($t['brand_name']) ?></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                <li class="nav-item">
                    <a class="nav-link" href="index.php"><?= $t['nav_home'] ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#about"><?= $t['nav_about'] ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#events"><?= $t['nav_events'] ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#visit"><?= $t['nav_visit'] ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#contact"><?= $t['nav_contact'] ?></a>
                </li>

                <!-- Επιλογέας Γλώσσας GR / EN -->
                <li class="nav-item lang-switch mx-lg-2">
                    <a href="?lang=el" class="<?= $lang === 'el' ? 'active-lang' : '' ?>">GR</a>
                    <span class="text-secondary">|</span>
                    <a href="?lang=en" class="<?= $lang === 'en' ? 'active-lang' : '' ?>">EN</a>
                </li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-white" href="dashboard.php"><?= $t['nav_dashboard'] ?></a>
                    </li>
                    <li class="nav-item ms-lg-1">
                        <a class="btn btn-bl-primary btn-sm px-3" href="logout.php"><?= $t['nav_logout'] ?> (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-lg-1">
                        <a class="btn btn-bl-outline btn-sm px-3" href="login.php"><?= $t['nav_login'] ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-bl-primary btn-sm px-3" href="register.php"><?= $t['nav_register'] ?></a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main>