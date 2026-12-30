<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';
page_init([
    'title' => 'Leadership | H R Skill Foundation',
    'description' => 'Meet the leadership of H R Skill Foundation. Chairman Hariom Prasad leads the organisation’s community, skill and livelihood programmes from Jalpaiguri, West Bengal.',
]);
require __DIR__ . '/includes/header.php';
render_page_hero('About Us', 'Our Leadership', 'Guided by service, transparency and a skills-first approach to community development.', 'assets/img/csr-women-1.jpg');
?>

<section class="py-16">
    <div class="max-w-5xl mx-auto px-4">
        <article class="bg-white rounded-3xl border border-slate-100 shadow-soft overflow-hidden grid md:grid-cols-5">
            <div class="md:col-span-2 bg-brand-900 text-white p-10 flex flex-col justify-end min-h-[320px]">
                <p class="text-brand-200 text-xs font-bold uppercase tracking-[0.2em] mb-3">Chairman</p>
                <h2 class="font-display text-4xl"><?= e($ORG['chairman']) ?></h2>
                <p class="mt-2 text-brand-100">Chairman, H R Skill Foundation</p>
            </div>
            <div class="md:col-span-3 p-8 sm:p-10">
                <p class="text-slate-600 leading-relaxed">The Annual General Meetings of H R Skill Foundation are chaired by <strong><?= e($ORG['chairman']) ?></strong>. Following a welcome by the Chair, a clear review is shared of the society’s work and achievements for the financial year — most recently the year ending 31 March 2026 (AGM held on 11 April 2026) and previously the year ending 31 March 2025 (AGM held on 21 April 2025).</p>
                <p class="mt-4 text-slate-600 leading-relaxed">Under this leadership the Foundation remains focused on education, healthcare, livelihoods, entrepreneurship, employment creation, environment, agriculture, women and youth development, and rural infrastructure — so every individual has the chance to learn, grow and thrive.</p>
                <blockquote class="mt-6 border-l-4 border-brand-600 pl-4 italic text-brand-900">“We remain deeply committed to creating a society where every individual has the chance to learn, grow and thrive.”</blockquote>
            </div>
        </article>

        <div class="mt-12 grid md:grid-cols-2 gap-6">
            <div class="rounded-2xl bg-slate-50 p-8">
                <h3 class="font-display text-2xl text-brand-900 mb-3">Governance</h3>
                <p class="text-slate-600 text-sm leading-relaxed">The board is kept informed through the organisation’s MIS. Monthly meetings with project and office staff review progress. Periodic board reviews use comprehensive field feedback to offer strategic guidance and keep programmes aligned with the mission.</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-8">
                <h3 class="font-display text-2xl text-brand-900 mb-3">Policies that guide us</h3>
                <p class="text-slate-600 text-sm leading-relaxed">A comprehensive HR manual, a transparent procurement policy (quotations, tenders and comparative analysis) and a prudent financial policy (Tally, nationalized banks, CA audit and published accounts) protect people and resources.</p>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
