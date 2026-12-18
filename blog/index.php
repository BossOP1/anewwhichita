<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/blog-posts.php';

$page_title       = 'Mental Health Blog | Tips & Insights from ANew | Wichita, KS';
$page_description = 'Practical, compassionate articles on anxiety, depression, ADHD, parenting, therapy and more from the team at ANew Wichita (Wichita, Kansas).';
$canonical_path   = '/blog/';
$current_page     = 'resources';

$featured_slug = array_key_first($blog_posts);
$featured      = $featured_slug ? $blog_posts[$featured_slug] : null;
$rest          = array_slice($blog_posts, 1, null, true);

include __DIR__ . '/../includes/header.php';
?>

<main id="main">

    <!-- ============ PAGE HERO ============ -->
    <section class="mx-auto max-w-site px-5 pb-10 pt-10 sm:px-8 lg:pb-14 lg:pt-14" aria-labelledby="page-title">
        <nav aria-label="Breadcrumb" class="reveal text-sm text-ink-mute">
            <a href="/" class="hover:text-ink">Home</a> <span aria-hidden="true">/</span> <a href="/resources/" class="hover:text-ink">Resources</a> <span aria-hidden="true">/</span> <span class="text-ink">Blog</span>
        </nav>
        <div class="mt-8 grid gap-8 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-7">
                <p class="eyebrow reveal text-ivy">The ANew blog</p>
                <h1 id="page-title" class="reveal mt-5 font-serif text-[2.6rem] font-light leading-[1.05] tracking-tight sm:text-6xl lg:text-[4.2rem]">
                    Notes on <em class="italic text-clay">feeling better.</em>
                </h1>
            </div>
            <p class="reveal text-lg leading-relaxed text-ink-soft lg:col-span-5">Practical, down-to-earth articles from our team on anxiety, depression, ADHD, parenting, therapy and taking care of your mind.</p>
        </div>
    </section>

    <?php render_tldr_box(
        'Evidence-Based Mental Health Guides Written for Wichita & Kansas Families',
        'Our clinical team publishes plain-language guides covering anxiety vs. stress, TMS therapy vs. antidepressants, navigating KanCare and private insurance in Sedgwick County, ADHD testing, trauma recovery, and choosing the right provider at ANew Wichita.',
        [
            ['Topics Covered', 'Anxiety, Depression, TMS, KanCare, ADHD & Therapy'],
            ['Local Context', 'Wichita, Sedgwick County & Kansas telehealth'],
            ['Clinical Care', '8080 E Central Ave, Suite 190, Wichita, KS'],
            ['Need Support Now?', 'Schedule online or call ' . $site['phone']],
        ],
        'TL;DR · ANew Wichita Blog'
    ); ?>

    <?php if ($featured): $fdate = new DateTimeImmutable($featured['date']); ?>
        <!-- ============ FEATURED ============ -->
        <section class="mx-auto max-w-site px-5 pb-12 sm:px-8 lg:pb-16" aria-label="Latest post">
            <a href="/blog/<?= e($featured_slug) ?>/" class="reveal group grid overflow-hidden rounded-4xl bg-cream-100 lg:grid-cols-12">
                <div class="overflow-hidden lg:col-span-7">
                    <img src="<?= e($featured['image']) ?>" alt="<?= e($featured['title']) ?>" class="aspect-[16/10] h-full w-full object-cover transition duration-700 group-hover:scale-[1.03]">
                </div>
                <div class="flex flex-col justify-center p-7 sm:p-10 lg:col-span-5 lg:p-12">
                    <p class="eyebrow text-ivy">Latest · <?= e($featured['category']) ?></p>
                    <h2 class="mt-4 font-serif text-3xl font-light leading-tight tracking-tight sm:text-4xl"><?= e($featured['title']) ?></h2>
                    <p class="mt-4 text-[16.5px] leading-relaxed text-ink-soft"><?= e($featured['excerpt']) ?></p>
                    <p class="mt-6 text-sm text-ink-mute"><time datetime="<?= e($featured['date']) ?>"><?= e($fdate->format('F j, Y')) ?></time> · <?= (int) $featured['read_minutes'] ?> min read</p>
                    <span class="mt-6 inline-flex items-center gap-1.5 text-sm font-semibold text-ink">Read the article <span aria-hidden="true" class="transition group-hover:translate-x-1">→</span></span>
                </div>
            </a>
        </section>
    <?php endif; ?>

    <?php if ($rest): ?>
        <!-- ============ ALL POSTS ============ -->
        <section class="mx-auto max-w-site px-5 pb-14 sm:px-8 lg:pb-20" aria-labelledby="all-title">
            <h2 id="all-title" class="font-serif text-3xl font-light tracking-tight">More articles</h2>
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <?php $i = 0; foreach ($rest as $pslug => $p): $pdate = new DateTimeImmutable($p['date']); ?>
                    <a href="/blog/<?= e($pslug) ?>/" class="reveal group flex flex-col rounded-3xl bg-cream-100 p-3" style="--d: <?= ($i++ % 3) * 60 ?>ms">
                        <div class="overflow-hidden rounded-2xl">
                            <img src="<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" class="aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-[1.04]" loading="lazy">
                        </div>
                        <div class="flex flex-1 flex-col p-4">
                            <p class="eyebrow text-ivy"><?= e($p['category']) ?></p>
                            <h3 class="mt-3 font-serif text-2xl leading-snug"><?= e($p['title']) ?></h3>
                            <p class="mt-3 text-[15px] leading-relaxed text-ink-soft"><?= e($p['excerpt']) ?></p>
                            <p class="mt-auto pt-5 text-sm text-ink-mute"><time datetime="<?= e($p['date']) ?>"><?= e($pdate->format('M j, Y')) ?></time> · <?= (int) $p['read_minutes'] ?> min read</p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php
    $blog_index_faqs = [
        ['Are ANew Wichita blog articles written for patients in Wichita and Kansas?', 'Yes. While our mental health guides apply broadly, every article includes Kansas-specific guidance on local care options, KanCare and TRICARE insurance navigation, and in-person or telehealth services in Wichita and surrounding communities.'],
        ['Can reading a blog article replace a mental health evaluation?', 'No. Our articles are designed for education and helping you decide on your next step. Only a licensed therapist or psychiatric provider can evaluate your symptoms and recommend a personalized treatment plan.'],
        ['How do I talk to an ANew clinician about a topic I read on the blog?', 'Click Schedule an Appointment to open our SimplePractice scheduling form or call ' . $site['phone'] . ' and mention the topic or treatment you were reading about (such as TMS Therapy, EMDR, or ADHD assessment).'],
    ];
    render_faq_section('Blog & Mental Health Education FAQs', 'our articles and taking the next step', $blog_index_faqs, $site, 'faq', 'bg-white');
    ?>

    <?php include __DIR__ . '/../includes/partials/visit-cta.php'; ?>

</main>

<?php
render_schema_graph([
    [
        '@type'       => 'Blog',
        'name'        => 'The ANew Wichita Blog',
        'url'         => $site['url'] . $canonical_path,
        'description' => $page_description,
        'publisher'   => ['@id' => $site['url'] . '/#clinic'],
        'blogPost'    => array_map(fn ($s, $p) => [
            '@type'         => 'BlogPosting',
            'headline'      => $p['title'],
            'url'           => $site['url'] . '/blog/' . $s . '/',
            'datePublished' => $p['date'],
        ], array_keys($blog_posts), $blog_posts),
    ],
    faq_schema_node($blog_index_faqs),
    breadcrumb_schema_node([['Home', '/'], ['Resources', '/resources/'], ['Blog', $canonical_path]], $site['url']),
]);
?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
