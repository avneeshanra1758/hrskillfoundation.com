<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';
page_init([
    'title' => 'About H R Skill Foundation | Jalpaiguri, West Bengal',
    'description' => 'Learn about H R Skill Foundation — a community-led organisation working on skill development, education, healthcare and women empowerment from Silpasamitipara, Jalpaiguri.',
]);
require __DIR__ . '/includes/header.php';
render_page_hero('About Us', 'About the Foundation', 'A community-led organisation committed to holistic development of marginalized groups — without barriers of caste, creed or religion.', 'assets/img/community-learning.jpg');
?>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 grid lg:grid-cols-12 gap-12">
        <article class="lg:col-span-8 space-y-5 text-slate-600 leading-relaxed text-lg">
            <p><strong class="text-brand-900">H R Skill Foundation</strong> works to uplift marginalized communities by opening doors to education, livelihoods and employment. Over the years we have designed programmes that touch lives in meaningful ways — from literacy and health camps to vocational skilling and women-led enterprises.</p>
            <p>The Foundation is actively engaged across districts of <strong>West Bengal</strong> and implements field programmes in <strong>Assam</strong>, reaching economically weaker sections in both rural and urban areas. Success comes from community-led development: local people take charge of their progress, supported by networks of partner organisations, Panchayati Raj Institutions and community leaders.</p>
            <p>We promote sustainable, holistic development with a special focus on women and other groups that are often neglected. Initiatives provide access to quality education, healthcare and social welfare, alongside skill training that improves employability and self-sufficiency. We also promote environmental conservation and respect for cultural values and traditions.</p>
            <p>Technical management is supported by a Management Information System that keeps the board informed of financial transactions and programme implementation. Monthly meetings with project and office staff review progress; the board uses field feedback to guide strategy. Financial operations use Tally, project-wise books, nationalized-bank accounts and regular external audit.</p>
        </article>
        <aside class="lg:col-span-4 space-y-4">
            <div class="rounded-2xl bg-brand-50 p-6">
                <h2 class="font-display text-xl text-brand-900 mb-4">Registered office</h2>
                <p class="text-sm text-slate-600 leading-relaxed"><?= e($ORG['address_full']) ?></p>
                <p class="mt-4 text-sm"><a class="font-semibold text-brand-800" href="tel:+91<?= e($ORG['phone']) ?>"><?= e($ORG['phone_display']) ?></a></p>
                <p class="text-sm"><a class="text-brand-700" href="mailto:<?= e($ORG['email']) ?>"><?= e($ORG['email']) ?></a></p>
            </div>
            <img src="<?= asset('assets/img/tourism-students.jpg') ?>" alt="Trainees of H R Skill Foundation" class="rounded-2xl w-full h-52 object-cover">
        </aside>
    </div>
</section>

<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="font-display text-3xl text-brand-950 mb-8">Key focus areas</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php foreach ($FOCUS_AREAS as $f): ?>
            <div class="bg-white rounded-2xl p-6 border border-slate-100">
                <h3 class="font-semibold text-brand-900"><?= e($f['title']) ?></h3>
                <p class="text-sm text-slate-600 mt-2"><?= e($f['text']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="font-display text-3xl text-brand-950 mb-8">How we work</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="p-7 rounded-2xl border border-slate-100">
                <h3 class="font-display text-xl text-brand-900 mb-2">Technical management</h3>
                <p class="text-slate-600 text-sm leading-relaxed">MIS reporting, monthly project reviews, a clear reporting hierarchy and periodic board reviews based on field feedback.</p>
            </div>
            <div class="p-7 rounded-2xl border border-slate-100">
                <h3 class="font-display text-xl text-brand-900 mb-2">Financial management</h3>
                <p class="text-slate-600 text-sm leading-relaxed">Tally-based accounts, daily cashbooks and ledgers, project-wise books, nationalized-bank accounts and external audit.</p>
            </div>
            <div class="p-7 rounded-2xl border border-slate-100">
                <h3 class="font-display text-xl text-brand-900 mb-2">Rapport &amp; liaison</h3>
                <p class="text-slate-600 text-sm leading-relaxed">Active liaison with government departments, funding agencies, PRIs, CBOs, social activists and community leaders.</p>
            </div>
        </div>
        <div class="mt-10 flex flex-wrap gap-4">
            <a href="<?= url_for('vision-mission.php') ?>" class="text-brand-800 font-semibold hover:underline">Vision &amp; mission →</a>
            <a href="<?= url_for('leadership.php') ?>" class="text-brand-800 font-semibold hover:underline">Leadership →</a>
            <a href="<?= url_for('annual-reports.php') ?>" class="text-brand-800 font-semibold hover:underline">Annual reports →</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
