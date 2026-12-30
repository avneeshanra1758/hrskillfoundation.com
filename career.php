<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';
page_init([
    'title' => 'Careers | H R Skill Foundation',
    'description' => 'Work with H R Skill Foundation in Jalpaiguri. Join our team for skill training, community mobilisation, programme management and field implementation.',
]);
require __DIR__ . '/includes/header.php';
render_page_hero('Career', 'Build a career in community impact', 'Trainers, mobilisers and programme staff who believe skills change lives.', 'assets/img/skill-training.jpg');
?>

<section class="py-16">
    <div class="max-w-5xl mx-auto px-4">
        <p class="text-lg text-slate-600 leading-relaxed">H R Skill Foundation operates under a comprehensive Human Resource manual covering recruitment, job responsibilities, remuneration, leave, statutory compliance, skill development and exit processes. We look for people who can work with dignity alongside rural communities, women SHGs and youth trainees.</p>

        <div class="mt-10 rounded-2xl border border-dashed border-brand-200 bg-brand-50 p-8 text-center">
            <h2 class="font-display text-2xl text-brand-950">No open vacancies listed right now</h2>
            <p class="mt-3 text-slate-600">Share your CV for future trainer, field coordinator, accounts and programme roles. We will contact you when a suitable opening arises.</p>
        </div>

        <form action="<?= url_for('contact.php') ?>" method="post" class="mt-12 grid sm:grid-cols-2 gap-4 bg-white border border-slate-100 rounded-3xl p-8">
            <input type="hidden" name="form_type" value="career">
            <h2 class="sm:col-span-2 font-display text-2xl text-brand-950 mb-2">Submit your profile</h2>
            <input required name="name" placeholder="Full name*" class="border border-slate-200 rounded-lg px-4 py-3">
            <input required name="phone" placeholder="Mobile*" class="border border-slate-200 rounded-lg px-4 py-3">
            <input required type="email" name="email" placeholder="Email*" class="border border-slate-200 rounded-lg px-4 py-3">
            <input name="role" placeholder="Role of interest (Trainer / Field / Accounts)" class="border border-slate-200 rounded-lg px-4 py-3">
            <textarea required name="message" rows="4" placeholder="Brief profile and experience*" class="sm:col-span-2 border border-slate-200 rounded-lg px-4 py-3"></textarea>
            <button class="sm:col-span-2 bg-brand-700 text-white font-semibold rounded-lg py-3">Send application</button>
        </form>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
