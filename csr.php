<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';
page_init([
    'title' => 'CSR Partnerships | H R Skill Foundation',
    'description' => 'Partner with H R Skill Foundation on CSR skill development, women empowerment, SHG livelihoods and district-level training programmes in West Bengal and Assam.',
]);
require __DIR__ . '/includes/header.php';
render_page_hero('CSR', 'Impacting lives with corporates and institutions', 'Convert CSR commitment into certified skills, livelihoods and measurable community outcomes.', 'assets/img/csr-women-2.jpg');
?>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 grid lg:grid-cols-2 gap-12 items-center">
        <div>
            <h2 class="font-display text-3xl text-brand-950 mb-4">A skilling partner built for CSR outcomes</h2>
            <p class="text-slate-600 leading-relaxed">H R Skill Foundation designs women-focused and youth-focused skill programmes that corporates, PSUs and industry foundations can fund with confidence. Training is practical, community-based and reported through our MIS and audited accounts.</p>
            <p class="mt-4 text-slate-600 leading-relaxed">The 2026 CSR Training for Women Empowerment &amp; Skill Development Programme — delivered at Jajikona, Assam — is a model of employment-oriented training for women from economically weaker communities: mentoring, awareness, career guidance and pathways to jobs, self-employment and entrepreneurship.</p>
            <ul class="mt-6 space-y-2 text-slate-700">
                <li class="flex gap-2"><span class="text-brand-600">●</span> Transparent procurement and project-wise books of account</li>
                <li class="flex gap-2"><span class="text-brand-600">●</span> External audit and published annual reports</li>
                <li class="flex gap-2"><span class="text-brand-600">●</span> Field photo documentation and location-tagged training</li>
                <li class="flex gap-2"><span class="text-brand-600">●</span> Liaison with government departments, PRIs and SHGs</li>
            </ul>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <img src="<?= asset('assets/img/csr-women-1.jpg') ?>" alt="CSR classroom training for women" class="rounded-2xl h-52 w-full object-cover">
            <img src="<?= asset('assets/img/csr-women-3.jpg') ?>" alt="Women trainees at CSR programme" class="rounded-2xl h-52 w-full object-cover mt-8">
            <img src="<?= asset('assets/img/women-edp.jpg') ?>" alt="Women EDP group photograph" class="rounded-2xl h-52 w-full object-cover">
            <img src="<?= asset('assets/img/food-processing-2.jpg') ?>" alt="Food processing livelihood training" class="rounded-2xl h-52 w-full object-cover mt-8">
        </div>
    </div>
</section>

<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="font-display text-3xl text-brand-950 mb-8">Programmes ready for CSR</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <?php foreach ([
                ['Women skill & CSR training', 'Job-ready and entrepreneurial skills for women from underserved communities.', 'women-empowerment.php'],
                ['SHG food processing EDP', 'Hands-on processing, hygiene, packaging, costing and marketing for SHG seed-capital beneficiaries.', 'skill-development.php'],
                ['DLC & digital literacy', 'District-level digital literacy training as delivered in Dibrugarh (Borbarua Block).', 'skill-development.php'],
                ['Tourism & hospitality EduTech', 'Ministry of Tourism aligned training in communication, customer service and digital learning.', 'skill-development.php'],
                ['Education support', 'Study materials, mentoring and student counselling for underprivileged children.', 'education.php'],
                ['Health & environment', 'Free health camps, tree plantation and community awareness campaigns.', 'healthcare.php'],
            ] as [$t,$d,$l]): ?>
            <a href="<?= url_for($l) ?>" class="bg-white rounded-2xl p-6 border border-slate-100 hover:shadow-soft transition">
                <h3 class="font-semibold text-brand-950 text-lg"><?= e($t) ?></h3>
                <p class="text-sm text-slate-600 mt-2"><?= e($d) ?></p>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="mt-12 rounded-3xl bg-brand-900 text-white p-8 sm:p-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="font-display text-3xl">Put your CSR budget where the outcome is measurable</h2>
                <p class="mt-2 text-brand-100/90">Tell us the district, the sector and the lives you want to change. We will design, train, document and report.</p>
            </div>
            <a href="<?= url_for('contact.php') ?>" class="shrink-0 bg-white text-brand-900 font-semibold px-6 py-3 rounded-full">Start a partnership</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
