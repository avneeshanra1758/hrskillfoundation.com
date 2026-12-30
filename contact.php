<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';

$errors = [];
$success = false;
$prefill = [
    'name' => trim((string)($_POST['name'] ?? $_GET['name'] ?? '')),
    'phone' => trim((string)($_POST['phone'] ?? $_GET['phone'] ?? '')),
    'email' => trim((string)($_POST['email'] ?? $_GET['email'] ?? '')),
    'message' => trim((string)($_POST['message'] ?? $_GET['message'] ?? '')),
    'form_type' => trim((string)($_POST['form_type'] ?? 'contact')),
    'role' => trim((string)($_POST['role'] ?? '')),
];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $honeypot = trim((string)($_POST['website'] ?? ''));
    if ($honeypot !== '') {
        $success = true;
    } else {
        if ($prefill['name'] === '' || mb_strlen($prefill['name']) < 2) {
            $errors[] = 'Please enter your name.';
        }
        if ($prefill['phone'] === '' || !preg_match('/^[0-9+\-\s]{10,15}$/', $prefill['phone'])) {
            $errors[] = 'Please enter a valid mobile number.';
        }
        if ($prefill['email'] === '' || !filter_var($prefill['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if ($prefill['message'] === '' || mb_strlen($prefill['message']) < 10) {
            $errors[] = 'Please write a short message (at least 10 characters).';
        }
        if (!$errors) {
            $dir = APP_ROOT . '/data';
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $entry = [
                'time' => date('c'),
                'type' => $prefill['form_type'],
                'name' => $prefill['name'],
                'phone' => $prefill['phone'],
                'email' => $prefill['email'],
                'role' => $prefill['role'],
                'message' => $prefill['message'],
                'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
            ];
            file_put_contents($dir . '/inquiries.jsonl', json_encode($entry, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);
            $subject = 'Website enquiry — H R Skill Foundation';
            $body = "Name: {$prefill['name']}\nPhone: {$prefill['phone']}\nEmail: {$prefill['email']}\nType: {$prefill['form_type']}\nRole: {$prefill['role']}\n\n{$prefill['message']}\n";
            $headers = 'From: noreply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . "\r\nReply-To: {$prefill['email']}\r\n";
            @mail($ORG['email'], $subject, $body, $headers);
            $success = true;
            $prefill = ['name' => '', 'phone' => '', 'email' => '', 'message' => '', 'form_type' => 'contact', 'role' => ''];
        }
    }
}

page_init([
    'title' => 'Contact H R Skill Foundation | Jalpaiguri',
    'description' => 'Contact H R Skill Foundation. Registered office: Silpasamitipara, Jalpaiguri, West Bengal 735101. Phone 9735607793. Email hrskillfoundation@gmail.com.',
]);
require __DIR__ . '/includes/header.php';
render_page_hero('Contact', 'Let’s build futures together', 'Write to us for programmes, CSR partnerships, volunteering or careers.', 'assets/img/tourism-training.jpg');
?>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 grid lg:grid-cols-5 gap-12">
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl bg-brand-50 p-6">
                <h2 class="font-display text-xl text-brand-950 mb-3">Registered office</h2>
                <p class="text-slate-600 leading-relaxed"><?= e($ORG['address_full']) ?></p>
            </div>
            <div class="rounded-2xl border border-slate-100 p-6 space-y-3 text-sm">
                <p><span class="block text-slate-400 text-xs uppercase tracking-wider font-bold">Phone</span>
                    <a class="text-brand-800 font-semibold text-lg" href="tel:+91<?= e($ORG['phone']) ?>"><?= e($ORG['phone_display']) ?></a><br>
                    <a class="text-slate-600" href="tel:+91<?= e($ORG['phone_alt']) ?>"><?= e($ORG['phone_alt_display']) ?></a>
                </p>
                <p><span class="block text-slate-400 text-xs uppercase tracking-wider font-bold">Email</span>
                    <a class="text-brand-800 font-semibold" href="mailto:<?= e($ORG['email']) ?>"><?= e($ORG['email']) ?></a>
                </p>
                <p><span class="block text-slate-400 text-xs uppercase tracking-wider font-bold">WhatsApp</span>
                    <a class="text-brand-800 font-semibold" href="https://wa.me/<?= e($ORG['whatsapp']) ?>">Chat with us</a>
                </p>
            </div>
            <iframe title="Map of Jalpaiguri registered office" class="w-full h-56 rounded-2xl border-0" loading="lazy" src="https://www.google.com/maps?q=Silpasamitipara+Jalpaiguri+735101&output=embed"></iframe>
        </div>
        <div class="lg:col-span-3">
            <?php if ($success): ?>
            <div class="rounded-2xl bg-brand-50 border border-brand-200 p-6 mb-6 text-brand-900 font-medium">Thank you. Your message has been received. Our team will get back to you shortly.</div>
            <?php endif; ?>
            <?php if ($errors): ?>
            <div class="rounded-2xl bg-red-50 border border-red-200 p-6 mb-6 text-red-800 text-sm">
                <ul class="list-disc ml-5"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
            </div>
            <?php endif; ?>
            <form method="post" class="grid sm:grid-cols-2 gap-4 bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-soft">
                <input type="hidden" name="form_type" value="<?= e($prefill['form_type'] ?: 'contact') ?>">
                <p class="hidden" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off"></p>
                <h2 class="sm:col-span-2 font-display text-2xl text-brand-950">Send a message</h2>
                <label class="sm:col-span-2 text-sm font-medium">Name*
                    <input required name="name" value="<?= e($prefill['name']) ?>" class="mt-1 w-full border border-slate-200 rounded-lg px-4 py-3">
                </label>
                <label class="text-sm font-medium">Mobile No.*
                    <input required name="phone" value="<?= e($prefill['phone']) ?>" class="mt-1 w-full border border-slate-200 rounded-lg px-4 py-3">
                </label>
                <label class="text-sm font-medium">Email ID*
                    <input required type="email" name="email" value="<?= e($prefill['email']) ?>" class="mt-1 w-full border border-slate-200 rounded-lg px-4 py-3">
                </label>
                <label class="sm:col-span-2 text-sm font-medium">Message*
                    <textarea required name="message" rows="5" class="mt-1 w-full border border-slate-200 rounded-lg px-4 py-3"><?= e($prefill['message']) ?></textarea>
                </label>
                <button class="sm:col-span-2 bg-brand-700 hover:bg-brand-800 text-white font-semibold rounded-lg py-3.5">Submit</button>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
