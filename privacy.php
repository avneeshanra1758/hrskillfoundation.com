<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';
page_init([
    'title' => 'Privacy Policy | H R Skill Foundation',
    'description' => 'Privacy policy of H R Skill Foundation describing how contact and enquiry information is used.',
]);
require __DIR__ . '/includes/header.php';
render_page_hero('Legal', 'Privacy Policy', 'How we handle information shared through this website.', 'assets/img/policies.jpg');
?>

<section class="py-16">
    <div class="max-w-3xl mx-auto px-4 space-y-5 text-slate-600 leading-relaxed">
        <p>H R Skill Foundation, Silpasamitipara, Dist. Jalpaiguri, West Bengal 735101, respects the privacy of visitors and partners.</p>
        <h2 class="font-display text-2xl text-brand-950 pt-4">Information we collect</h2>
        <p>When you submit a contact, partnership or career form, we collect your name, phone number, email address and message so that we can respond to your enquiry.</p>
        <h2 class="font-display text-2xl text-brand-950 pt-4">How we use it</h2>
        <p>Information is used only to reply to you, to process programme or CSR discussions, and to maintain a record of enquiries. We do not sell personal data.</p>
        <h2 class="font-display text-2xl text-brand-950 pt-4">Contact</h2>
        <p>For any privacy request, email <a class="text-brand-700" href="mailto:<?= e($ORG['email']) ?>"><?= e($ORG['email']) ?></a> or call <?= e($ORG['phone_display']) ?>.</p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
