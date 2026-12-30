<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';
page_init([
    'title' => 'Gallery | H R Skill Foundation Activities',
    'description' => 'Photo gallery of H R Skill Foundation programmes — skill training, women empowerment, education, health camps, tree plantation and community development in West Bengal and Assam.',
]);
require __DIR__ . '/includes/header.php';
render_page_hero('Gallery', 'Activity by us', 'Field photographs from annual programmes in 2025 and 2026.', 'assets/img/women-edp.jpg');

$items = array_merge($ACTIVITIES_2026, $ACTIVITIES_2025);
?>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-wrap gap-2 mb-10">
            <button data-filter="all" class="filter-btn bg-brand-700 text-white px-4 py-2 rounded-full text-sm font-semibold">All</button>
            <button data-filter="2026" class="filter-btn bg-slate-100 px-4 py-2 rounded-full text-sm font-semibold">2026</button>
            <button data-filter="2025" class="filter-btn bg-slate-100 px-4 py-2 rounded-full text-sm font-semibold">2025</button>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($items as $item): ?>
            <figure data-year="<?= e($item['year']) ?>" class="gal-item rounded-2xl overflow-hidden border border-slate-100 bg-white">
                <img src="<?= asset($item['img']) ?>" alt="<?= e($item['title']) ?>" class="h-52 w-full object-cover">
                <figcaption class="p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-600"><?= e($item['year']) ?> · <?= e($item['place']) ?></p>
                    <h2 class="font-semibold text-brand-950 mt-1"><?= e($item['title']) ?></h2>
                </figcaption>
            </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<script>
  const buttons = document.querySelectorAll('.filter-btn');
  const items = document.querySelectorAll('.gal-item');
  buttons.forEach(btn => btn.addEventListener('click', () => {
    buttons.forEach(b => b.classList.remove('bg-brand-700','text-white'));
    buttons.forEach(b => b.classList.add('bg-slate-100'));
    btn.classList.add('bg-brand-700','text-white');
    btn.classList.remove('bg-slate-100');
    const f = btn.dataset.filter;
    items.forEach(el => {
      el.style.display = (f === 'all' || el.dataset.year === f) ? '' : 'none';
    });
  }));
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
