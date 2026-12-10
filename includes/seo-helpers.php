<?php
/**
 * Shared SEO, AEO (Answer Engine Optimization), GEO (Generative Engine Optimization),
 * TL;DR summary, FAQ accordion, and JSON-LD schema helpers for ANew Wichita.
 */

if (!function_exists('render_tldr_box')) {
    /**
     * Render a structured TL;DR / Direct Answer summary block optimized for
     * Google AI Overviews, ChatGPT, Perplexity, and human quick-scanning.
     *
     * @param string $heading  Direct question or summary headline
     * @param string $summary  2-3 sentence direct, entity-rich answer
     * @param array  $facts    Array of [label, value] pairs
     * @param string $eyebrow  Small uppercase kicker
     */
    function render_tldr_box(string $heading, string $summary, array $facts = [], string $eyebrow = 'TL;DR · Quick Answer'): void
    {
        ?>
        <section class="mx-auto max-w-site px-5 pb-8 sm:px-8" aria-label="<?= e($eyebrow) ?>">
            <aside class="reveal rounded-4xl border border-cream-300 bg-cream-100 p-6 sm:p-8 lg:p-10">
                <div class="grid gap-8 lg:grid-cols-12 lg:items-start">
                    <div class="<?= $facts ? 'lg:col-span-7' : 'lg:col-span-12' ?>">
                        <p class="eyebrow inline-flex items-center gap-2 text-ivy">
                            <span class="h-2 w-2 rounded-full bg-leaf" aria-hidden="true"></span>
                            <?= e($eyebrow) ?>
                        </p>
                        <h2 class="mt-3 font-serif text-2xl font-light leading-snug tracking-tight text-ink sm:text-3xl"><?= e($heading) ?></h2>
                        <p class="mt-3 text-[16px] leading-relaxed text-ink-soft"><?= e($summary) ?></p>
                    </div>
                    <?php if ($facts): ?>
                        <dl class="grid gap-4 border-t border-cream-300 pt-5 sm:grid-cols-2 lg:col-span-5 lg:border-l lg:border-t-0 lg:pl-8 lg:pt-0">
                            <?php foreach ($facts as [$label, $value]): ?>
                                <div>
                                    <dt class="text-[11px] font-bold uppercase tracking-[0.16em] text-ink-mute"><?= e($label) ?></dt>
                                    <dd class="mt-1 text-[14.5px] font-medium leading-snug text-ink"><?= e($value) ?></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    <?php endif; ?>
                </div>
            </aside>
        </section>
        <?php
    }
}

if (!function_exists('render_faq_section')) {
    /**
     * Render a consistent FAQ accordion section with phone & crisis support.
     *
     * @param string      $title   Section heading
     * @param string      $topic   Topic phrase for "Have questions about {topic}?"
     * @param array       $faqs    Array of [question, answer] pairs
     * @param array       $site    Global $site config
     * @param string      $id      Anchor ID
     * @param string      $bg      Background utility class
     * @param array|null  $cta     Optional [label, href] link
     */
    function render_faq_section(string $title, string $topic, array $faqs, array $site, string $id = 'faq', string $bg = 'bg-white', ?array $cta = null): void
    {
        if (!$faqs) {
            return;
        }
        ?>
        <section id="<?= e($id) ?>" class="scroll-mt-28 border-y border-cream-200 <?= e($bg) ?>" aria-labelledby="<?= e($id) ?>-title">
            <div class="mx-auto grid max-w-site gap-10 px-5 py-14 sm:px-8 lg:grid-cols-12 lg:gap-16 lg:py-20">
                <div class="lg:col-span-4">
                    <p class="eyebrow reveal text-clay">Questions &amp; Answers</p>
                    <h2 id="<?= e($id) ?>-title" class="reveal mt-5 font-serif text-4xl font-light leading-[1.1] tracking-tight sm:text-5xl"><?= e($title) ?></h2>
                    <p class="reveal mt-6 text-[16.5px] leading-relaxed text-ink-soft">
                        Have questions about <?= e($topic) ?>? Call our Wichita office at <a href="<?= e($site['phone_href']) ?>" class="font-semibold text-ink underline underline-offset-4"><?= e($site['phone']) ?></a> or <a href="<?= e($site['schedule_url']) ?>" target="_blank" rel="noopener" class="font-semibold text-ink underline underline-offset-4">schedule an appointment online</a>.
                    </p>
                    <?php if ($cta): ?>
                        <a href="<?= e($cta[1]) ?>" class="reveal btn-ghost mt-6"><?= e($cta[0]) ?></a>
                    <?php endif; ?>
                    <div class="reveal mt-8 rounded-3xl border border-clay/30 bg-clay-soft/40 p-5 text-[14.5px] leading-relaxed text-ink-soft">
                        <strong class="font-semibold text-ink">In crisis?</strong> Call or text <a href="tel:988" class="font-semibold text-ink underline underline-offset-4">988</a>, call COMCARE at <a href="tel:+13166607500" class="font-semibold text-ink underline underline-offset-4">316-660-7500</a> (24/7, Sedgwick County), or call <a href="tel:911" class="font-semibold text-ink underline underline-offset-4">911</a>.
                    </div>
                </div>
                <div class="divide-y divide-cream-200 border-y border-cream-200 lg:col-span-8">
                    <?php foreach ($faqs as $i => [$q, $a]): ?>
                        <details class="faq group reveal" <?= $i === 0 ? 'open' : '' ?>>
                            <summary class="flex cursor-pointer list-none items-start justify-between gap-6 py-6 font-serif text-xl leading-snug sm:text-2xl">
                                <?= e($q) ?>
                                <span class="mt-1 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-cream-300 text-base transition group-open:rotate-45" aria-hidden="true">+</span>
                            </summary>
                            <p class="max-w-2xl pb-6 text-[16px] leading-relaxed text-ink-soft"><?= e($a) ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}

if (!function_exists('faq_schema_node')) {
    function faq_schema_node(array $faqs): array
    {
        return [
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(fn ($qa) => [
                '@type'          => 'Question',
                'name'           => $qa[0],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => $qa[1],
                ],
            ], $faqs),
        ];
    }
}

if (!function_exists('breadcrumb_schema_node')) {
    /**
     * @param array  $items    [[label, path], ...]
     * @param string $base_url
     */
    function breadcrumb_schema_node(array $items, string $base_url): array
    {
        $elements = [];
        foreach (array_values($items) as $idx => [$label, $path]) {
            $itemUrl = str_starts_with($path, 'http') ? $path : rtrim($base_url, '/') . $path;
            $elements[] = [
                '@type'    => 'ListItem',
                'position' => $idx + 1,
                'name'     => $label,
                'item'     => $itemUrl,
            ];
        }
        return [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $elements,
        ];
    }
}

if (!function_exists('render_schema_graph')) {
    function render_schema_graph(array $graph): void
    {
        echo "<script type=\"application/ld+json\">\n";
        echo json_encode([
            '@context' => 'https://schema.org',
            '@graph'   => $graph,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        echo "\n</script>\n";
    }
}
