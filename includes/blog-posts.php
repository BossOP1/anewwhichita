<?php
/**
 * Blog posts
 * ------------------------------------------------------------------
 * Newest first. Each post also needs a page at blog/{slug}/index.php that sets
 * $slug and requires includes/blog-bootstrap.php (copy an existing one).
 * build.php picks up every blog/{slug}/index.php on its own.
 *
 * Fields:
 *   title, excerpt  – shown on the listing card and used for SEO
 *   date            – YYYY-MM-DD
 *   author          – byline
 *   category        – one short label
 *   image           – path under /assets/images/
 *   read_minutes    – rough reading time
 *   related         – condition slugs to link at the end of the post
 *   body            – HTML. Use <h2>, <h3>, <p>, <ul>, <blockquote>, <a>.
 */

$blog_posts = [

    'stress-or-anxiety-how-to-tell-the-difference' => [
        'title'        => 'Stress or Anxiety? How to Tell the Difference',
        'excerpt'      => 'Everyone feels stressed sometimes. But when worry sticks around after the pressure is gone, it may be anxiety. Here’s how to tell the two apart, and when it’s worth talking to someone.',
        'date'         => '2026-12-09',
        'author'       => 'The ANew Mental Health Team',
        'category'     => 'Anxiety & Stress',
        'image'        => '/assets/images/people/stress.jpg',
        'read_minutes' => 5,
        'related'      => ['anxiety', 'stress'],
        'body'         => <<<'HTML'
<p>A deadline at work, a sick child, a tight month with the bills. Stress is part of life, and in small doses it can even help us focus and get things done. Anxiety can feel a lot like stress from the inside, which is why the two are so easy to mix up. Knowing the difference can help you decide what kind of support you need.</p>

<h2>What stress usually looks like</h2>
<p>Stress is a response to something specific happening <em>now</em>. You can usually name the cause, and the feeling tends to ease once the situation passes.</p>
<ul>
    <li>It’s tied to a clear trigger: a project, a move, a conflict, a busy season.</li>
    <li>It may bring irritability, tension, trouble sleeping or feeling stretched thin.</li>
    <li>It lifts when the pressure lifts: the project ships, the move is done.</li>
</ul>

<h2>What anxiety usually looks like</h2>
<p>Anxiety tends to linger even when there’s no clear threat, or it stays out of proportion to what is actually going on. It often looks ahead to “what if” rather than at “what is.”</p>
<ul>
    <li>Worry that’s hard to switch off, even when things are going fine.</li>
    <li>Physical signs such as a racing heart, tight chest, upset stomach or restlessness.</li>
    <li>Avoiding places, people or tasks because of how they make you feel.</li>
    <li>Feelings that last for weeks or months and start to shape your day.</li>
</ul>

<blockquote>A helpful question: <strong>if the stressful thing went away tomorrow, would the feeling go with it?</strong> If the answer is “probably not,” it may be worth a closer look.</blockquote>

<h2>Small things that help with both</h2>
<p>Whether it’s stress or anxiety, a few everyday habits can take the edge off:</p>
<ul>
    <li><strong>Slow your breathing.</strong> Try breathing in for four counts and out for six, for a minute or two.</li>
    <li><strong>Move your body.</strong> A short walk outside can help reset your nervous system.</li>
    <li><strong>Protect your sleep.</strong> Keep regular hours and put screens down before bed.</li>
    <li><strong>Talk it out.</strong> Naming what you feel to someone you trust can make it smaller.</li>
</ul>

<h2>When to reach out</h2>
<p>Consider talking with a professional if worry or tension is getting in the way of work, school, sleep or relationships, if you’re avoiding things you used to enjoy, or if you’ve felt this way most days for a few weeks. You don’t need a diagnosis or a crisis to start. Many people come to us simply because something doesn’t feel right.</p>
<p>At ANew, our therapists and medication providers work with children, teens and adults in Wichita who are dealing with anxiety and stress. Together we’ll find what helps you.</p>

<p class="note"><strong>In crisis?</strong> If you or someone you love is thinking about suicide or self-harm, call or text <a href="tel:988">988</a> (Suicide &amp; Crisis Lifeline) or call 911 right away.</p>
HTML,
    ],

];
