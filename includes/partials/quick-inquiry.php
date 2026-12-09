<?php
/**
 * Reusable non-PHI quick appointment & callback inquiry form.
 * Included on every page (via visit-cta.php and standalone on Contact / Legal pages).
 *
 * @var array $site
 */
$form_uid = ($form_uid ?? 0) + 1;
$default_service = $inquiry_default_service ?? '';
?>
<div id="quick-inquiry" class="scroll-mt-28 rounded-4xl border border-cream-200 bg-white p-6 shadow-xl shadow-ink/5 sm:p-8">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="eyebrow text-ivy">Quick Callback &amp; Appointment Request</p>
            <h3 class="mt-2 font-serif text-2xl font-light leading-tight text-ink sm:text-3xl">Ask a question or request a call back.</h3>
        </div>
        <a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-full bg-leaf-soft px-3.5 py-1.5 text-xs font-semibold text-leaf-deep transition hover:bg-leaf hover:text-white">
            Secure Online Intake →
        </a>
    </div>
    <p class="mt-2 text-sm leading-relaxed text-ink-soft">Not sure which therapist, medication provider, or service fits? Leave your contact info below and our East Wichita front desk will call you at <?= e($site['phone']) ?>, or schedule directly through SimplePractice.</p>

    <form name="quick-inquiry" method="POST" action="/thank-you/" data-netlify="true" netlify-honeypot="bot-field" data-quick-inquiry class="mt-6 grid gap-4 sm:grid-cols-2" novalidate>
        <input type="hidden" name="form-name" value="quick-inquiry">
        <input type="hidden" name="page_path" value="<?= e($canonical_path ?? '/') ?>">
        <p class="hidden"><label>Leave blank: <input name="bot-field"></label></p>

        <div>
            <label for="qi-name-<?= $form_uid ?>" class="form-label">Your name <span class="text-clay">*</span></label>
            <input id="qi-name-<?= $form_uid ?>" name="name" type="text" required autocomplete="name" placeholder="First &amp; last name" class="form-input">
        </div>
        <div>
            <label for="qi-contact-<?= $form_uid ?>" class="form-label">Phone or email <span class="text-clay">*</span></label>
            <input id="qi-contact-<?= $form_uid ?>" name="contact" type="text" required placeholder="(316) 555-0199 or you@email.com" class="form-input">
        </div>
        <div>
            <label for="qi-service-<?= $form_uid ?>" class="form-label">What are you looking for?</label>
            <select id="qi-service-<?= $form_uid ?>" name="service" class="form-input">
                <option value="Not sure — help match me"<?= $default_service === '' ? ' selected' : '' ?>>Not sure — help match me</option>
                <?php foreach ([
                    'Talk Therapy (Individual, Couples, Family)',
                    'Medication Management (PMHNP)',
                    'TMS Therapy for Depression',
                    'ADHD Assessment (T.O.V.A.)',
                    'EMDR Trauma Therapy',
                    'Play Therapy (Children)',
                    'Insurance / KanCare Verification',
                ] as $opt): ?>
                    <option value="<?= e($opt) ?>"<?= $default_service === $opt ? ' selected' : '' ?>><?= e($opt) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="qi-format-<?= $form_uid ?>" class="form-label">Preferred format</label>
            <select id="qi-format-<?= $form_uid ?>" name="format" class="form-input">
                <option value="Either / Flexible">Either / Flexible</option>
                <option value="In-person (8080 E Central Ave, Wichita)">In-person (East Wichita)</option>
                <option value="Telehealth (Anywhere in Kansas)">Telehealth (Anywhere in Kansas)</option>
            </select>
        </div>
        <div class="sm:col-span-2">
            <label for="qi-note-<?= $form_uid ?>" class="form-label">Best time to call or brief question <span class="font-normal text-ink-mute">(optional)</span></label>
            <textarea id="qi-note-<?= $form_uid ?>" name="message" rows="2" class="form-input" placeholder="e.g., Afternoon callbacks work best, or checking BCBS / KanCare availability"></textarea>
        </div>
        <p class="text-[12px] leading-relaxed text-ink-mute sm:col-span-2">
            For your privacy, please do not enter sensitive medical history or protected health information (PHI) here. Use our <a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="font-semibold text-ink underline underline-offset-2">HIPAA-secure SimplePractice form</a> for clinical intake details.
        </p>
        <div class="flex flex-col gap-3 sm:col-span-2 sm:flex-row sm:items-center">
            <button type="submit" class="btn-primary">Request a Callback</button>
            <a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="btn-ghost">Schedule Online Now</a>
            <a href="<?= e($site['phone_href']) ?>" class="text-sm font-semibold text-ink underline underline-offset-4 hover:text-clay sm:ml-auto">Or call <?= e($site['phone']) ?></a>
        </div>
        <div class="hidden rounded-2xl border border-leaf/30 bg-leaf-soft/50 p-4 text-sm text-ink sm:col-span-2" data-qi-status role="status" aria-live="polite"></div>
    </form>
</div>
