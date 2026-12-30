<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';
page_init([
    'title' => 'H R Skill Foundation | Skill Development & Community Empowerment, Jalpaiguri',
    'description' => 'H R Skill Foundation uplifts marginalized communities through skill development, education, healthcare, women empowerment and livelihoods across West Bengal and Assam. Registered office: Silpasamitipara, Jalpaiguri – 735101.',
    'canonical' => url_for(),
    'image' => asset('assets/img/hero-patriotism.jpg'),
]);
require __DIR__ . '/includes/header.php';
?>

<section class="relative min-h-[88vh] flex items-center overflow-hidden bg-brand-950">
    <div class="absolute inset-0">
        <img src="<?= asset('assets/img/hero-patriotism.jpg') ?>" alt="Children celebrating national pride at a H R Skill Foundation community programme" class="w-full h-full object-cover opacity-50">
        <div class="absolute inset-0 bg-gradient-to-r from-brand-950 via-brand-950/80 to-transparent"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 py-24 w-full">
        <p class="inline-flex items-center gap-2 text-brand-200 text-xs font-bold uppercase tracking-[0.28em] mb-5">
            <span class="h-px w-8 bg-gold"></span> Contributing to nation building
        </p>
        <h1 class="font-display text-white text-4xl sm:text-6xl lg:text-7xl font-semibold max-w-3xl leading-[1.08]">
            Skills, dignity and opportunity for every community
        </h1>
        <p class="mt-6 text-lg sm:text-xl text-brand-50/90 max-w-2xl leading-relaxed">
            H R Skill Foundation opens doors to education, livelihoods and employment — with a special focus on women, youth and marginalized families in West Bengal and Assam.
        </p>
        <div class="mt-9 flex flex-wrap gap-4">
            <a href="<?= url_for('programs.php') ?>" class="bg-brand-500 hover:bg-brand-400 text-brand-950 font-bold px-7 py-3.5 rounded-full transition">Explore our work</a>
            <a href="<?= url_for('csr.php') ?>" class="border border-white/40 hover:bg-white/10 text-white font-semibold px-7 py-3.5 rounded-full transition">Partner for CSR</a>
        </div>
    </div>
</section>

<section class="relative -mt-12 z-10">
    <div class="max-w-7xl mx-auto px-4 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <?php
        $stats = [
            ['k' => '16+', 'l' => 'Thematic areas of work'],
            ['k' => '2', 'l' => 'States — West Bengal & Assam'],
            ['k' => 'FY 25–26', 'l' => 'Latest annual report published'],
            ['k' => '100%', 'l' => 'Audited, transparent accounts'],
        ];
        foreach ($stats as $s): ?>
        <div class="bg-white rounded-2xl shadow-soft p-6 border border-slate-100">
            <p class="font-display text-3xl text-brand-800 font-semibold"><?= e($s['k']) ?></p>
            <p class="text-sm text-slate-500 mt-1"><?= e($s['l']) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 grid lg:grid-cols-2 gap-14 items-center">
        <div class="relative">
            <img src="<?= asset('assets/img/education-children.jpg') ?>" alt="Children learning during an educational support programme" class="rounded-3xl shadow-2xl w-full h-[420px] object-cover">
            <img src="<?= asset('assets/img/csr-women-1.jpg') ?>" alt="Women participating in CSR skill training" class="hidden md:block absolute -bottom-8 -right-6 w-52 h-40 object-cover rounded-2xl border-4 border-white shadow-xl">
        </div>
        <div>
            <p class="uppercase tracking-[0.22em] text-xs font-bold text-brand-600 mb-3">About the Foundation</p>
            <h2 class="font-display text-4xl text-brand-950 font-semibold leading-tight">Uplifting communities through skills, care and livelihoods</h2>
            <p class="mt-5 text-slate-600 leading-relaxed">
                At H R Skill Foundation our mission is to uplift marginalized communities by opening doors to education, livelihoods and employment. We design programmes that touch lives in meaningful ways — from classroom mentoring and health camps to vocational training and women-led enterprises.
            </p>
            <p class="mt-4 text-slate-600 leading-relaxed">
                Work is community-led. We maintain close coordination with Panchayati Raj Institutions, community-based organisations and local leaders, and we keep accounts audited and transparent.
            </p>
            <a href="<?= url_for('about.php') ?>" class="inline-flex mt-7 text-brand-800 font-semibold hover:underline">Read our story →</a>
        </div>
    </div>
</section>

<section class="py-16 bg-brand-950 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="md:flex items-end justify-between gap-8 mb-10">
            <div>
                <p class="uppercase tracking-[0.22em] text-xs font-bold text-brand-300 mb-3">Thematic areas</p>
                <h2 class="font-display text-4xl font-semibold">Where we create impact</h2>
            </div>
            <a href="<?= url_for('programs.php') ?>" class="text-brand-200 hover:text-white font-semibold">View all programmes →</a>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php
            $cards = [
                ['skill-development.php', 'Skill Development', 'Hands-on vocational, digital and enterprise training for job-ready youth and women.', 'assets/img/skill-training.jpg'],
                ['women-empowerment.php', 'Women Empowerment', 'CSR skilling, SHG enterprises and confidence-building for financial independence.', 'assets/img/women-sewing.jpg'],
                ['education.php', 'Education & Literacy', 'Study support, mentoring and career guidance for underprivileged children.', 'assets/img/school-girls.jpg'],
                ['healthcare.php', 'Healthcare', 'Free health camps, medicines and preventive-care awareness in the community.', 'assets/img/health-camp.jpg'],
                ['environment.php', 'Environment', 'Tree plantation, cleanliness drives and eco-awareness with schools and youth.', 'assets/img/tree-plantation.jpg'],
                ['community-development.php', 'Community Development', 'Grassroots programmes that combine livelihoods, health, education and local leadership.', 'assets/img/community-learning.jpg'],
            ];
            foreach ($cards as [$href, $title, $text, $img]): ?>
            <a href="<?= url_for($href) ?>" class="group relative rounded-2xl overflow-hidden min-h-[260px] block">
                <img src="<?= asset($img) ?>" alt="<?= e($title) ?>" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-brand-950 via-brand-950/40 to-transparent"></div>
                <div class="relative h-full flex flex-col justify-end p-6">
                    <h3 class="font-display text-2xl"><?= e($title) ?></h3>
                    <p class="text-sm text-brand-100/90 mt-2"><?= e($text) ?></p>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-20">
    <div class="max-w-7xl mx-auto px-4">
        <p class="uppercase tracking-[0.22em] text-xs font-bold text-brand-600 mb-3">Core philosophy</p>
        <h2 class="font-display text-4xl text-brand-950 font-semibold mb-10">“Skills are the true currency of employability”</h2>
        <div class="grid md:grid-cols-4 gap-6">
            <?php
            $philo = [
                ['Practical First', 'Hands-on vocational training over purely theoretical learning.'],
                ['Community-Led', 'Local institutions and people take charge of their own progress.'],
                ['Industry-Ready', 'Curriculum and workshops aligned with real livelihood markets.'],
                ['Transparent', 'Computerised accounts, external audit and published annual reports.'],
            ];
            foreach ($philo as $i => [$t, $d]): ?>
            <div class="p-6 rounded-2xl border border-slate-100 hover:border-brand-200 hover:shadow-soft transition">
                <span class="text-brand-400 font-display text-3xl">0<?= $i + 1 ?></span>
                <h3 class="mt-3 font-semibold text-brand-950 text-lg"><?= e($t) ?></h3>
                <p class="mt-2 text-sm text-slate-600"><?= e($d) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 grid lg:grid-cols-2 gap-12 items-center">
        <div>
            <p class="uppercase tracking-[0.22em] text-xs font-bold text-brand-600 mb-3">Chairman’s message</p>
            <blockquote class="font-display text-2xl sm:text-3xl text-brand-950 leading-snug">
                “Our mission has always been to uplift marginalized communities by opening doors to education, livelihoods and employment — so every individual has the chance to learn, grow and thrive.”
            </blockquote>
            <p class="mt-6 font-semibold text-brand-800"><?= e($ORG['chairman']) ?></p>
            <p class="text-sm text-slate-500">Chairman, H R Skill Foundation</p>
            <a href="<?= url_for('leadership.php') ?>" class="inline-flex mt-6 text-sm font-semibold text-brand-700 hover:underline">Meet our leadership →</a>
        </div>
        <div class="rounded-3xl bg-brand-900 text-white p-8 sm:p-10">
            <h3 class="font-display text-2xl mb-4">Annual General Meeting</h3>
            <p class="text-brand-100/90 leading-relaxed">The AGM on 11 April 2026, chaired by <?= e($ORG['chairman']) ?>, reviewed the Foundation’s work for the financial year ending 31 March 2026 — continuing a tradition of open reporting to members, guests and staff.</p>
            <a href="<?= url_for('annual-reports.php') ?>" class="inline-flex mt-6 bg-white text-brand-900 font-semibold px-5 py-2.5 rounded-full text-sm">Download annual reports</a>
        </div>
    </div>
</section>

<section class="py-20">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-end justify-between mb-8">
            <div>
                <p class="uppercase tracking-[0.22em] text-xs font-bold text-brand-600 mb-3">Gallery</p>
                <h2 class="font-display text-4xl text-brand-950 font-semibold">Real work. Real communities.</h2>
            </div>
            <a href="<?= url_for('gallery.php') ?>" class="hidden sm:inline font-semibold text-brand-700">Open gallery →</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <?php
            $g = ['assets/img/csr-women-2.jpg','assets/img/dlc-training.jpg','assets/img/tourism-students.jpg','assets/img/food-processing-1.jpg','assets/img/happy-children.jpg','assets/img/plantation-women.jpg','assets/img/health-camp.jpg','assets/img/women-edp.jpg'];
            foreach ($g as $img): ?>
            <img src="<?= asset($img) ?>" alt="H R Skill Foundation field activity" class="h-40 sm:h-48 w-full object-cover rounded-xl">
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="pb-20">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-3 gap-6">
        <div class="md:col-span-3 mb-2">
            <h2 class="font-display text-3xl text-brand-950 font-semibold">Our focus</h2>
        </div>
        <?php
        $focus = [
            ['Skill Development', 'Industry-relevant training, digital literacy and certifications that bridge education and employability.', 'skill-development.php'],
            ['Job & Livelihood Opportunity', 'We connect skilled people with work, self-employment and SHG enterprise pathways.', 'women-empowerment.php'],
            ['Women Empowerment', 'Capacity building, mentorship and market-linked skills for financial independence.', 'women-empowerment.php'],
        ];
        foreach ($focus as [$t,$d,$l]): ?>
        <a href="<?= url_for($l) ?>" class="rounded-2xl border border-slate-100 p-8 hover:shadow-soft hover:border-brand-200 transition block">
            <h3 class="font-display text-2xl text-brand-900"><?= e($t) ?></h3>
            <p class="mt-3 text-slate-600"><?= e($d) ?></p>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
