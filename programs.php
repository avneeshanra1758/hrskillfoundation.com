<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';
page_init([
    'title' => 'Our Work & Thematic Areas | H R Skill Foundation',
    'description' => 'Explore H R Skill Foundation programmes: skill development, women empowerment, education, healthcare, environment, child welfare, elderly care, community development and road safety.',
]);
require __DIR__ . '/includes/header.php';
render_page_hero('Our Work', 'Thematic Areas', 'Integrated programmes designed around the real needs of rural and urban communities.', 'assets/img/thematic.jpg');
?>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 lg:grid-cols-3 gap-7">
        <?php foreach ($PROGRAMS as $slug => $p): ?>
        <a href="<?= url_for($slug . '.php') ?>" class="group rounded-2xl overflow-hidden border border-slate-100 hover:shadow-soft transition bg-white">
            <img src="<?= asset($p['image']) ?>" alt="<?= e($p['title']) ?>" class="h-48 w-full object-cover group-hover:scale-[1.03] transition duration-500">
            <div class="p-6">
                <h2 class="font-display text-2xl text-brand-950"><?= e($p['title']) ?></h2>
                <p class="mt-2 text-sm text-slate-600"><?= e($p['summary']) ?></p>
                <span class="inline-block mt-4 text-sm font-semibold text-brand-700">Learn more →</span>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="pb-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="font-display text-3xl text-brand-950 mb-6">Full thematic list</h2>
        <div class="flex flex-wrap gap-2">
            <?php foreach ($THEMATIC as $t): ?>
            <span class="px-4 py-2 rounded-full bg-brand-50 text-brand-900 text-sm"><?= e($t) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
