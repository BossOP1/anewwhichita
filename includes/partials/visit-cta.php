<?php /** @var array $site */ ?>
    <!-- ============ VISIT / FINAL CTA ============ -->
    <section id="visit" class="scroll-mt-24 px-3 pb-3 sm:px-4 sm:pb-4" aria-labelledby="visit-title">
        <div class="relative isolate overflow-hidden rounded-4xl">
            <img src="/assets/images/people/hillside-walk.jpg" alt="Person walking along a hillside trail" class="absolute inset-0 -z-10 h-full w-full object-cover object-[50%_55%]" loading="lazy">
            <div class="absolute inset-0 -z-10 bg-gradient-to-br from-[#16201A]/80 via-[#16201A]/55 to-[#16201A]/30"></div>
            <div class="mx-auto max-w-site px-5 py-14 sm:px-10 lg:py-20">
                <div class="max-w-2xl text-white">
                    <p class="eyebrow text-wheat reveal">Your next step at ANew Wichita</p>
                    <h2 id="visit-title" class="reveal mt-5 font-serif text-5xl font-light leading-[1.04] tracking-tight sm:text-6xl">Your next step can be <em class="italic text-wheat">a small one.</em></h2>
                    <p class="reveal mt-6 max-w-lg text-lg leading-relaxed text-cream-100/90">Send a quick inquiry through our HIPAA-secure SimplePractice scheduling form, call our East Wichita office, or view directions. We’ll take it from there, together.</p>
                    <div class="reveal mt-9 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                        <a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="btn-light">Schedule an Appointment</a>
                        <a href="<?= e($site['phone_href']) ?>" class="btn-glass">Call <?= e($site['phone']) ?></a>
                        <a href="/contact-us/" class="btn-glass">Contact &amp; Directions</a>
                    </div>
                    <p class="reveal mt-6 text-sm text-cream-100/75">
                        <?= e($site['street']) ?>, <?= e($site['city']) ?>, <?= e($site['region']) ?> <?= e($site['postal']) ?> · In-person &amp; Kansas telehealth
                    </p>
                </div>
            </div>
        </div>
    </section>
