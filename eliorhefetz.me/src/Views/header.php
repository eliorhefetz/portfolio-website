<?php
declare(strict_types=1);

function asset_version(string $relativePath): string
{
    $fullPath = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . $relativePath;

    if (file_exists($fullPath)) {
        return '?v=' . filemtime($fullPath);
    }

    error_log('Asset not found: ' . $fullPath);
    return '';
}

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$currentPath = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
$canonicalUrl = $scheme . '://' . $host . $currentPath;
$isHomePage = $currentPath === '/' || $currentPath === '/index';
$homeUrl = '/';
$codeLabUrl = '/code-lab';

$ogTitle = $pageTitle ?? 'Elior Hefetz | Portfolio';
$ogDescription = $pageDescription ?? 'Software Engineering Student & Web Developer specializing in ERP Systems and Business Automation.';
$ogImagePath = '/assets/images/og-image.jpg';
$ogImage = $scheme . '://' . $host . $ogImagePath;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($ogTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <meta name="description" content="<?= htmlspecialchars($ogDescription, ENT_QUOTES, 'UTF-8') ?>">

    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">

    <meta property="og:title" content="<?= htmlspecialchars($ogTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($ogDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image" content="<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Elior Hefetz portfolio preview">
    <meta property="og:locale" content="en_US">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($ogTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($ogDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="robots" content="index, follow, max-image-preview:large">

    <link rel="icon" type="image/x-icon" href="/favicon.ico<?= asset_version('/favicon.ico') ?>">
    <meta name="theme-color" content="#020617">

    <?php if (!empty($assets['css'])): ?>
        <?php foreach ($assets['css'] as $css): ?>
            <link rel="stylesheet" href="<?= htmlspecialchars($css, ENT_QUOTES, 'UTF-8') . asset_version($css) ?>">
        <?php endforeach; ?>
    <?php endif; ?>

    <script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Person',
    'name' => 'Elior Hefetz',
    'url' => $scheme . '://' . $host . '/',
    'image' => $ogImage,
    'jobTitle' => 'Software Engineering Student & Web Developer',
    'description' => $ogDescription,
    'sameAs' => [
        'https://www.linkedin.com/in/eliorhefetz',
    ],
    'knowsAbout' => [
        'PHP',
        'JavaScript',
        'MySQL',
        'ERP Systems',
        'Business Automation',
        'OCR',
        'CRM',
        'Full-Stack Development'
    ]
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>
</head>
<body>
    <header class="site-header">
        <nav id="navbar" aria-label="Primary navigation">
            <div class="nav-container">
                <a class="brand" href="<?= $isHomePage ? '#welcome-section' : $homeUrl ?>"<?= $isHomePage ? ' data-scroll="welcome-section"' : '' ?> aria-label="Go to homepage section">Elior Hefetz</a>

                <button
                    class="nav-toggle"
                    type="button"
                    aria-expanded="false"
                    aria-controls="nav-menu"
                    aria-label="Toggle navigation menu"
                >
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <ul class="nav-links" id="nav-menu">
                    <li><a href="<?= $isHomePage ? '#welcome-section' : $homeUrl ?>"<?= $isHomePage ? ' data-scroll="welcome-section"' : '' ?>>Home</a></li>
                    <li><a href="<?= $isHomePage ? '#highlights' : $homeUrl . '#highlights' ?>"<?= $isHomePage ? ' data-scroll="highlights"' : '' ?>>Highlights</a></li>
                    <li><a href="<?= $isHomePage ? '#trusted-by' : $homeUrl . '#trusted-by' ?>"<?= $isHomePage ? ' data-scroll="trusted-by"' : '' ?>>Trusted By</a></li>
                    <li><a href="<?= $isHomePage ? '#projects' : $homeUrl . '#projects' ?>"<?= $isHomePage ? ' data-scroll="projects"' : '' ?>>Projects</a></li>
                    <li><a href="<?= htmlspecialchars($codeLabUrl, ENT_QUOTES, 'UTF-8') ?>">Code Lab</a></li>
                    <li><a href="<?= $isHomePage ? '#experience' : $homeUrl . '#experience' ?>"<?= $isHomePage ? ' data-scroll="experience"' : '' ?>>Experience</a></li>
                    <li><a href="<?= $isHomePage ? '#education' : $homeUrl . '#education' ?>"<?= $isHomePage ? ' data-scroll="education"' : '' ?>>Education</a></li>
                    <li><a href="<?= $isHomePage ? '#contact' : $homeUrl . '#contact' ?>"<?= $isHomePage ? ' data-scroll="contact"' : '' ?>>Contact</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main id="main-content">