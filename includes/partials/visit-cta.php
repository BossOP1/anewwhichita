<?php /** @var array $site */ ?>
    <!-- ============ VISIT / FINAL CTA + QUICK INQUIRY FORM ============ -->
    <section id="visit" class="scroll-mt-24 px-3 pb-3 sm:px-4 sm:pb-4" aria-labelledby="visit-title">
        <div class="relative isolate overflow-hidden rounded-4xl">
            <img src="/assets/images/people/hillside-walk.jpg" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover object-[50%_55%]" loading="lazy">
            <div class="absolute inset-0 -z-10 bg-gradient-to-br from-[#16201A]/85 via-[#16201A]/65 to-[#16201A]/45"></div>
            <div class="mx-auto grid max-w-site items-center gap-10 px-5 py-14 sm:px-10 lg:grid-cols-12 lg:gap-12 lg:py-20">
                <div class="text-white lg:col-span-5">
                    <p class="eyebrow text-wheat reveal">Your next step in Wichita &amp; Kansas</p>
                    <h2 id="visit-title" class="reveal mt-5 font-serif text-4xl font-light leading-[1.06] tracking-tight sm:text-5xl">Your next step can be <em class="italic text-wheat">a small one.</em></h2>
                    <p class="reveal mt-6 max-w-lg text-lg leading-relaxed text-cream-100/90">Send a quick inquiry through our HIPAA-secure scheduler, request a callback right here, or call our East Wichita office at <?= e($site['phone']) ?>. We’ll take it from there, together.</p>
                    <div class="reveal mt-8 flex flex-col gap-3 sm:flex-row lg:flex-col xl:flex-row">
                        <a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="btn-light">Schedule an Appointment</a>
                        <a href="<?= e($site['phone_href']) ?>" class="btn-glass">Call <?= e($site['phone']) ?></a>
                    </div>
                    <p class="reveal mt-6 text-sm text-cream-100/75">
                        <?= e($site['street']) ?>, <?= e($site['city']) ?>, <?= e($site['region']) ?> <?= e($site['postal']) ?> · In-person &amp; Kansas telehealth
                    </p>
                </div>
                <div class="reveal lg:col-span-7" style="--d: 80ms">
                    <?php include __DIR__ . '/quick-inquiry.php'; ?>
                </div>
            </div>
        </div>
    </section>
