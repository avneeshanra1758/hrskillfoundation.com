<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
global $PAGE, $ORG, $NAV_CURRENT, $PROGRAMS;
if (!isset($PAGE)) {
    page_init([]);
}
$aboutPages = ['about.php', 'leadership.php', 'vision-mission.php', 'annual-reports.php'];
$workPages = array_merge(array_map(fn($k) => $k . '.php', array_keys($PROGRAMS)), ['programs.php']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($PAGE['title']) ?></title>
    <meta name="description" content="<?= e($PAGE['description']) ?>">
    <meta name="keywords" content="H R Skill Foundation, HR Skill Foundation Jalpaiguri, skill development West Bengal, NGO Jalpaiguri, women empowerment Assam, vocational training, CSR training, education support, health camps">
    <meta name="author" content="H R Skill Foundation">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= e($PAGE['canonical']) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
    <meta property="og:title" content="<?= e($PAGE['title']) ?>">
    <meta property="og:description" content="<?= e($PAGE['description']) ?>">
    <meta property="og:url" content="<?= e($PAGE['canonical']) ?>">
    <meta property="og:image" content="<?= e($PAGE['image']) ?>">
    <meta property="og:locale" content="en_IN">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($PAGE['title']) ?>">
    <meta name="twitter:description" content="<?= e($PAGE['description']) ?>">
    <meta name="twitter:image" content="<?= e($PAGE['image']) ?>">
    <meta name="geo.region" content="IN-WB">
    <meta name="geo.placename" content="Jalpaiguri">
    <link rel="icon" type="image/svg+xml" href="<?= asset('assets/img/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              brand: {
                50: '#f0fdfa', 100: '#ccfbf1', 200: '#99f6e4', 300: '#5eead4',
                400: '#2dd4bf', 500: '#14b8a6', 600: '#0d9488', 700: '#0f766e',
                800: '#115e59', 900: '#134e4a', 950: '#042f2e'
              },
              gold: { DEFAULT: '#c9a227', light: '#e8d5a3' }
            },
            fontFamily: {
              display: ['"Playfair Display"', 'Georgia', 'serif'],
              sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif']
            },
            boxShadow: {
              soft: '0 20px 50px -20px rgba(15, 118, 110, 0.35)'
            }
          }
        }
      }
    </script>
    <style>
      html { scroll-behavior: smooth; }
      body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
      .nav-drop:hover .nav-drop-menu, .nav-drop:focus-within .nav-drop-menu { display: block; }
      .hero-slide { animation: fadeSlide 12s infinite; }
      @keyframes fadeSlide { 0%, 30% { opacity: 1; } 33%, 100% { opacity: 0; } }
      .stat-card { background: linear-gradient(145deg, rgba(255,255,255,.08), rgba(255,255,255,.02)); }
    </style>
    <script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'NGO',
        'name' => $ORG['name'],
        'url' => url_for(),
        'email' => $ORG['email'],
        'telephone' => '+91' . $ORG['phone'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Silpasamitipara, Ward No. 18',
            'addressLocality' => 'Jalpaiguri',
            'addressRegion' => 'West Bengal',
            'postalCode' => '735101',
            'addressCountry' => 'IN',
        ],
        'founder' => ['@type' => 'Person', 'name' => $ORG['chairman']],
        'areaServed' => ['West Bengal', 'Assam'],
        'description' => $PAGE['description'],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
    </script>
</head>
<body class="bg-white text-slate-800 antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 bg-brand-700 text-white px-4 py-2 rounded">Skip to content</a>

    <div class="bg-brand-950 text-white text-xs sm:text-sm">
        <div class="max-w-7xl mx-auto px-4 py-2 flex flex-wrap items-center justify-between gap-2">
            <p class="flex flex-wrap items-center gap-x-5 gap-y-1">
                <a href="tel:+91<?= e($ORG['phone']) ?>" class="hover:text-brand-200 transition">☎ <?= e($ORG['phone_display']) ?></a>
                <a href="mailto:<?= e($ORG['email']) ?>" class="hover:text-brand-200 transition hidden sm:inline">✉ <?= e($ORG['email']) ?></a>
            </p>
            <p class="text-brand-100/80 hidden md:block">Registered Office: <?= e($ORG['address']) ?></p>
        </div>
    </div>

    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between h-[76px] gap-4">
                <a href="<?= url_for() ?>" class="flex items-center gap-3 shrink-0 group">
                    <span class="h-12 w-12 rounded-xl bg-gradient-to-br from-brand-600 to-brand-900 text-white grid place-items-center font-display font-bold text-lg shadow-soft group-hover:scale-105 transition">HR</span>
                    <span class="leading-tight">
                        <span class="block font-display font-semibold text-brand-900 text-[17px] sm:text-xl">H R Skill Foundation</span>
                        <span class="block text-[11px] uppercase tracking-[0.16em] text-brand-600 font-semibold">Jalpaiguri · West Bengal</span>
                    </span>
                </a>

                <nav class="hidden lg:flex items-center gap-1 text-[13.5px] font-semibold text-slate-700" aria-label="Primary">
                    <a href="<?= url_for() ?>" class="px-3 py-2 rounded-lg hover:bg-brand-50 hover:text-brand-800 <?= is_active('index.php') ? 'text-brand-700 bg-brand-50' : '' ?>">Home</a>

                    <div class="relative nav-drop">
                        <button class="px-3 py-2 rounded-lg hover:bg-brand-50 hover:text-brand-800 inline-flex items-center gap-1 <?= in_array($NAV_CURRENT, $aboutPages, true) ? 'text-brand-700 bg-brand-50' : '' ?>">
                            About Us <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="nav-drop-menu hidden absolute left-0 top-full pt-2 w-56">
                            <div class="bg-white rounded-xl shadow-xl border border-slate-100 py-2">
                                <a href="<?= url_for('about.php') ?>" class="block px-4 py-2 hover:bg-brand-50">About Foundation</a>
                                <a href="<?= url_for('leadership.php') ?>" class="block px-4 py-2 hover:bg-brand-50">Leadership</a>
                                <a href="<?= url_for('vision-mission.php') ?>" class="block px-4 py-2 hover:bg-brand-50">Vision &amp; Mission</a>
                                <a href="<?= url_for('annual-reports.php') ?>" class="block px-4 py-2 hover:bg-brand-50">Annual Reports</a>
                            </div>
                        </div>
                    </div>

                    <div class="relative nav-drop">
                        <button class="px-3 py-2 rounded-lg hover:bg-brand-50 hover:text-brand-800 inline-flex items-center gap-1 <?= in_array($NAV_CURRENT, $workPages, true) ? 'text-brand-700 bg-brand-50' : '' ?>">
                            Our Work <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="nav-drop-menu hidden absolute left-0 top-full pt-2 w-64">
                            <div class="bg-white rounded-xl shadow-xl border border-slate-100 py-2">
                                <a href="<?= url_for('programs.php') ?>" class="block px-4 py-2 hover:bg-brand-50 font-bold text-brand-800">All Thematic Areas</a>
                                <?php foreach ($PROGRAMS as $slug => $p): ?>
                                <a href="<?= url_for($slug . '.php') ?>" class="block px-4 py-2 hover:bg-brand-50"><?= e($p['nav']) ?></a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <a href="<?= url_for('presence.php') ?>" class="px-3 py-2 rounded-lg hover:bg-brand-50 <?= is_active('presence.php') ? 'text-brand-700 bg-brand-50' : '' ?>">Our Presence</a>
                    <a href="<?= url_for('csr.php') ?>" class="px-3 py-2 rounded-lg hover:bg-brand-50 <?= is_active('csr.php') ? 'text-brand-700 bg-brand-50' : '' ?>">CSR</a>
                    <a href="<?= url_for('gallery.php') ?>" class="px-3 py-2 rounded-lg hover:bg-brand-50 <?= is_active('gallery.php') ? 'text-brand-700 bg-brand-50' : '' ?>">Gallery</a>
                    <a href="<?= url_for('career.php') ?>" class="px-3 py-2 rounded-lg hover:bg-brand-50 <?= is_active('career.php') ? 'text-brand-700 bg-brand-50' : '' ?>">Career</a>
                    <a href="<?= url_for('notices.php') ?>" class="px-3 py-2 rounded-lg hover:bg-brand-50 <?= is_active('notices.php') ? 'text-brand-700 bg-brand-50' : '' ?>">Notices</a>
                </nav>

                <div class="flex items-center gap-2">
                    <a href="<?= url_for('contact.php') ?>" class="hidden sm:inline-flex bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-4 py-2.5 rounded-full shadow-soft transition">Contact Us</a>
                    <button id="menuBtn" class="lg:hidden p-2 rounded-lg border border-slate-200" aria-label="Open menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobileMenu" class="hidden lg:hidden border-t border-slate-100 bg-white max-h-[80vh] overflow-y-auto">
            <div class="px-4 py-4 space-y-1 text-sm font-semibold">
                <a class="block px-3 py-2 rounded-lg hover:bg-brand-50" href="<?= url_for() ?>">Home</a>
                <p class="px-3 pt-3 text-[11px] uppercase tracking-wider text-slate-400">About</p>
                <a class="block px-3 py-2 rounded-lg hover:bg-brand-50" href="<?= url_for('about.php') ?>">About Foundation</a>
                <a class="block px-3 py-2 rounded-lg hover:bg-brand-50" href="<?= url_for('leadership.php') ?>">Leadership</a>
                <a class="block px-3 py-2 rounded-lg hover:bg-brand-50" href="<?= url_for('vision-mission.php') ?>">Vision &amp; Mission</a>
                <a class="block px-3 py-2 rounded-lg hover:bg-brand-50" href="<?= url_for('annual-reports.php') ?>">Annual Reports</a>
                <p class="px-3 pt-3 text-[11px] uppercase tracking-wider text-slate-400">Our Work</p>
                <a class="block px-3 py-2 rounded-lg hover:bg-brand-50" href="<?= url_for('programs.php') ?>">All Programmes</a>
                <?php foreach ($PROGRAMS as $slug => $p): ?>
                <a class="block px-3 py-2 rounded-lg hover:bg-brand-50" href="<?= url_for($slug . '.php') ?>"><?= e($p['nav']) ?></a>
                <?php endforeach; ?>
                <a class="block px-3 py-2 rounded-lg hover:bg-brand-50" href="<?= url_for('presence.php') ?>">Our Presence</a>
                <a class="block px-3 py-2 rounded-lg hover:bg-brand-50" href="<?= url_for('csr.php') ?>">CSR</a>
                <a class="block px-3 py-2 rounded-lg hover:bg-brand-50" href="<?= url_for('gallery.php') ?>">Gallery</a>
                <a class="block px-3 py-2 rounded-lg hover:bg-brand-50" href="<?= url_for('career.php') ?>">Career</a>
                <a class="block px-3 py-2 rounded-lg hover:bg-brand-50" href="<?= url_for('notices.php') ?>">Notices</a>
                <a class="block px-3 py-2 rounded-lg bg-brand-700 text-white text-center mt-3" href="<?= url_for('contact.php') ?>">Contact Us</a>
            </div>
        </div>
    </header>
    <main id="main">
