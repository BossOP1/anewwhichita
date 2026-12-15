<?php
/** @var array $site @var array $services */
require_once __DIR__ . '/seo-helpers.php';
$page_title       = $page_title ?? $site['name'] . ' | Therapy, Medication & TMS in Wichita, KS';
$resource_links   = [['/insurance/', 'Insurance & payment'], ['/kancare-therapist-wichita-ks/', 'KanCare & Medicaid'], ['/locations/', 'Wichita & KS locations'], ['/faq/', 'FAQ'], ['/blog/', 'Blog']];
$page_description = $page_description ?? 'ANew Wichita is a mental health clinic in East Wichita, Kansas: talk therapy, medication management, ADHD assessment, EMDR, play therapy and TMS.';
$canonical_url    = $site['url'] . ($canonical_path ?? '/');
$og_img_url       = $site['url'] . ($og_image ?? $hero_image);
$og_type          = $og_type ?? 'website';
?>
<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-site-verification" content="9WFkQJ9j4a-UbYQnES8UP64Sa_HJwdwO59iPt7sdxSY" />
    <script>
      /* Google Tag Manager: loads only after the visitor chooses "Accept all" in the cookie banner
         (choice saved as localStorage "anew-consent", see assets/js/main.js). */
      (function (w, d, id) {
        var loaded = false;
        function load() {
          if (loaded) return; loaded = true;
          w.dataLayer = w.dataLayer || [];
          w.dataLayer.push({'gtm.start': new Date().getTime(), event: 'gtm.js'});
          var s = d.createElement('script'); s.async = true;
          s.src = 'https://www.googletagmanager.com/gtm.js?id=' + id;
          d.head.appendChild(s);
        }
        try { if (w.localStorage.getItem('anew-consent') === 'all') load(); } catch (e) {}
        d.addEventListener('click', function (e) {
          var t = e.target.closest && e.target.closest('[data-consent-choice="all"]');
          if (t) load();
        });
      })(window, document, 'GTM-5R3Q7WPN');
    </script>
    <script>document.documentElement.classList.add('js');</script>
    <title><?= e($page_title) ?></title>
    <meta name="description" content="<?= e($page_description) ?>">
    <?php if (!empty($noindex)): ?><meta name="robots" content="noindex, nofollow">
    <?php else: ?><meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <?php endif; ?>
    <meta name="geo.region" content="US-KS">
    <meta name="geo.placename" content="Wichita, Kansas">
    <link rel="canonical" href="<?= e($canonical_url) ?>">
    <link rel="icon" href="/assets/images/brand/favicon.png">
    <meta name="theme-color" content="#FBF8F3">

    <meta property="og:type" content="<?= e($og_type) ?>">
    <meta property="og:site_name" content="<?= e($site['name']) ?>">
    <meta property="og:locale" content="en_US">
    <meta property="og:url" content="<?= e($canonical_url) ?>">
    <meta property="og:title" content="<?= e($page_title) ?>">
    <meta property="og:description" content="<?= e($page_description) ?>">
    <meta property="og:image" content="<?= e($og_img_url) ?>">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($page_title) ?>">
    <meta name="twitter:description" content="<?= e($page_description) ?>">
    <meta name="twitter:image" content="<?= e($og_img_url) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..600;1,9..144,300..500&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind (Play CDN for build/review). For production, compile with the Tailwind CLI using the same config. -->
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream:   { 50: '#FBF8F3', 100: '#F5EFE6', 200: '#ECE3D4', 300: '#DFD2BC' },
                        ink:     { DEFAULT: '#1E2A2C', soft: '#4B5759', mute: '#7A8486' },
                        clay:    { DEFAULT: '#626B4B', soft: '#E9D5C2', deep: '#8A5531' },   /* DEFAULT = Deeper Ivy: accent titles on light backgrounds */
                        wheat:   { DEFAULT: '#D1D8BD', soft: '#F3E6C9' },                    /* DEFAULT = Spring: accents on dark backgrounds */
                        ivy:     '#626B4B',   /* Deeper Ivy — small capitalized headers */
                        spring:  '#D1D8BD',
                        prairie: { DEFAULT: '#56664A', soft: '#DDE3D3', deep: '#2F3B2A' },
                        sky:     { DEFAULT: '#2AA4DC', soft: '#DCEFF8', deep: '#16719C' },   /* logo blue */
                        leaf:    { DEFAULT: '#3E9F48', soft: '#DFF0D9', deep: '#2B7433', lime: '#8CC63F' }, /* logo greens */
                    },
                    fontFamily: {
                        serif: ['Fraunces', 'Georgia', 'serif'],
                        sans:  ['Manrope', 'system-ui', 'sans-serif'],
                    },
                    maxWidth: { site: '84rem' },
                    borderRadius: { '4xl': '2rem' },
                },
            },
        };
    </script>
    <link rel="stylesheet" href="/assets/css/site.css">

    <script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => ['MedicalClinic', 'LocalBusiness'],
                '@id' => $site['url'] . '/#clinic',
                'name' => $site['name'],
                'alternateName' => ['ANew', 'ANew Wichita, KS'],
                'slogan' => $site['tagline'],
                'description' => 'Full-service mental health clinic in East Wichita, Kansas providing individual, couples and family therapy, psychiatric medication management, T.O.V.A. ADHD assessment, EMDR trauma therapy, child play therapy, and FDA-cleared Magstim TMS therapy in person and via Kansas telehealth.',
                'url' => $site['url'],
                'logo' => $site['url'] . '/assets/images/brand/logo-color.png',
                'image' => $site['url'] . '/assets/images/office/reception.jpg',
                'telephone' => '+1-316-260-3777',
                'faxNumber' => '+1-316-260-9382',
                'email' => $site['email'],
                'priceRange' => '$$',
                'currenciesAccepted' => 'USD',
                'paymentAccepted' => 'Insurance, KanCare, TRICARE, Cash, Credit Card, CareCredit, HSA, FSA',
                'medicalSpecialty' => ['Psychiatric', 'MentalHealth'],
                'foundingDate' => '2022-04-11',
                'founder' => [
                    ['@type' => 'Person', 'name' => 'Wes Smothermon', 'jobTitle' => 'LCMFT, Co-Founder'],
                    ['@type' => 'Person', 'name' => 'Cari Smothermon', 'jobTitle' => 'RN, BSN, Co-Founder'],
                ],
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $site['street'],
                    'addressLocality' => $site['city'],
                    'addressRegion' => $site['region'],
                    'postalCode' => $site['postal'],
                    'addressCountry' => 'US',
                ],
                'hasMap' => $site['maps_url'],
                'areaServed' => [
                    ['@type' => 'City', 'name' => 'Wichita, KS'],
                    ['@type' => 'City', 'name' => 'Andover, KS'],
                    ['@type' => 'City', 'name' => 'Derby, KS'],
                    ['@type' => 'City', 'name' => 'Maize, KS'],
                    ['@type' => 'City', 'name' => 'Goddard, KS'],
                    ['@type' => 'City', 'name' => 'Bel Aire, KS'],
                    ['@type' => 'City', 'name' => 'Kechi, KS'],
                    ['@type' => 'City', 'name' => 'Park City, KS'],
                    ['@type' => 'City', 'name' => 'Valley Center, KS'],
                    ['@type' => 'City', 'name' => 'Augusta, KS'],
                    ['@type' => 'City', 'name' => 'Rose Hill, KS'],
                    ['@type' => 'City', 'name' => 'El Dorado, KS'],
                    ['@type' => 'City', 'name' => 'Newton, KS'],
                    ['@type' => 'AdministrativeArea', 'name' => 'Sedgwick County, KS'],
                    ['@type' => 'AdministrativeArea', 'name' => 'Butler County, KS'],
                    ['@type' => 'State', 'name' => 'Kansas'],
                ],
                'knowsAbout' => [
                    'Talk Therapy', 'Psychotherapy', 'Psychiatric Medication Management', 'TMS Therapy',
                    'Transcranial Magnetic Stimulation', 'ADHD Assessment', 'T.O.V.A. Testing',
                    'EMDR Therapy', 'Play Therapy', 'Couples Counseling', 'Christian Counseling',
                    'Postpartum Mental Health', 'Anxiety Treatment', 'Depression Treatment', 'KanCare Mental Health',
                ],
                'availableService' => array_map(fn ($s) => [
                    '@type' => 'MedicalTherapy',
                    'name' => $s['name'],
                    'url' => $site['url'] . $s['url'],
                ], array_values($services)),
                'sameAs' => [$site['facebook'], $site['instagram'], $site['maps_url']],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $site['url'] . '/#website',
                'name' => $site['name'],
                'url' => $site['url'],
                'publisher' => ['@id' => $site['url'] . '/#clinic'],
                'inLanguage' => 'en-US',
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
    </script>
</head>
<body class="bg-cream-50 font-sans text-ink antialiased selection:bg-wheat-soft">
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-ink focus:px-5 focus:py-3 focus:text-white">Skip to content</a>

<!-- Announcement -->
<div class="relative z-50 bg-prairie-deep text-cream-100">
    <div class="mx-auto flex max-w-site items-center justify-between gap-4 px-5 py-3 text-[14px] sm:px-8 sm:py-3.5 sm:text-[15.5px]">
        <a href="<?= e($services['tms']['url']) ?>" class="group inline-flex items-center gap-3">
            <span class="rounded-full bg-leaf-lime px-2.5 py-1 text-[11px] font-bold uppercase tracking-[0.14em] text-prairie-deep">New</span>
            <span>Now offering <strong class="font-semibold text-white">TMS Therapy</strong> at ANew<span class="hidden sm:inline"> — <span class="underline decoration-cream-100/40 underline-offset-4 group-hover:decoration-cream-100">learn whether it may be right for you</span></span></span>
            <span aria-hidden="true" class="transition group-hover:translate-x-0.5">→</span>
        </a>
        <div class="hidden items-center gap-6 md:flex">
            <a href="<?= e($site['maps_url']) ?>" class="opacity-80 hover:opacity-100" target="_blank" rel="noopener"><?= e($site['street']) ?>, Wichita, KS</a>
            <a href="<?= e($site['phone_href']) ?>" class="font-semibold hover:text-white"><?= e($site['phone']) ?></a>
        </div>
    </div>
</div>

<!-- Header -->
<header id="site-header" class="sticky top-0 z-40 border-b border-transparent transition-all duration-300" data-header>
    <div class="mx-auto flex max-w-site items-center justify-between gap-4 px-5 py-3.5 sm:px-8 xl:gap-6">
        <a href="/" class="flex items-center gap-3" aria-label="ANew Wichita — home">
            <img src="/assets/images/brand/logo-color.png" alt="ANew" class="h-14 w-auto" width="45" height="56">
            <span class="block whitespace-nowrap border-l border-cream-300 pl-3 text-[10px] font-semibold uppercase leading-[1.5] tracking-[0.18em] text-ink-mute sm:text-[10.5px] sm:tracking-[0.2em] lg:hidden min-[1400px]:block">Mental Health<br>Wichita, Kansas</span>
        </a>

        <nav aria-label="Primary" class="hidden lg:block">
            <ul class="flex items-center gap-1 text-[14.5px] font-medium text-ink-soft">
                <li><a class="nav-link" href="/"<?= ($canonical_path ?? '/') === '/' ? ' aria-current="page"' : '' ?>>Home</a></li>
                <li><a class="nav-link" href="/about/"<?= ($current_page ?? '') === 'about' ? ' aria-current="page"' : '' ?>>About</a></li>
                <li class="group relative">
                    <a class="nav-link inline-flex items-center gap-1" href="/#services" aria-haspopup="true"<?= ($current_page ?? '') === 'services' ? ' aria-current="page"' : '' ?>>
                        Services
                        <svg class="h-3.5 w-3.5 transition group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5.5 7.5 10 12l4.5-4.5"/></svg>
                    </a>
                    <div class="invisible absolute left-1/2 top-full w-72 -translate-x-1/2 pt-3 opacity-0 transition duration-200 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                        <ul class="rounded-2xl border border-cream-200 bg-white p-2 shadow-xl shadow-ink/5">
                            <?php foreach ($services as $key => $service): ?>
                                <li>
                                    <a href="<?= e($service['url']) ?>" class="flex items-center justify-between rounded-xl px-4 py-2.5 hover:bg-cream-100">
                                        <span><?= e($service['name']) ?></span>
                                        <?php if (!empty($service['new'])): ?>
                                            <span class="rounded-full bg-leaf-soft px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-leaf-deep">New</span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                            <li class="mt-1 border-t border-cream-200 pt-1">
                                <a href="/couples-therapy-wichita-ks/" class="block rounded-xl px-4 py-2 text-[13.5px] hover:bg-cream-100">Couples &amp; Marriage Therapy</a>
                            </li>
                            <li>
                                <a href="/telehealth-therapy-kansas/" class="block rounded-xl px-4 py-2 text-[13.5px] hover:bg-cream-100">Telehealth Across Kansas</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="group relative">
                    <a class="nav-link inline-flex items-center gap-1" href="/conditions/" aria-haspopup="true"<?= ($current_page ?? '') === 'conditions' ? ' aria-current="page"' : '' ?>>
                        Conditions
                        <svg class="h-3.5 w-3.5 transition group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5.5 7.5 10 12l4.5-4.5"/></svg>
                    </a>
                    <div class="invisible absolute left-1/2 top-full w-[34rem] -translate-x-1/2 pt-3 opacity-0 transition duration-200 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                        <div class="rounded-2xl border border-cream-200 bg-white p-2 shadow-xl shadow-ink/5">
                            <ul class="grid grid-cols-2 gap-0.5">
                                <?php foreach ($conditions as $cslug => $cond): ?>
                                    <li>
                                        <a href="/conditions/<?= e($cslug) ?>/" class="flex items-center justify-between gap-2 rounded-xl px-4 py-2.5 hover:bg-cream-100">
                                            <span><?= e($cond['name']) ?></span>
                                            <?php if (!empty($cond['tms'])): ?>
                                                <span class="rounded-full bg-leaf-soft px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-leaf-deep">TMS</span>
                                            <?php endif; ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="mt-2 flex items-center justify-between gap-3 rounded-xl bg-cream-100 px-4 py-3 text-[13.5px]">
                                <a href="/conditions/" class="font-semibold text-ink hover:underline">All conditions we treat →</a>
                                <a href="/#next-step" class="text-ink-soft hover:text-ink">Not sure? Find your next step</a>
                            </div>
                        </div>
                    </div>
                </li>
                <li><a class="nav-link" href="/meet-our-team/"<?= ($current_page ?? '') === 'team' ? ' aria-current="page"' : '' ?>>Our Team</a></li>
                <li class="group relative">
                    <a class="nav-link inline-flex items-center gap-1" href="/resources/" aria-haspopup="true"<?= ($current_page ?? '') === 'resources' ? ' aria-current="page"' : '' ?>>
                        Resources
                        <svg class="h-3.5 w-3.5 transition group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5.5 7.5 10 12l4.5-4.5"/></svg>
                    </a>
                    <div class="invisible absolute left-1/2 top-full w-64 -translate-x-1/2 pt-3 opacity-0 transition duration-200 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                        <ul class="rounded-2xl border border-cream-200 bg-white p-2 shadow-xl shadow-ink/5">
                            <?php foreach ($resource_links as [$rurl, $rlabel]): ?>
                                <li><a href="<?= e($rurl) ?>" class="block rounded-xl px-4 py-2.5 hover:bg-cream-100"><?= e($rlabel) ?></a></li>
                            <?php endforeach; ?>
                            <li class="mt-1 border-t border-cream-200 pt-1"><a href="/resources/" class="block rounded-xl px-4 py-2.5 text-[13.5px] font-semibold text-ink hover:bg-cream-100">All resources →</a></li>
                        </ul>
                    </div>
                </li>
                <li><a class="nav-link" href="/contact-us/"<?= ($current_page ?? '') === 'contact' ? ' aria-current="page"' : '' ?>>Contact</a></li>
            </ul>
        </nav>

        <div class="flex items-center gap-2">
            <a class="nav-link hidden text-[14.5px] font-medium text-ink-soft lg:inline-flex" href="<?= e($site['portal_client']) ?>" target="_blank" rel="noopener">Client Portal</a>
            <a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="btn-primary hidden sm:inline-flex">Schedule an Appointment</a>
            <button type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-cream-300 bg-white/70 lg:hidden" aria-controls="mobile-menu" aria-expanded="false" data-menu-toggle>
                <span class="sr-only">Open menu</span>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
            </button>
        </div>
    </div>
</header>

<!-- Mobile menu -->
<div id="mobile-menu" class="fixed inset-0 z-[60] hidden lg:hidden" role="dialog" aria-modal="true" aria-label="Menu" data-menu>
    <div class="absolute inset-0 bg-ink/40 backdrop-blur-sm" data-menu-close></div>
    <div class="absolute inset-y-0 right-0 flex w-full max-w-sm flex-col overflow-y-auto bg-cream-50 px-6 pb-8 pt-5 shadow-2xl">
        <div class="flex items-center justify-between">
            <img src="/assets/images/brand/logo-color.png" alt="ANew" class="h-10 w-auto">
            <button type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-cream-300" data-menu-close>
                <span class="sr-only">Close menu</span>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <nav class="mt-8 text-lg" aria-label="Mobile">
            <a class="mobile-link" href="/" data-menu-close>Home</a>
            <a class="mobile-link" href="/#next-step" data-menu-close>Find your next step</a>
            <a class="mobile-link" href="/about/" data-menu-close>About ANew</a>
            <details class="border-b border-cream-200">
                <summary class="flex cursor-pointer list-none items-center justify-between py-4 font-medium">Services <span aria-hidden="true">+</span></summary>
                <div class="pb-3 text-base">
                    <?php foreach ($services as $service): ?>
                        <a class="flex items-center gap-2 py-2 text-ink-soft" href="<?= e($service['url']) ?>">
                            <?= e($service['name']) ?>
                            <?php if (!empty($service['new'])): ?><span class="rounded-full bg-leaf-soft px-2 py-0.5 text-[10px] font-bold uppercase text-leaf-deep">New</span><?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </details>
            <details class="border-b border-cream-200">
                <summary class="flex cursor-pointer list-none items-center justify-between py-4 font-medium">Conditions we treat <span aria-hidden="true">+</span></summary>
                <div class="grid grid-cols-2 gap-x-3 pb-3 text-base">
                    <?php foreach ($conditions as $cslug => $cond): ?>
                        <a class="py-2 text-ink-soft" href="/conditions/<?= e($cslug) ?>/"><?= e($cond['name']) ?></a>
                    <?php endforeach; ?>
                    <a class="col-span-2 py-2 font-semibold" href="/conditions/">All conditions →</a>
                </div>
            </details>
            <a class="mobile-link" href="/meet-our-team/" data-menu-close>Our team</a>
            <details class="border-b border-cream-200">
                <summary class="flex cursor-pointer list-none items-center justify-between py-4 font-medium">Resources <span aria-hidden="true">+</span></summary>
                <div class="pb-3 text-base">
                    <?php foreach ($resource_links as [$rurl, $rlabel]): ?>
                        <a class="block py-2 text-ink-soft" href="<?= e($rurl) ?>"><?= e($rlabel) ?></a>
                    <?php endforeach; ?>
                    <a class="block py-2 font-semibold" href="/resources/">All resources →</a>
                </div>
            </details>
            <a class="mobile-link" href="/contact-us/" data-menu-close>Contact & directions</a>
        </nav>
        <div class="mt-6 text-sm">
            <a class="block rounded-xl border border-cream-300 px-4 py-3 text-center" href="<?= e($site['portal_client']) ?>" target="_blank" rel="noopener">Client Portal</a>
        </div>
        <div class="mt-auto space-y-3 pt-8">
            <a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="btn-primary w-full justify-center">Schedule an Appointment</a>
            <a href="<?= e($site['phone_href']) ?>" class="btn-ghost w-full justify-center">Call <?= e($site['phone']) ?></a>
        </div>
    </div>
</div>
