<?php global $ORG, $PAGE; ?>
    </main>

    <section class="relative overflow-hidden bg-brand-900 text-white">
        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_20%_20%,#14b8a6,transparent_40%),radial-gradient(circle_at_80%_80%,#c9a227,transparent_35%)]"></div>
        <div class="relative max-w-7xl mx-auto px-4 py-14 sm:py-16 grid lg:grid-cols-2 gap-10 items-center">
            <div>
                <p class="uppercase tracking-[0.25em] text-brand-200 text-xs font-bold mb-3">Let's build futures together</p>
                <h2 class="font-display text-3xl sm:text-4xl font-semibold leading-tight">Join us in creating pathways to education, skills and sustainable livelihoods.</h2>
                <p class="mt-4 text-brand-100/90 max-w-xl">Partner with H R Skill Foundation for CSR, government programmes or community initiatives across West Bengal and Assam.</p>
            </div>
            <form action="<?= url_for('contact.php') ?>" method="post" class="bg-white text-slate-800 rounded-2xl p-6 shadow-2xl grid sm:grid-cols-2 gap-3">
                <input type="hidden" name="form_type" value="partner">
                <input required name="name" placeholder="Your name*" class="sm:col-span-2 border border-slate-200 rounded-lg px-4 py-3 text-sm">
                <input required name="phone" placeholder="Mobile number*" class="border border-slate-200 rounded-lg px-4 py-3 text-sm">
                <input required type="email" name="email" placeholder="Email ID*" class="border border-slate-200 rounded-lg px-4 py-3 text-sm">
                <textarea name="message" rows="3" placeholder="How would you like to collaborate?*" class="sm:col-span-2 border border-slate-200 rounded-lg px-4 py-3 text-sm"></textarea>
                <button class="sm:col-span-2 bg-brand-700 hover:bg-brand-800 text-white font-semibold rounded-lg py-3 transition">Send enquiry</button>
            </form>
        </div>
    </section>

    <footer class="bg-slate-950 text-slate-300">
        <div class="max-w-7xl mx-auto px-4 py-14 grid md:grid-cols-2 lg:grid-cols-4 gap-10">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="h-11 w-11 rounded-xl bg-brand-600 text-white grid place-items-center font-display font-bold">HR</span>
                    <span class="font-display text-white text-lg">H R Skill Foundation</span>
                </div>
                <p class="text-sm leading-relaxed text-slate-400">Working toward a more equitable India through education, skills development and community-led growth from Jalpaiguri, West Bengal.</p>
                <div class="mt-5 flex gap-3">
                    <a href="https://wa.me/<?= e($ORG['whatsapp']) ?>" class="h-10 w-10 rounded-full bg-white/10 grid place-items-center hover:bg-brand-600 text-white" aria-label="WhatsApp">WA</a>
                    <a href="mailto:<?= e($ORG['email']) ?>" class="h-10 w-10 rounded-full bg-white/10 grid place-items-center hover:bg-brand-600 text-white" aria-label="Email">@</a>
                    <a href="tel:+91<?= e($ORG['phone']) ?>" class="h-10 w-10 rounded-full bg-white/10 grid place-items-center hover:bg-brand-600 text-white" aria-label="Call">☎</a>
                </div>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-4">About</h3>
                <ul class="space-y-2 text-sm">
                    <li><a class="hover:text-white" href="<?= url_for('about.php') ?>">About Foundation</a></li>
                    <li><a class="hover:text-white" href="<?= url_for('leadership.php') ?>">Leadership</a></li>
                    <li><a class="hover:text-white" href="<?= url_for('vision-mission.php') ?>">Vision &amp; Mission</a></li>
                    <li><a class="hover:text-white" href="<?= url_for('annual-reports.php') ?>">Annual Reports</a></li>
                    <li><a class="hover:text-white" href="<?= url_for('presence.php') ?>">Our Presence</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-4">Our Work</h3>
                <ul class="space-y-2 text-sm">
                    <li><a class="hover:text-white" href="<?= url_for('skill-development.php') ?>">Skill Development</a></li>
                    <li><a class="hover:text-white" href="<?= url_for('women-empowerment.php') ?>">Women Empowerment</a></li>
                    <li><a class="hover:text-white" href="<?= url_for('education.php') ?>">Education</a></li>
                    <li><a class="hover:text-white" href="<?= url_for('csr.php') ?>">CSR Partnerships</a></li>
                    <li><a class="hover:text-white" href="<?= url_for('career.php') ?>">Careers</a></li>
                    <li><a class="hover:text-white" href="<?= url_for('notices.php') ?>">Notices</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-4">Registered Office</h3>
                <address class="not-italic text-sm leading-relaxed text-slate-400">
                    <?= e($ORG['address_full']) ?>
                </address>
                <p class="mt-4 text-sm">
                    <a class="text-white hover:text-brand-300" href="tel:+91<?= e($ORG['phone']) ?>"><?= e($ORG['phone_display']) ?></a><br>
                    <span class="text-slate-500">Alt: <?= e($ORG['phone_alt_display']) ?></span><br>
                    <a class="text-brand-300 hover:text-white" href="mailto:<?= e($ORG['email']) ?>"><?= e($ORG['email']) ?></a>
                </p>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 py-5 flex flex-col sm:flex-row gap-3 justify-between text-xs text-slate-500">
                <p>© <?= date('Y') ?> H R Skill Foundation. All rights reserved.</p>
                <p class="flex gap-4">
                    <a href="<?= url_for('privacy.php') ?>" class="hover:text-white">Privacy Policy</a>
                    <a href="<?= url_for('contact.php') ?>" class="hover:text-white">Contact</a>
                </p>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/<?= e($ORG['whatsapp']) ?>?text=Hello%20H%20R%20Skill%20Foundation" target="_blank" rel="noopener" class="fixed bottom-5 right-5 z-40 h-14 w-14 rounded-full bg-[#25D366] text-white grid place-items-center shadow-lg hover:scale-105 transition" aria-label="Chat on WhatsApp">
        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.86 11.86 0 0012.04 0C5.5 0 .16 5.34.16 11.88c0 2.09.55 4.13 1.6 5.93L0 24l6.35-1.66a11.86 11.86 0 005.68 1.45h.01c6.54 0 11.88-5.34 11.88-11.88 0-3.17-1.24-6.16-3.4-8.43zM12.04 21.6h-.01a9.7 9.7 0 01-4.94-1.35l-.35-.21-3.77.99 1.01-3.67-.23-.38a9.72 9.72 0 01-1.5-5.2c0-5.37 4.37-9.74 9.75-9.74 2.6 0 5.05 1.01 6.89 2.85a9.68 9.68 0 012.85 6.89c0 5.38-4.38 9.75-9.75 9.75zm5.34-7.29c-.29-.15-1.72-.85-1.99-.95-.27-.1-.46-.15-.66.15-.19.29-.76.95-.93 1.14-.17.2-.34.22-.63.07-.29-.15-1.22-.45-2.33-1.44-.86-.77-1.44-1.72-1.61-2.01-.17-.29-.02-.45.13-.6.13-.13.29-.34.44-.51.15-.17.19-.29.29-.49.1-.19.05-.37-.02-.52-.08-.15-.66-1.59-.9-2.18-.24-.58-.48-.5-.66-.51h-.56c-.19 0-.5.07-.76.37-.26.29-1 1-1 2.43s1.03 2.82 1.17 3.02c.15.19 2.03 3.1 4.92 4.35.69.3 1.22.47 1.64.6.69.22 1.31.19 1.8.12.55-.08 1.72-.7 1.96-1.38.24-.68.24-1.26.17-1.38-.07-.12-.26-.19-.55-.34z"/></svg>
    </a>

    <script>
      document.getElementById('menuBtn')?.addEventListener('click', () => {
        document.getElementById('mobileMenu').classList.toggle('hidden');
      });
    </script>
</body>
</html>
