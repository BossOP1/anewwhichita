<?php
require __DIR__ . '/../includes/config.php';

$page_title       = 'About ANew Wichita | Our Story & Mission | Wichita, KS';
$page_description = 'ANew is a family-run, multidisciplinary mental health practice in Wichita, Kansas. Meet the people behind ANew, our mission, and the values that guide our care.';
$canonical_path   = '/about/';
$current_page     = 'about';

$values = [
    ['Compassion first', 'We meet every person with warmth and without judgment — whatever brought you through our door.'],
    ['Evidence-based care', 'Accurate diagnosis and proven treatment, guided by clinical integrity at every step.'],
    ['The whole person', 'Mind, body, family and community. Mental health doesn’t exist in isolation, so neither does our care.'],
    ['Stronger together', 'Therapists, medication providers and support staff work side by side on one plan for you.'],
];

include __DIR__ . '/../includes/header.php';
?>

<main id="main">

    <!-- ============ PAGE HERO ============ -->
    <section class="mx-auto max-w-site px-5 pb-14 pt-10 sm:px-8 lg:pb-20 lg:pt-14" aria-labelledby="about-title">
        <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-20">
            <div class="lg:col-span-6">
                <nav aria-label="Breadcrumb" class="reveal text-sm text-ink-mute">
                    <a href="/" class="hover:text-ink">Home</a> <span aria-hidden="true">/</span> <span class="text-ink">About</span>
                </nav>
                <p class="eyebrow reveal mt-8 text-ivy">About ANew</p>
                <h1 id="about-title" class="reveal mt-5 font-serif text-[2.6rem] font-light leading-[1.05] tracking-tight sm:text-6xl">
                    A family practice, built because <em class="italic text-clay">people matter.</em>
                </h1>
                <p class="reveal mt-7 max-w-lg text-lg leading-relaxed text-ink-soft">
                    A multidisciplinary mental health team in Wichita, Kansas, caring for children and their families, adolescents and adults — in person or by telehealth.
                </p>
                <a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="reveal btn-primary mt-9">Schedule an Appointment</a>
            </div>
            <figure class="reveal lg:col-span-6" style="--d: 120ms">
                <img src="/assets/images/office/reception.jpg" alt="The ANew reception area, with the ANew logo on the wall and a coffee station" class="aspect-[4/3] w-full rounded-4xl object-cover" fetchpriority="high">
            </figure>
        </div>
    </section>

    <?php render_tldr_box(
        'Who Is ANew Wichita (Wichita, KS)?',
        'Founded in Wichita on April 11, 2022 by Wes Smothermon, LCMFT, and Cari Smothermon, RN, BSN, ANew Wichita is a family-run, multidisciplinary clinic built around collaborative whole-person care. Therapists, Psychiatric Mental Health Nurse Practitioners, counselor interns, and support staff work under one roof at 8080 E Central Ave, Suite 190 so clients never feel passed around between disconnected clinics.',
        [
            ['Founded', 'April 11, 2022 in Wichita, KS'],
            ['Founders', 'Wes Smothermon, LCMFT & Cari Smothermon, RN, BSN'],
            ['Care Philosophy', 'Collaborative, whole-person, optional Christian faith integration'],
            ['Formats', 'East Wichita in-person office & Kansas telehealth'],
        ],
        'TL;DR · About ANew Wichita'
    ); ?>

    <!-- ============ OUR STORY ============ -->
    <section id="people" class="scroll-mt-24 px-3 sm:px-4" aria-labelledby="story-title">
        <div class="rounded-4xl bg-prairie-deep text-cream-100">
            <div class="mx-auto max-w-site px-5 py-14 sm:px-8 lg:py-20">
                <!-- Story text and photo provided by ANew (Ruttl, Oct 2026). -->
                <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-16">
                    <div class="lg:col-span-5">
                        <p class="eyebrow reveal text-wheat">Our Story</p>
                        <h2 id="story-title" class="reveal mt-5 font-serif text-4xl font-light leading-[1.08] tracking-tight text-white sm:text-5xl">Better care, <em class="italic text-wheat">built together.</em></h2>
                        <p class="reveal mt-6 text-lg leading-relaxed text-cream-100/90">ANew opened on April 11, 2022, from a simple conviction: clients are served best when clinicians are not working alone. After six years in solo practice, Wes Smothermon, LCMFT, recognized that collaboration, shared wisdom, and daily encouragement among like-minded providers would not only strengthen clinicians — it would elevate the care clients receive.</p>
                    </div>
                    <figure class="reveal lg:col-span-7" style="--d: 120ms">
                        <img src="/assets/images/team/wes-cari-smothermon.jpg" alt="Wes Smothermon, LCMFT, and Cari Smothermon, RN, BSN, Co-Founders of ANew, sitting together on a sofa" class="aspect-[3/2] w-full rounded-3xl object-cover object-[50%_45%]" loading="lazy">
                        <figcaption class="mt-4 text-sm text-cream-100/70">Cari &amp; Wes Smothermon, Co-Founders</figcaption>
                    </figure>
                </div>

                <div class="mt-12 grid gap-x-16 gap-y-5 border-t border-white/10 pt-12 text-[17px] leading-relaxed text-cream-100/85 lg:mt-16 lg:grid-cols-2">
                    <div class="reveal space-y-5">
                        <p>Alongside his wife, Cari, a registered nurse with more than a decade of experience in women’s health and labor and delivery, Wes set out to build something intentional: a practice where team-based mental healthcare is at the heart of everything we do. Wes and Cari’s backgrounds have shaped their deep commitment to making people feel safe, valued, and genuinely cared for. From the first phone call to the moment someone walks through our doors, they want each person to experience the kindness, thoughtfulness, and personal connection that make ANew different.</p>
                        <p>We believe client-centered care thrives when providers are supported, mentored, challenged, and united by shared values. That belief extends beyond the care we provide to the environment we create — one that feels welcoming, personal, and comfortable, where people can feel at ease taking the next step in their mental health journey.</p>
                    </div>
                    <div class="reveal space-y-5" style="--d: 100ms">
                        <p>Today, the strength of ANew is our team. Each provider brings unique training, personality, and perspective, yet we work collectively — consulting, collaborating, and encouraging one another — to deliver thoughtful, ethical, and compassionate mental healthcare. ANew is built on the belief that when we care well for our team, our team is better equipped to care well for you.</p>
                        <p>At ANew, we believe this work is more than a profession — it is a calling. As Ephesians 2:10 (NLT) reminds us:</p>
                    </div>
                </div>

                <figure class="reveal mx-auto mt-12 max-w-3xl text-center lg:mt-16">
                    <blockquote class="font-serif text-2xl font-light italic leading-snug text-white sm:text-3xl">“For we are God’s masterpiece. He has created us anew in Christ Jesus, so we can do the good things he planned for us long ago.”</blockquote>
                    <figcaption class="mt-4 text-xs font-semibold uppercase tracking-[0.18em] text-wheat">Ephesians 2:10 (NLT)</figcaption>
                </figure>
                <p class="reveal mx-auto mt-8 max-w-2xl text-center text-[17px] leading-relaxed text-cream-100/85">We see that truth reflected in our team every day. Each provider has been uniquely gifted for this work, and together we are committed to helping every person who walks through our doors — regardless of their background or circumstances — experience hope, healing, and the opportunity to move forward again, ANew.</p>
            </div>
        </div>
    </section>

    <!-- ============ MISSION + VALUES ============ -->
    <section class="mx-auto max-w-site px-5 py-14 sm:px-8 lg:py-20" aria-labelledby="mission-title">
        <div class="mx-auto max-w-3xl text-center">
            <p class="eyebrow reveal text-ivy">Our mission</p>
            <h2 id="mission-title" class="reveal mt-5 font-serif text-3xl font-light leading-[1.2] tracking-tight sm:text-[2.6rem]">
                To provide compassionate, ethical and effective mental health care that <em class="italic text-clay">transforms and empowers people.</em>
            </h2>
        </div>
        <ul class="mt-12 grid gap-x-10 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($values as $i => [$title, $text]): ?>
                <li class="reveal border-t border-cream-200 py-6" style="--d: <?= $i * 70 ?>ms">
                    <h3 class="font-serif text-xl"><?= e($title) ?></h3>
                    <p class="mt-2 text-[15px] leading-relaxed text-ink-soft"><?= e($text) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- ============ HOW CARE WORKS ============ -->
    <section class="px-3 sm:px-4" aria-labelledby="how-title">
        <div class="rounded-4xl bg-cream-100">
            <div class="mx-auto grid max-w-site gap-12 px-5 py-14 sm:px-8 lg:grid-cols-12 lg:gap-20 lg:py-20">
                <div class="lg:col-span-5">
                    <p class="eyebrow reveal text-ivy">How care works</p>
                    <h2 id="how-title" class="reveal mt-5 font-serif text-4xl font-light leading-[1.1] tracking-tight sm:text-5xl">One team. <em class="italic text-clay">A plan</em> built around you.</h2>
                </div>
                <ol class="lg:col-span-7">
                    <?php foreach ([
                        ['Reach out', 'Send a quick inquiry through our secure scheduling form, or give us a call. Our team will reach out to you shortly.'],
                        ['We find the right fit', 'Not sure if you need therapy, medication management or an assessment? You don’t have to know — we’ll match you with the right provider.'],
                        ['Your team works together', 'Therapists and medication providers coordinate behind the scenes, so your care stays connected as you grow.'],
                    ] as $i => [$title, $text]): ?>
                        <li class="reveal grid grid-cols-[2.5rem_1fr] gap-4 border-t border-cream-300 py-6 first:border-t-0 first:pt-0" style="--d: <?= $i * 80 ?>ms">
                            <span class="pt-1 font-serif text-base text-ink-mute">0<?= $i + 1 ?></span>
                            <div>
                                <h3 class="font-serif text-2xl"><?= e($title) ?></h3>
                                <p class="mt-2 text-[15.5px] leading-relaxed text-ink-soft"><?= e($text) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/partials/step-inside.php'; ?>

    <!-- ============ TEAM + CAREERS ============ -->
    <section class="mx-auto max-w-site px-5 py-14 sm:px-8 lg:py-20" aria-labelledby="team-title">
        <div class="grid gap-10 border-t border-cream-200 pt-10 md:grid-cols-2 md:gap-16">
            <div class="reveal">
                <h2 id="team-title" class="font-serif text-3xl font-light leading-tight tracking-tight">Not one provider. <em class="italic text-clay">A whole team.</em></h2>
                <p class="mt-3 max-w-md text-[15.5px] leading-relaxed text-ink-soft">Therapists, medication providers and support staff, each with their own lanes of expertise.</p>
                <a href="/meet-our-team/" class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-ink underline-offset-4 hover:underline">Meet our team <span aria-hidden="true">→</span></a>
            </div>
            <div class="reveal" style="--d: 100ms">
                <h2 class="font-serif text-3xl font-light leading-tight tracking-tight">Work with us.</h2>
                <p class="mt-3 max-w-md text-[15.5px] leading-relaxed text-ink-soft">Therapists, interns, medication providers and student NPs looking for a mental health career in Wichita — we’d love to talk.</p>
                <a href="/mental-health-careers-wichita-ks/" class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-ink underline-offset-4 hover:underline">See careers <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <?php
    $about_faqs = [
        ['What makes ANew Wichita different from other Wichita counseling clinics?', 'At ANew, licensed therapists, psychiatric medication providers (PMHNPs), TMS technicians, and front-office staff work together in one coordinated team. Instead of managing separate clinics for talk therapy, medication management, ADHD testing, and TMS, your providers collaborate behind the scenes on one unified care plan.'],
        ['Is ANew a Christian counseling practice?', 'Our founders and several clinicians share a Christian faith, and optional faith integration is warmly welcomed whenever a client requests it. At the same time, ANew serves every person in Wichita regardless of background, belief system, or walk of life with evidence-based, judgment-free clinical care.'],
        ['Who founded ANew Wichita?', 'ANew was co-founded in 2022 by Wes Smothermon, LCMFT, and his wife Cari Smothermon, RN, BSN, to create a warm, home-like Wichita practice where clinicians support each other and clients feel genuinely known.'],
    ];
    render_faq_section('About ANew FAQs', 'our Wichita practice and team approach', $about_faqs, $site, 'faq', 'bg-white');
    ?>

    <?php include __DIR__ . '/../includes/partials/visit-cta.php'; ?>

</main>

<?php
render_schema_graph([
    [
        '@type'       => 'AboutPage',
        'name'        => 'About ANew Wichita',
        'url'         => $site['url'] . $canonical_path,
        'description' => $page_description,
        'mainEntity'  => ['@id' => $site['url'] . '/#clinic'],
    ],
    faq_schema_node($about_faqs),
    breadcrumb_schema_node([['Home', '/'], ['About', $canonical_path]], $site['url']),
]);
?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
