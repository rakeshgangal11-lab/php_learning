<!doctype html>
<html lang="<?= $lang === 'hi' ? 'hi' : 'en' ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Learn PHP step by step with bilingual lessons, code examples, quizzes and practical coding exercises.">
    <meta name="theme-color" content="#0b1020">
    <title><?= htmlspecialchars($pageTitle ?? 'PHP Learning Hub') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="index.php" aria-label="<?= htmlspecialchars($t['brand']) ?> home"><span class="brand-mark">php<span>.</span></span><span class="brand-name"><?= htmlspecialchars($t['brand']) ?></span></a>
        <nav class="main-nav" aria-label="Main navigation">
            <a class="active" href="index.php"><?= htmlspecialchars($t['home']) ?></a>
            <a href="#modules"><?= htmlspecialchars($t['courses']) ?></a>
            <a href="#how-it-works"><?= htmlspecialchars($t['about']) ?></a>
        </nav>
        <div class="nav-actions">
            <div class="language-switch" aria-label="Choose language">
                <a class="<?= $lang === 'en' ? 'selected' : '' ?>" href="?lang=en">EN</a>
                <a class="<?= $lang === 'hi' ? 'selected' : '' ?>" href="?lang=hi">हि</a>
            </div>
            <a class="login-link" href="#" aria-disabled="true" title="Student accounts will be added in a later stage"><?= htmlspecialchars($t['sign_in']) ?></a>
            <button class="mobile-menu-button" id="mobileMenuButton" aria-label="Open menu" aria-expanded="false"><span></span><span></span></button>
        </div>
    </div>
    <div class="mobile-nav" id="mobileNav"><a href="index.php"><?= htmlspecialchars($t['home']) ?></a><a href="#modules"><?= htmlspecialchars($t['courses']) ?></a><a href="#how-it-works"><?= htmlspecialchars($t['about']) ?></a></div>
</header>
