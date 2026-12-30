<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';
page_init([
    'title' => 'Our Presence | H R Skill Foundation — West Bengal & Assam',
    'description' => 'H R Skill Foundation operates from Jalpaiguri, West Bengal, with field programmes across West Bengal districts and Assam including Dibrugarh, Jajikona, Teloibari and Dhemaji.',
]);
require __DIR__ . '/includes/header.php';
render_page_hero('Our Presence', 'Where we work', 'Registered in Jalpaiguri, active across West Bengal and Assam.', 'assets/img/dlc-training.jpg');
?>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 grid lg:grid-cols-2 gap-12 items-start">
        <div>
            <h2 class="font-display text-3xl text-brand-950 mb-4">Geographical area</h2>
            <p class="text-slate-600 leading-relaxed">H R Skill Foundation is actively engaged in several districts across West Bengal, implementing development programmes in skill-building, education, women empowerment and healthcare. Field activities also reach communities in Assam through DLC, EDP, CSR and livelihood training.</p>
            <div class="mt-8 grid sm:grid-cols-2 gap-4">
                <div class="rounded-2xl bg-brand-50 p-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-600">Registered office</p>
                    <p class="mt-2 font-semibold text-brand-950">Jalpaiguri, West Bengal</p>
                    <p class="text-sm text-slate-600 mt-2"><?= e($ORG['address_full']) ?></p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-600">Field footprint</p>
                    <p class="mt-2 font-semibold text-brand-950">West Bengal &amp; Assam</p>
                    <p class="text-sm text-slate-600 mt-2">Rural and urban economically weaker sections, SHGs, youth and women trainees.</p>
                </div>
            </div>
        </div>
        <div class="rounded-3xl overflow-hidden border border-slate-100">
            <iframe title="H R Skill Foundation registered office, Jalpaiguri" class="w-full h-[380px]" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=Silpasamitipara+Jalpaiguri+West+Bengal+735101&output=embed"></iframe>
        </div>
    </div>
</section>

<section class="pb-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="font-display text-3xl text-brand-950 mb-8">Recent training locations</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php
            $locs = [
                ['Jalpaiguri, West Bengal', 'Registered office and core community programmes in education, health and livelihoods.', 'assets/img/community-learning.jpg'],
                ['Jajikona, Assam', 'CSR training for women empowerment and skill development (February 2026).', 'assets/img/csr-women-1.jpg'],
                ['Bor Baruah, Dibrugarh, Assam', 'District DLC training programme — practical learning for beneficiaries.', 'assets/img/dlc-training.jpg'],
                ['Teloibari Nepali, Assam', 'AIDC EDP & DLC training for women — skill and economic empowerment.', 'assets/img/women-edp.jpg'],
                ['Dhemaji, Assam', 'Food processing EDP for seed-capital SHG beneficiaries.', 'assets/img/food-processing-1.jpg'],
                ['Tourism & hospitality centres', 'Ministry of Tourism EduTech training and skill development for youth.', 'assets/img/tourism-students.jpg'],
            ];
            foreach ($locs as [$t,$d,$img]): ?>
            <article class="rounded-2xl overflow-hidden border border-slate-100">
                <img src="<?= asset($img) ?>" alt="<?= e($t) ?>" class="h-44 w-full object-cover">
                <div class="p-5">
                    <h3 class="font-semibold text-brand-950"><?= e($t) ?></h3>
                    <p class="text-sm text-slate-600 mt-2"><?= e($d) ?></p>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
