<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';
page_init([
    'title' => 'Vision & Mission | H R Skill Foundation',
    'description' => 'Vision, mission and organisational objectives of H R Skill Foundation — holistic development of rural and marginalized communities through skills, education and healthcare.',
]);
require __DIR__ . '/includes/header.php';
render_page_hero('About Us', 'Vision & Mission', 'Holistic development with no boundaries of caste, creed or religion.', 'assets/img/sapling.jpg');
?>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 grid lg:grid-cols-2 gap-8">
        <article class="rounded-3xl bg-brand-950 text-white p-10">
            <p class="uppercase tracking-[0.22em] text-xs font-bold text-brand-300 mb-4">Vision</p>
            <h2 class="font-display text-3xl mb-5">A more inclusive and prosperous future</h2>
            <p class="text-brand-50/90 leading-relaxed">To promote sustainable and holistic development by empowering rural communities, with a special focus on women and other marginalized groups that are often neglected — through quality education, healthcare, social welfare, skill development, environmental conservation and cultural values.</p>
        </article>
        <article class="rounded-3xl bg-brand-50 p-10">
            <p class="uppercase tracking-[0.22em] text-xs font-bold text-brand-600 mb-4">Mission</p>
            <h2 class="font-display text-3xl text-brand-950 mb-5">Unity, dignity and opportunity</h2>
            <p class="text-slate-600 leading-relaxed">Our core mission is to support the holistic development of marginalized communities, with no boundaries of caste, creed or religion. We believe in building unity and collaboration, where people come together, learn from one another and grow stronger as a community — gaining confidence, opportunities and dignity while contributing to social and economic progress.</p>
        </article>
    </div>
</section>

<section class="pb-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="font-display text-3xl text-brand-950 mb-8">Objectives of the organisation</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <?php foreach ([
                'Provide access to quality education, healthcare and social welfare tailored to rural and marginalized communities.',
                'Prioritise skill development training to improve employability and foster self-sufficiency.',
                'Promote environmental conservation and a strong sense of cultural values and traditions.',
                'Advance the all-round development and upliftment of disadvantaged sections of society.',
                'Build community-led development so local populations take charge of their own progress.',
                'Work without discrimination of caste, creed or religion, strengthening unity and collaboration.',
            ] as $i => $obj): ?>
            <div class="flex gap-4 items-start">
                <span class="h-10 w-10 rounded-full bg-brand-100 text-brand-800 grid place-items-center font-display font-semibold shrink-0"><?= $i + 1 ?></span>
                <p class="text-slate-600 pt-1"><?= e($obj) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="font-display text-3xl text-brand-950 mb-8">Core competencies</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php foreach ([
                'Socio-economic surveys and research',
                'Monitoring and evaluation studies',
                'Teaching, training and capacity building',
                'Planning and management support',
                'Systems methodology development',
                'Social reforms and advocacy',
                'Programme implementation',
                'Community liaison and partnerships',
            ] as $c): ?>
            <div class="bg-white rounded-xl p-5 border border-slate-100 text-sm font-medium text-brand-900"><?= e($c) ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
