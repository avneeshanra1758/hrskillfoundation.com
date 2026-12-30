<?php
http_response_code(404);
require_once __DIR__ . '/includes/helpers.php';
page_init([
    'title' => 'Page not found | H R Skill Foundation',
    'description' => 'The page you requested could not be found on the H R Skill Foundation website.',
]);
require __DIR__ . '/includes/header.php';
?>
<section class="py-24 text-center max-w-xl mx-auto px-4">
    <p class="text-brand-600 font-bold tracking-widest text-sm">404</p>
    <h1 class="font-display text-4xl text-brand-950 mt-2">Page not found</h1>
    <p class="mt-4 text-slate-600">The page you are looking for may have moved. Please return home or browse our programmes.</p>
    <a href="<?= url_for() ?>" class="inline-flex mt-8 bg-brand-700 text-white px-6 py-3 rounded-full font-semibold">Back to home</a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
