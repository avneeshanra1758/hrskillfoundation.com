<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';
page_init([
    'title' => 'Notices | H R Skill Foundation',
    'description' => 'Official notices of H R Skill Foundation including Annual General Meeting announcements and report publications.',
]);
require __DIR__ . '/includes/header.php';
render_page_hero('Notices', 'Notices & updates', 'Official announcements for members, partners and the public.', 'assets/img/policies.jpg');

$notices = [
    [
        'date' => '13 August 2026',
        'title' => 'Publication of Annual Report 2026',
        'body' => 'The Annual Report of H R Skill Foundation for the financial year ending 31 March 2026 has been published and is available for download.',
        'link' => 'annual-reports.php',
        'link_label' => 'Download report',
    ],
    [
        'date' => '11 April 2026',
        'title' => 'Annual General Meeting 2026',
        'body' => 'The Annual General Meeting of H R Skill Foundation was held on 11 April 2026. The meeting was chaired by Hariom Prasad. Members, guests and staff reviewed the society’s work for FY 2025–26.',
        'link' => 'annual-reports.php',
        'link_label' => 'View details',
    ],
    [
        'date' => '19 September 2025',
        'title' => 'Publication of Annual Report 2025',
        'body' => 'The Annual Report of H R Skill Foundation for the financial year ending 31 March 2025 has been published.',
        'link' => 'annual-reports.php',
        'link_label' => 'Download report',
    ],
    [
        'date' => '21 April 2025',
        'title' => 'Annual General Meeting 2025',
        'body' => 'The Annual General Meeting of H R Skill Foundation took place on 21 April 2025, chaired by Hariom Prasad, with a review of achievements for the year ending 31 March 2025.',
        'link' => 'about.php',
        'link_label' => 'About the Foundation',
    ],
];
?>

<section class="py-16">
    <div class="max-w-4xl mx-auto px-4 space-y-5">
        <?php foreach ($notices as $n): ?>
        <article class="rounded-2xl border border-slate-100 p-6 sm:p-8 bg-white">
            <p class="text-xs font-bold uppercase tracking-wider text-brand-600"><?= e($n['date']) ?></p>
            <h2 class="font-display text-2xl text-brand-950 mt-1"><?= e($n['title']) ?></h2>
            <p class="mt-3 text-slate-600"><?= e($n['body']) ?></p>
            <a href="<?= url_for($n['link']) ?>" class="inline-block mt-4 text-sm font-semibold text-brand-700"><?= e($n['link_label']) ?> →</a>
        </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
