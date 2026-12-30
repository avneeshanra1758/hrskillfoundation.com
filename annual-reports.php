<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';
page_init([
    'title' => 'Annual Reports | H R Skill Foundation',
    'description' => 'Download H R Skill Foundation annual reports for 2025 and 2026 covering skill development, education, healthcare, CSR and community programmes.',
]);
require __DIR__ . '/includes/header.php';
render_page_hero('About Us', 'Annual Reports', 'Published accounts of our work, programmes and organisational performance.', 'assets/img/thematic.jpg');
?>

<section class="py-16">
    <div class="max-w-5xl mx-auto px-4">
        <p class="text-slate-600 text-lg leading-relaxed mb-10">H R Skill Foundation publishes an annual report after each Annual General Meeting. Reports summarise programmes, governance, financial management and field activities. Download the latest editions below.</p>
        <div class="grid md:grid-cols-2 gap-8">
            <article class="rounded-3xl overflow-hidden border border-slate-100 shadow-soft">
                <img src="<?= asset('assets/img/hero-patriotism.jpg') ?>" alt="Cover visual from Annual Report 2026" class="h-48 w-full object-cover">
                <div class="p-7">
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-600">FY ending 31 March 2026</p>
                    <h2 class="font-display text-2xl text-brand-950 mt-1">Annual Report 2026</h2>
                    <p class="text-sm text-slate-600 mt-3">AGM held on 11 April 2026, chaired by <?= e($ORG['chairman']) ?>. Covers CSR women skilling, DLC training in Dibrugarh, Ministry of Tourism EduTech, AIDC EDP, SHG food processing, education, health, environment and patriotism programmes.</p>
                    <a href="<?= asset('assets/reports/annual-report-2026.pdf') ?>" class="inline-flex mt-5 bg-brand-700 text-white px-5 py-2.5 rounded-full text-sm font-semibold" download>Download PDF</a>
                </div>
            </article>
            <article class="rounded-3xl overflow-hidden border border-slate-100 shadow-soft">
                <img src="<?= asset('assets/img/education-children.jpg') ?>" alt="Cover visual from Annual Report 2025" class="h-48 w-full object-cover">
                <div class="p-7">
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-600">FY ending 31 March 2025</p>
                    <h2 class="font-display text-2xl text-brand-950 mt-1">Annual Report 2025</h2>
                    <p class="text-sm text-slate-600 mt-3">AGM held on 21 April 2025, chaired by <?= e($ORG['chairman']) ?>. Covers educational support, women empowerment, health camps, environment, skill training, elderly care, child welfare, road safety and community development.</p>
                    <a href="<?= asset('assets/reports/annual-report-2025.pdf') ?>" class="inline-flex mt-5 bg-brand-700 text-white px-5 py-2.5 rounded-full text-sm font-semibold" download>Download PDF</a>
                </div>
            </article>
        </div>
        <p class="mt-10 text-sm text-slate-500">Annual accounts are audited by a Chartered Accountant and published for stakeholders, reinforcing our commitment to accountability.</p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
