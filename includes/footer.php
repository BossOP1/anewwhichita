<?php /** @var array $site @var array $services @var array $conditions */
$address_full = $site['street'] . ', ' . $site['city'] . ', ' . $site['region'] . ' ' . $site['postal'];
$map_embed    = 'https://maps.google.com/maps?q=' . rawurlencode('ANew Wichita, ' . $address_full) . '&z=15&output=embed';
?>
<footer class="bg-prairie-deep pb-28 pt-16 text-cream-200 sm:pb-12">
    <div class="mx-auto max-w-site px-5 sm:px-8">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <img src="/assets/images/brand/logo-white.png" alt="ANew Wichita" class="h-20 w-auto" loading="lazy">
                <p class="mt-5 max-w-sm font-serif text-xl italic leading-snug text-cream-100">“<?= e($site['tagline']) ?>.”</p>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-cream-200/80">Full-service mental health care for children, adolescents and adults in Wichita, Kansas.</p>
                <div class="mt-6 flex gap-3">
                    <a href="<?= e($site['facebook']) ?>" target="_blank" rel="noopener" class="social" aria-label="ANew on Facebook">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-7.5h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.8 1.4-3.8 3.9v2.3H8v3h2.5V21h3Z"/></svg>
                    </a>
                    <a href="<?= e($site['instagram']) ?>" target="_blank" rel="noopener" class="social" aria-label="ANew on Instagram">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="3.8"/><circle cx="17.3" cy="6.7" r=".6" fill="currentColor"/></svg>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-8 text-sm sm:grid-cols-4 lg:col-span-8">
                <div>
                    <h3 class="footer-h">Services</h3>
                    <ul class="footer-list">
                        <?php foreach ($services as $service): ?>
                            <li><a href="<?= e($service['url']) ?>"><?= e($service['name']) ?></a></li>
                        <?php endforeach; ?>
                        <li><a href="/couples-therapy-wichita-ks/">Couples Therapy</a></li>
                        <li><a href="/family-therapy-wichita-ks/">Family Therapy</a></li>
                        <li><a href="/telehealth-therapy-kansas/">Kansas Telehealth</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="footer-h">Specialties</h3>
                    <ul class="footer-list">
                        <?php foreach (array_slice($conditions, 0, 5, true) as $slug => $condition): ?>
                            <li><a href="/conditions/<?= e($slug) ?>/"><?= e($condition['name']) ?></a></li>
                        <?php endforeach; ?>
                        <li><a href="/christian-counseling-wichita-ks/">Christian Counseling</a></li>
                        <li><a href="/veterans-military-mental-health-wichita-ks/">Veterans &amp; Military</a></li>
                        <li><a href="/postpartum-womens-mental-health-wichita-ks/">Women &amp; Postpartum</a></li>
                        <li><a href="/kancare-therapist-wichita-ks/">KanCare Providers</a></li>
                        <li><a href="/conditions/">All conditions →</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="footer-h">Areas Served</h3>
                    <ul class="footer-list">
                        <li><a href="/east-wichita-mental-health/">East Wichita</a></li>
                        <li><a href="/west-wichita-mental-health/">West Wichita</a></li>
                        <li><a href="/andover-ks-mental-health/">Andover, KS</a></li>
                        <li><a href="/derby-ks-mental-health/">Derby, KS</a></li>
                        <li><a href="/maize-goddard-ks-mental-health/">Maize &amp; Goddard</a></li>
                        <li><a href="/bel-aire-kechi-ks-mental-health/">Bel Aire &amp; Kechi</a></li>
                        <li><a href="/college-hill-eastborough-wichita-mental-health/">College Hill &amp; Eastborough</a></li>
                        <li><a href="/locations/">All Kansas areas →</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="footer-h">ANew</h3>
                    <ul class="footer-list">
                        <li><a href="/about/">Our story</a></li>
                        <li><a href="/meet-our-team/">Meet our team</a></li>
                        <li><a href="/insurance/">Insurance &amp; payment</a></li>
                        <li><a href="/resources/">Resources</a></li>
                        <li><a href="/faq/">FAQ</a></li>
                        <li><a href="/blog/">Blog</a></li>
                        <li><a href="/contact-us/">Contact us</a></li>
                        <li><a href="/mental-health-careers-wichita-ks/">Careers</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <?php if (empty($hide_footer_visit)): ?>
        <!-- Visit ANew -->
        <div class="mt-14 grid gap-10 border-t border-cream-100/10 pt-12 lg:grid-cols-12 lg:gap-16">
            <div class="text-sm lg:col-span-5">
                <h3 class="footer-h">Visit ANew</h3>
                <dl class="mt-5 space-y-6">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-cream-200/60">Office</dt>
                        <dd class="mt-1.5 text-[15px] leading-relaxed text-cream-100"><?= e($site['street']) ?><br><?= e($site['city']) ?>, <?= e($site['region']) ?> <?= e($site['postal']) ?></dd>
                        <dd><a href="<?= e($site['maps_url']) ?>" target="_blank" rel="noopener" class="mt-1.5 inline-block font-semibold text-wheat underline-offset-4 hover:underline">Get directions →</a></dd>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-cream-200/60">Phone</dt>
                            <dd class="mt-1.5 text-[15px]"><a href="<?= e($site['phone_href']) ?>" class="font-semibold text-white hover:underline"><?= e($site['phone']) ?></a></dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-cream-200/60">Fax</dt>
                            <dd class="mt-1.5 text-[15px] text-cream-100"><?= e($site['fax']) ?></dd>
                        </div>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-cream-200/60">Already a client?</dt>
                        <dd class="mt-2.5 flex flex-wrap gap-2">
                            <a href="<?= e($site['portal_client']) ?>" target="_blank" rel="noopener" class="rounded-full border border-cream-100/25 px-4 py-2 text-cream-100 transition hover:border-white hover:text-white">Client Portal</a>
                        </dd>
                    </div>
                    <div>
                        <dt class="sr-only">Referrals</dt>
                        <dd class="text-cream-200/80">Referring a patient? <?php if (!empty($site['referral_page_live'])): ?><a href="<?= e($site['referral_url']) ?>" class="font-semibold text-white underline underline-offset-4">Provider referral form</a><?php else: ?>Fax referrals to <span class="font-semibold text-white"><?= e($site['fax']) ?></span>.<?php endif; ?></dd>
                    </div>
                </dl>
            </div>
            <div class="relative overflow-hidden rounded-3xl bg-white/5 lg:col-span-7">
                <?= consent_embed('map', $map_embed, 'Map showing ANew Wichita at ' . $address_full, 'h-72 w-full border-0 lg:h-full lg:min-h-[340px]', 'loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen', $site['maps_url'], true) ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="mt-14 rounded-2xl border border-cream-100/15 bg-white/5 p-5 text-sm leading-relaxed sm:flex sm:items-center sm:gap-4">
            <span class="mb-2 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-wheat text-prairie-deep sm:mb-0" aria-hidden="true">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 8v5M12 16.5v.01"/><circle cx="12" cy="12" r="9"/></svg>
            </span>
            <p><strong class="text-white">In crisis or need immediate help?</strong> Call or text <a href="tel:988" class="font-semibold text-white underline underline-offset-2">988</a> (Suicide &amp; Crisis Lifeline), call COMCARE Crisis Services at <a href="tel:+13166607500" class="font-semibold text-white underline underline-offset-2">316-660-7500</a> (24/7, Sedgwick County), or call <a href="tel:911" class="font-semibold text-white underline underline-offset-2">911</a>. ANew is not an emergency service.</p>
        </div>

        <nav class="mt-10 border-t border-cream-100/10 pt-8" aria-label="Legal">
            <ul class="flex flex-wrap gap-x-6 gap-y-3 text-[13px]">
                <?php foreach ($legal_pages as $url => $label): ?>
                    <li><a href="<?= e($url) ?>" class="text-cream-200/85 underline-offset-4 hover:text-white hover:underline"><?= e($label) ?></a></li>
                <?php endforeach; ?>
                <li><button type="button" class="text-cream-200/85 underline-offset-4 hover:text-white hover:underline" data-consent-open>Cookie settings</button></li>
            </ul>
        </nav>

<div class="tmslist-badge" style="display:flex;justify-content:center;padding:24px 0 0"><a href="https://tmslist.com/clinic/anew-mental-health-wichita-ks/" title="ANew Mental Health on TMS List" style="display:inline-block;line-height:0"><img src="https://tmslist.com/badge/anew-mental-health-wichita-ks.svg?theme=dark&amp;layout=pill" width="180" height="40" alt="ANew Mental Health is listed on TMS List" loading="lazy" style="border:0;max-width:100%;height:auto"></a></div>
        <div class="mt-8 flex flex-col gap-6 text-xs text-cream-200/70 lg:flex-row lg:justify-between">
            <p class="max-w-3xl leading-relaxed">ANew offers email and text messaging to make communication easier and more accessible. Please note that email and text messaging are not secure, and we cannot guarantee the privacy of these communications. If you receive a text from ANew, you may decline or opt out of text communication at any time.</p>
            <p class="shrink-0">© <?= date('Y') ?> ANew Wichita · <?= e($site['street']) ?>, <?= e($site['city']) ?>, <?= e($site['region']) ?> <?= e($site['postal']) ?></p>
        </div>
    </div>
</footer>

<!-- Cookie banner: shown until the visitor chooses. Choice is kept in localStorage (see main.js). -->
<section class="fixed inset-x-3 bottom-[5.25rem] z-50 rounded-3xl border border-cream-200 bg-white p-5 shadow-2xl shadow-ink/15 sm:inset-x-auto sm:bottom-6 sm:left-6 sm:max-w-md sm:p-6" role="dialog" aria-modal="false" aria-labelledby="consent-title" aria-describedby="consent-text" data-consent-banner hidden>
    <h2 id="consent-title" class="font-serif text-xl">Your privacy</h2>
    <p id="consent-text" class="mt-2 text-sm leading-relaxed text-ink-soft">We don’t use advertising cookies. If you accept, we turn on Google Tag Manager to measure how the site is used, and load our maps and videos from Google and YouTube. These may set Google’s own cookies. Choose “Essential only” to keep them off. <a href="/privacy-policy/#cookies" class="font-semibold text-ink underline underline-offset-4">Privacy Policy</a></p>
    <div class="mt-4 flex flex-col gap-2 sm:flex-row">
        <button type="button" class="inline-flex h-11 items-center sm:flex-1 justify-center rounded-full bg-ink px-5 text-sm font-semibold text-white transition hover:bg-ink/90" data-consent-choice="all">Accept all</button>
        <button type="button" class="inline-flex h-11 items-center sm:flex-1 justify-center rounded-full border border-cream-300 px-5 text-sm font-semibold text-ink transition hover:border-ink" data-consent-choice="essential">Essential only</button>
    </div>
</section>

<!-- Mobile action bar -->
<div class="fixed inset-x-3 bottom-3 z-40 grid grid-cols-[auto_1fr] gap-2 rounded-full border border-cream-200 bg-white/90 p-1.5 shadow-lg shadow-ink/10 backdrop-blur sm:hidden" data-mobile-bar>
    <a href="<?= e($site['phone_href']) ?>" class="inline-flex h-12 items-center gap-2 rounded-full px-5 text-sm font-semibold text-ink">
        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 4h3l2 5-2.5 1.5a11 11 0 0 0 6 6L15 14l5 2v3a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg>
        Call
    </a>
    <a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="inline-flex h-12 items-center justify-center rounded-full bg-ink text-sm font-semibold text-white">Schedule an Appointment</a>
</div>

<script>window.ANEW = <?= json_encode([
    'symptoms' => $symptoms,
    'conditions' => array_map(fn ($c) => ['name' => $c['name'], 'services' => $c['services'], 'tms' => !empty($c['tms'])], $conditions),
    'services' => array_map(fn ($s) => ['name' => $s['name'], 'url' => $s['url'], 'new' => !empty($s['new'])], $services),
    'team' => array_combine(array_keys($team), array_map(fn ($slug, $p) => [
        'name' => $p['name'], 'creds' => $p['creds'], 'role' => $p['role'], 'lane' => $p['lane'],
        'format' => $p['format'], 'photo' => '/assets/images/team/' . $p['photo'], 'pos' => $p['pos'],
        'focus' => $p['focus'], 'conditions' => $p['conditions'], 'bio' => $p['bio'],
        'bioUrl' => $p['lane'] === 'physician' ? '' : '/meet-our-team/#' . $slug, // physician isn't listed on the team page
        'insurance' => array_map(fn ($k) => $plans[$k]['name'] . ($plans[$k]['note'] ? ' (' . $plans[$k]['note'] . ')' : ''), $p['insurance'] ?? []),
        'selfPay' => $p['self_pay'] ?? '',
        'insuranceSoon' => array_map(fn ($k) => $plans[$k]['name'] . ($plans[$k]['note'] ? ' (' . $plans[$k]['note'] . ')' : ''), $p['insurance_soon'] ?? []),
    ], array_keys($team), $team)),
    'scheduleUrl' => $site['schedule_url'],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;</script>
<script src="/assets/js/main.js" defer></script>
<script src="https://mykohi.com/site-capture.js" data-token="cmxiziclc000hj4buxpr71080" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>
</html>
