<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

function render_page_hero(string $eyebrow, string $title, string $subtitle = '', string $image = ''): void
{
    $image = $image !== '' ? $image : 'assets/img/hero-patriotism.jpg';
    ?>
    <section class="relative min-h-[280px] md:min-h-[340px] flex items-end overflow-hidden">
        <img src="<?= asset($image) ?>" alt="" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-brand-950/90 via-brand-900/75 to-brand-800/40"></div>
        <div class="relative max-w-7xl mx-auto w-full px-4 py-14 text-white">
            <p class="uppercase tracking-[0.22em] text-xs font-bold text-brand-200 mb-2"><?= e($eyebrow) ?></p>
            <h1 class="font-display text-4xl md:text-5xl font-semibold"><?= e($title) ?></h1>
            <?php if ($subtitle !== ''): ?>
            <p class="mt-3 max-w-2xl text-brand-50/90"><?= e($subtitle) ?></p>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

function render_program_page(string $slug): void
{
    global $PROGRAMS, $PAGE, $ORG, $NAV_CURRENT;
    $p = $PROGRAMS[$slug];
    page_init([
        'title' => $p['title'] . ' | H R Skill Foundation',
        'description' => $p['meta'],
        'image' => asset($p['image']),
    ]);
    require __DIR__ . '/header.php';
    render_page_hero('Our Work', $p['title'], $p['summary'], $p['hero']);
    ?>
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 grid lg:grid-cols-12 gap-12">
            <article class="lg:col-span-8">
                <div class="prose prose-slate max-w-none">
                    <?php foreach ($p['body'] as $para): ?>
                    <p class="text-slate-600 leading-relaxed text-lg mb-5"><?= e($para) ?></p>
                    <?php endforeach; ?>
                </div>
                <ul class="mt-8 grid sm:grid-cols-2 gap-4">
                    <?php foreach ($p['highlights'] as $h): ?>
                    <li class="flex gap-3 items-start bg-brand-50 rounded-xl p-4">
                        <span class="mt-1 h-2.5 w-2.5 rounded-full bg-brand-600 shrink-0"></span>
                        <span class="font-medium text-brand-950"><?= e($h) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </article>
            <aside class="lg:col-span-4 space-y-4">
                <div class="rounded-2xl overflow-hidden shadow-soft">
                    <img src="<?= asset($p['image']) ?>" alt="<?= e($p['title']) ?>" class="w-full h-56 object-cover">
                </div>
                <div class="rounded-2xl border border-slate-100 p-6 bg-slate-50">
                    <h2 class="font-display text-xl text-brand-900 mb-3">Partner on this programme</h2>
                    <p class="text-sm text-slate-600 mb-4">CSR partners, government missions and community groups can co-design this intervention with us.</p>
                    <a href="<?= url_for('contact.php') ?>" class="inline-flex bg-brand-700 text-white px-5 py-2.5 rounded-full text-sm font-semibold">Talk to us</a>
                </div>
            </aside>
        </div>
    </section>
    <?php if (!empty($p['gallery'])): ?>
    <section class="pb-16">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="font-display text-3xl text-brand-900 mb-6">From the field</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php foreach ($p['gallery'] as $g): ?>
                <img src="<?= asset($g) ?>" alt="<?= e($p['title']) ?> activity photo" class="rounded-2xl h-56 w-full object-cover shadow-sm">
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif;
    require __DIR__ . '/footer.php';
}
