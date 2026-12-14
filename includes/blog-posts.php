<?php
/**
 * Blog posts
 * ------------------------------------------------------------------
 * Newest first. Each post also needs a page at blog/{slug}/index.php that sets
 * $slug and requires includes/blog-bootstrap.php (copy an existing one).
 * build.php picks up every blog/{slug}/index.php on its own.
 */

$blog_posts = [

    'stress-or-anxiety-how-to-tell-the-difference' => [

        'seo_description' => 'Stress usually eases when the pressure does. Anxiety can stay. How to tell them apart, and when it is worth talking to someone.',
        'title'        => 'Stress or Anxiety? How to Tell the Difference',
        'excerpt'      => 'Everyone feels stressed sometimes. But when worry sticks around after the pressure is gone, it may be anxiety. Here’s how to tell the two apart, and when it’s worth talking to someone in Wichita.',
        'date'         => '2026-12-09',
        'author'       => 'The ANew Wichita Team',
        'category'     => 'Anxiety & Stress',
        'image'        => '/assets/images/people/stress.jpg',
        'image_alt'    => 'A person taking a quiet pause outdoors while managing stress and anxiety',
        'read_minutes' => 5,
        'related'      => ['anxiety', 'stress'],
        'tldr_title'   => 'Stress vs. Anxiety: The Quick Answer',
        'tldr_summary' => 'Stress is a short-term response to an identifiable external trigger (like a deadline or family illness) that eases once the pressure lifts. Anxiety is persistent, future-focused worry or physical tension that lingers even when nothing immediate is wrong. If worry disrupts your sleep, work, or relationships for more than a few weeks, talk therapy or medication management in Wichita can help.',
        'tldr_points'  => [
            'Stress has a clear, present trigger and fades when the stressor resolves.',
            'Anxiety lingers without an obvious cause and centers on "what if" scenarios.',
            'Both respond well to evidence-based therapy, grounding skills, and coordinated clinical care.',
            'At ANew Wichita (8080 E Central Ave, Wichita), therapists and PMHNPs see children, teens, and adults in person and via Kansas telehealth.',
        ],
        'faqs'         => [
            ['How do I know if my stress has turned into an anxiety disorder?', 'A helpful test is asking whether your symptoms disappear when the stressful event ends. If racing thoughts, tight chest, or sleep disruption persist for weeks without a clear trigger—or lead you to avoid daily activities—an evaluation for anxiety is a smart next step.'],
            ['Can ANew treat both chronic stress and clinical anxiety in Wichita?', 'Yes. Our licensed therapists in East Wichita and via Kansas telehealth use CBT, mindfulness, EMDR, and solution-focused strategies, and our PMHNPs provide psychiatric medication management when additional support is helpful.'],
            ['Do I need a diagnosis before booking an appointment at ANew?', 'No. You do not need a formal diagnosis to start therapy or talk with our team at (316) 260-3777.'],
        ],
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
<p>At ANew, our <a href="/talk-therapy/">therapists</a> and <a href="/mental-health-medication-management/">medication providers</a> work with children, teens and adults in Wichita who are dealing with <a href="/conditions/anxiety/">anxiety</a> and <a href="/conditions/stress/">stress</a>. Together we’ll find what helps you.</p>

<p class="note"><strong>In crisis?</strong> If you or someone you love is thinking about suicide or self-harm, call or text <a href="tel:988">988</a> (Suicide &amp; Crisis Lifeline), call COMCARE Crisis Services at <a href="tel:+13166607500">316-660-7500</a> (Sedgwick County, 24/7), or call 911 right away.</p>
HTML,
    ],

    'tms-therapy-vs-antidepressants-wichita-guide' => [

        'seo_title' => 'TMS vs. Antidepressants: A Wichita Guide | ANew',

        'seo_description' => 'How TMS and antidepressants differ: what each involves, common side effects, time commitment, and questions to ask your provider.',
        'title'        => 'TMS Therapy vs. Antidepressants: How to Know When It’s Time for a New Option in Wichita',
        'excerpt'      => 'Tried two or more antidepressants without lasting relief—or tired of medication side effects? Learn how FDA-cleared Magstim TMS therapy compares to antidepressants in Wichita, KS.',
        'date'         => '2026-12-07',
        'author'       => 'The ANew Wichita Team',
        'category'     => 'TMS & Depression Care',
        'image'        => '/assets/images/tms/magstim-horizon-3-clinic-room.jpg',
        'image_alt'    => 'Magstim Horizon 3.0 TMS Therapy chair and StimGuide Pro navigation system inside ANew Wichita in East Wichita',
        'read_minutes' => 7,
        'related'      => ['depression', 'anxiety'],
        'tldr_title'   => 'TMS Therapy vs. Antidepressants at a Glance',
        'tldr_summary' => 'Transcranial Magnetic Stimulation (TMS) is an FDA-cleared, non-invasive, medication-free depression treatment that uses focused magnetic pulses—unlike antidepressants, which circulate chemically throughout the entire body. In Wichita, ANew Wichita delivers Magstim Horizon 3.0 TMS with StimGuide 3D neuronavigation for adults and teens (ages 15–21) whose depression has not fully responded to medication or who cannot tolerate medication side effects.',
        'tldr_points'  => [
            'Antidepressants are typically the first-line medication option, but roughly 1 in 3 people experience treatment-resistant depression.',
            'TMS targets underactive mood networks in the left prefrontal cortex without systemic side effects like weight gain, fatigue, or brain fog.',
            'Theta burst TMS protocols deliver stimulation in about 3 minutes per visit, 5 days a week for roughly 6 weeks (30–36 total sessions).',
            'You remain awake during TMS, require no anesthesia, and can drive yourself back to work or school in Wichita right after each session.',
            'Most major commercial insurance plans and TRICARE cover TMS when prior medication criteria are met, and CareCredit, HSA, and FSA are also accepted.',
        ],
        'faqs'         => [
            ['Do I have to stop taking my antidepressant to start TMS therapy in Wichita?', 'No. Many patients continue their current antidepressant and talk therapy while receiving TMS. At ANew Wichita, our Psychiatric Mental Health Nurse Practitioners and therapists coordinate directly with your TMS treatment plan.'],
            ['How many antidepressants do insurance companies require before covering TMS?', 'Most major insurers cover TMS for Major Depressive Disorder after a patient has tried and not achieved sufficient relief from two or more antidepressant medications (or experienced intolerable side effects). Our East Wichita team helps check your benefits before treatment starts.'],
            ['Is TMS therapy painful or anything like ECT (shock therapy)?', 'No. Unlike ECT, TMS uses gentle MRI-strength magnetic pulses—not electrical current—and requires no anesthesia, causes no seizures, and does not cause memory loss. Most people feel only a light tapping sensation on the scalp.'],
            ['Can teens receive TMS therapy at ANew Wichita?', 'Yes. Magstim TMS is FDA-cleared as an adjunct (add-on) treatment for Major Depressive Disorder in adolescents and young adults ages 15 to 21, as well as adults.'],
        ],
        'body'         => <<<'HTML'
<p>If you have been living with depression in Wichita, you may already know the frustrating cycle of starting an antidepressant, waiting four to six weeks to see whether it helps, adjusting the dose, or switching to a different prescription because the side effects were harder to live with than the symptoms. When two or more medications fail to lift the heaviness, clinicians often call this <strong>treatment-resistant depression</strong>—and it is far more common than most people realize.</p>
<p>The good news is that running out of patience with prescriptions does not mean you are out of options. <a href="/services/tms-therapy/">TMS Therapy (Transcranial Magnetic Stimulation)</a> is an FDA-cleared, non-medication treatment now available right here in East Wichita at ANew Wichita. Understanding how TMS compares to antidepressant medication can help you and your provider decide whether it is time to explore a new path forward.</p>

<h2>Why Antidepressants Don’t Always Work for Everyone</h2>
<p>Oral antidepressants—including SSRIs, SNRIs, atypical antidepressants, and mood stabilizers—play a vital role in mental health care. At ANew, our <a href="/mental-health-medication-management/">psychiatric medication management</a> providers work carefully with children, teens, and adults to find medications that restore balance.</p>
<p>Still, large clinical trials such as the landmark STAR*D study have shown that roughly a third of patients with Major Depressive Disorder do not achieve full remission even after trying multiple antidepressant medications. Others feel partial improvement but experience side effects that make long-term use difficult:</p>
<ul>
    <li>Daytime drowsiness, emotional blunting, or persistent fatigue</li>
    <li>Weight changes or digestive discomfort</li>
    <li>Sexual side effects or sleep disruption</li>
    <li>Drug interactions with other medical prescriptions</li>
</ul>
<p>Because pills travel through the bloodstream to the entire body before reaching the brain, systemic side effects are difficult to avoid completely. TMS approaches mood regulation from an entirely different direction.</p>

<h2>What Is TMS Therapy and How Does It Work?</h2>
<p><strong>Transcranial Magnetic Stimulation (TMS)</strong> is a non-invasive, FDA-cleared therapy that uses focused magnetic pulses—similar in strength to an MRI machine—to gently stimulate the left dorsolateral prefrontal cortex, an area at the front of the brain involved in mood regulation that is frequently underactive in people experiencing <a href="/conditions/depression/">depression</a>.</p>
<p>Rather than altering brain chemistry across the entire body, TMS encourages targeted neural circuits to fire and reconnect naturally over a series of outpatient sessions. At ANew Wichita’s office at <strong>8080 E Central Ave, Suite 190 in Wichita</strong>, treatments are delivered on the <strong>Magstim Horizon 3.0</strong> system equipped with <strong>StimGuide Pro 3D neuronavigation</strong>.</p>
<p>Precision matters when stimulating brain networks. Instead of estimating coil placement by eye alone, StimGuide uses an optical camera to track your head and coil position in real time so your clinician targets the exact same individualized coordinates at every single appointment.</p>

<h2>Side-by-Side Comparison: TMS Therapy vs. Antidepressants</h2>
<p>Many patients ask whether they have to choose one or the other. In reality, TMS can be used either alongside your existing care or as a medication-free path when prescriptions have fallen short. Here is how the two compare:</p>

<table>
    <thead>
        <tr>
            <th>Feature</th>
            <th>Antidepressant Medications</th>
            <th>Magstim TMS Therapy at ANew</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>How it works</strong></td>
            <td>Systemic medication altering neurotransmitters throughout the body</td>
            <td>Targeted magnetic pulses stimulating underactive mood networks in the brain</td>
        </tr>
        <tr>
            <td><strong>FDA clearance</strong></td>
            <td>FDA-approved for depression and related mood/anxiety conditions</td>
            <td>FDA-cleared for adult Major Depressive Disorder since 2008; adjunct clearance for ages 15–21 on Magstim</td>
        </tr>
        <tr>
            <td><strong>Common side effects</strong></td>
            <td>Possible weight changes, fatigue, GI upset, dry mouth, or sexual side effects</td>
            <td>Mild, temporary scalp tapping or brief headache that usually fades after week one</td>
        </tr>
        <tr>
            <td><strong>Daily routine</strong></td>
            <td>Daily oral pill at home with periodic prescriber follow-ups</td>
            <td>5 short visits per week for ~6 weeks (30–36 sessions); theta burst stimulation takes ~3 minutes</td>
        </tr>
        <tr>
            <td><strong>Anesthesia or recovery</strong></td>
            <td>None, though tapering off certain meds requires medical supervision</td>
            <td>None—you stay fully awake and drive yourself back to work, home, or school immediately</td>
        </tr>
    </tbody>
</table>

<h2>What a Typical TMS Schedule Looks Like in Wichita</h2>
<p>One concern busy Wichitaians and commuters from Andover, Derby, Bel Aire, or Maize often raise is time commitment. Standard TMS protocols typically last around 19 minutes, while newer <strong>theta burst stimulation (iTBS)</strong> delivers the therapeutic magnetic pulses in roughly <strong>3 minutes</strong>, plus a few minutes to get settled in the chair.</p>
<p>A typical course runs five days a week for about six weeks—usually <strong>30 to 36 total sessions</strong>. Because our East Wichita clinic sits right near Central Ave and Rock Rd, patients can easily stop by before work, during a lunch break, or after school pickup, sit comfortably while reading or chatting with our TMS technician, and drive straight back to their day with zero sedation or downtime.</p>

<h2>What Happens at Your First TMS Consultation &amp; Mapping Session?</h2>
<p>Starting TMS does not mean committing blindly on day one. Your first visit at ANew is a collaborative evaluation where our team reviews your depression history, previous antidepressant trials, current prescriptions, and safety screening questions (such as checking for metal implants in the head or a history of seizures).</p>
<p>Once insurance authorization is confirmed, your initial mapping session determines two personalized measurements: the exact prefrontal target location using <strong>StimGuide Pro 3D neuronavigation</strong> and your individual motor threshold—the gentle pulse strength needed for comfortable, effective stimulation. Every follow-up session builds on those exact measurements, and our team checks in weekly on your mood, sleep, energy, and focus.</p>

<h2>5 Signs It May Be Time to Ask About TMS</h2>
<p>How do you know when to have a conversation about <a href="/treatment-resistant-depression-wichita-ks/">treatment-resistant depression care</a>? Consider scheduling a consultation if any of these sound familiar:</p>
<ol>
    <li><strong>You have tried two or more antidepressants</strong> at therapeutic doses without lasting relief.</li>
    <li><strong>Medication side effects made you stop</strong> or switch prescriptions before you could feel better.</li>
    <li><strong>Talk therapy helps you cope,</strong> yet a heavy physical fog or low energy still lingers day after day.</li>
    <li><strong>You prefer a non-medication option</strong> or want a treatment that does not interact with other prescriptions.</li>
    <li><strong>You want coordinated care under one roof</strong> where your therapist, PMHNP, and TMS team communicate directly.</li>
</ol>

<h2>Does Insurance Cover TMS Therapy in Kansas?</h2>
<p>Yes—most commercial insurance plans and TRICARE cover TMS therapy for Major Depressive Disorder when medical necessity criteria are met, which typically includes documented history of depression and prior antidepressant trials. Before treatment begins, ANew’s administrative and billing team verifies your benefits and reviews any out-of-pocket costs upfront. For patients paying out of pocket or covering deductibles, we also accept <strong>HSA, FSA, major credit cards, and CareCredit</strong>.</p>

<h2>Why Choose ANew Wichita for TMS in Wichita?</h2>
<p>Some clinics treat TMS as a standalone procedure disconnected from the rest of your mental health story. At ANew, our North Star is simple: <em>we exist because people matter.</em> When you explore TMS with us, you are supported by a full-service Wichita team—licensed therapists who know trauma, grief, couples, and family systems, Psychiatric Mental Health Nurse Practitioners who understand complex medication histories, and caring TMS coordinators like Hannah Dusenbery who walk with you through every step.</p>
<p>Not sure whether you are a candidate? Take our quick <a href="/services/tms-therapy/#quiz">TMS self-check quiz</a>, call our office at <a href="tel:+13162603777">(316) 260-3777</a>, or <a href="https://anewwichita.clientsecure.me/contact-widget" target="_blank" rel="noopener">schedule a consultation online</a> to speak with our Wichita team.</p>

<p class="note"><strong>In crisis or need immediate support?</strong> Call or text <a href="tel:988">988</a> (Suicide &amp; Crisis Lifeline), call Sedgwick County COMCARE Crisis Services 24/7 at <a href="tel:+13166607500">316-660-7500</a>, or call <a href="tel:911">911</a>.</p>
HTML,
    ],

    'how-to-find-therapist-or-psychiatrist-wichita-kancare-guide' => [

        'seo_title' => 'How to Find a Therapist in Wichita: KanCare Guide | ANew',

        'seo_description' => 'How to find a therapist or psychiatric provider in Wichita, what KanCare covers, and what to ask before you book a first appointment.',
        'title'        => 'How to Find the Right Therapist or Medication Provider in Wichita (Including KanCare & Insurance Tips)',
        'excerpt'      => 'Confused by credentials like LCMFT, LSCSW, LPC, and PMHNP—or wondering which Wichita mental health clinics take KanCare, BCBS, or TRICARE? Here is your step-by-step guide.',
        'date'         => '2026-12-03',
        'author'       => 'The ANew Wichita Team',
        'category'     => 'Wichita Care Guide',
        'image'        => '/assets/images/office/waiting-room.jpg',
        'image_alt'    => 'The warm, home-like waiting room at ANew Wichita at 8080 E Central Ave in Wichita, Kansas',
        'read_minutes' => 7,
        'related'      => ['anxiety', 'adhd', 'child', 'trauma'],
        'tldr_title'   => 'How to Choose Mental Health Care in Wichita: Quick Guide',
        'tldr_summary' => 'Start by matching your primary need to the right provider type: licensed therapists (LPC, LMFT, LCMFT, LSCSW) lead talk therapy, EMDR, and play therapy, while Psychiatric Mental Health Nurse Practitioners (PMHNP-BC) diagnose and prescribe psychiatric medication. In Wichita, ANew Wichita accepts Aetna, Ambetter, Blue Cross Blue Shield, Cigna, TRICARE/TriWest, UMR, UnitedHealthcare, and all three KanCare Medicaid plans—plus $30 self-pay intern counseling.',
        'tldr_points'  => [
            'You do not need to know your diagnosis or clinician credentials before calling—our intake team matches you.',
            'Therapists vs. PMHNPs: therapists provide weekly counseling; PMHNPs evaluate symptoms and manage prescriptions.',
            'KanCare coverage: ANew has providers in-network with Healthy Blue, Sunflower Health Plan, and UnitedHealthcare Community Plan.',
            'Military & Veterans: TRICARE and TriWest are accepted, with veteran-experienced clinicians on staff.',
            'Care is available in person at 8080 E Central Ave, Suite 190 (East Wichita) and statewide across Kansas via telehealth.',
        ],
        'faqs'         => [
            ['Which KanCare Medicaid plans does ANew Wichita accept in Wichita?', 'Multiple ANew therapists are in-network with all three Kansas KanCare managed care plans: Healthy Blue, Sunflower Health Plan, and UnitedHealthcare Community Plan. Call (316) 260-3777 so we can match you with an in-network clinician who has openings.'],
            ['What is the difference between a therapist and a PMHNP?', 'A licensed therapist (LPC, LMFT, LCMFT, LSCSW) specializes in counseling modalities such as CBT, EMDR, couples therapy, and play therapy. A Psychiatric Mental Health Nurse Practitioner (APRN, PMHNP-BC) is an advanced practice medical provider who performs psychiatric evaluations and prescribes and monitors medications.'],
            ['How much does therapy cost without insurance at ANew Wichita?', 'ANew accepts cash, major credit cards, HSA, FSA, and CareCredit, and offers $30 per session self-pay counseling with supervised master’s-level counselor interns. Every self-pay client also receives a Good Faith Estimate under federal guidelines.'],
            ['Can I do telehealth therapy from anywhere in Kansas?', 'Yes. Most ANew therapists and medication providers offer HIPAA-secure telehealth appointments to clients across Kansas, including rural communities outside Sedgwick County.'],
        ],
        'body'         => <<<'HTML'
<p>Deciding to reach out for mental health support is hard enough on its own. Once you finally open a search bar in Wichita, you are suddenly met with a wall of acronyms—LPC, LCMFT, LSCSW, PMHNP-BC, EMDR, T.O.V.A., KanCare—and long clinic waitlists that leave many people giving up before they ever book a first visit.</p>
<p>You shouldn’t have to decode healthcare jargon just to get help. Whether you live in East Wichita, West Wichita, Derby, Andover, Maize, or a rural Kansas town looking for telehealth, this step-by-step guide walks through how to match your needs to the right clinician and verify your insurance without the guesswork.</p>

<h2>Step 1: Start With What You’re Experiencing—Not a Clinical Label</h2>
<p>Many people delay scheduling because they aren’t sure whether they need <a href="/talk-therapy/">talk therapy</a>, <a href="/mental-health-medication-management/">psychiatric medication management</a>, an <a href="/adhd-assessment/">ADHD assessment</a>, or <a href="/services/tms-therapy/">TMS therapy</a>. At ANew Wichita, you don’t have to figure that out alone—our <a href="/#next-step">Find Your Next Step tool</a> and our front-desk team are built to guide you from plain-language symptoms to the right care.</p>
<p>As a helpful starting framework:</p>
<ul>
    <li><strong>Choose Talk Therapy first</strong> if you want a consistent space to process anxiety, grief, trauma, burnout, parenting stress, relationship conflict, or patterns you feel stuck in.</li>
    <li><strong>Choose Medication Management first</strong> if your symptoms—such as severe depression, panic attacks, bipolar mood swings, postpartum distress, or adult ADHD—feel physically overwhelming or haven’t improved with lifestyle changes alone.</li>
    <li><strong>Consider Combined Care</strong> when both emotional support and medical stabilization would help. Having your therapist and PMHNP under the same roof means they actually talk to each other.</li>
    <li><strong>Start with Specialized Modalities</strong> such as <a href="/emdr-therapy/">EMDR trauma therapy</a> for painful memories/PTSD, <a href="/play-therapy/">play therapy</a> for kids ages 3–12, or <a href="/adhd-assessment/">T.O.V.A. testing</a> (with a doctor or therapist referral) for objective ADHD evaluation.</li>
</ul>

<h2>Step 2: Understand Wichita Mental Health Credentials</h2>
<p>Seeing a long list of letters after a provider’s name can feel intimidating, but each credential simply tells you what training that clinician brings to the table:</p>

<table>
    <thead>
        <tr>
            <th>Credential</th>
            <th>Full Title</th>
            <th>Primary Focus at ANew</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>APRN, PMHNP-BC</strong></td>
            <td>Psychiatric Mental Health Nurse Practitioner</td>
            <td>Diagnostic psychiatric evaluations and medication management for children, teens, and adults (Ashley Ludlum &amp; Irene Keny)</td>
        </tr>
        <tr>
            <td><strong>LCMFT / LMFT</strong></td>
            <td>Licensed (Clinical) Marriage &amp; Family Therapist</td>
            <td>Individual, couples, adolescent, and family systems therapy (Wes Smothermon, Sid Mead, Christina Orrison)</td>
        </tr>
        <tr>
            <td><strong>LSCSW</strong></td>
            <td>Licensed Specialist Clinical Social Worker</td>
            <td>Trauma-informed therapy, perinatal/postpartum support, anxiety, depression, and youth care (Sierra Fair, Barb Meyer)</td>
        </tr>
        <tr>
            <td><strong>LPC</strong></td>
            <td>Licensed Professional Counselor</td>
            <td>CBT, Gottman couples counseling, addiction recovery, grief, burnout, and youth therapy (Chuck Edwards, Katlynn Miller, Lucas Shryock, Jeremiah Coon, Grace Henderson)</td>
        </tr>
        <tr>
            <td><strong>Counselor Intern</strong></td>
            <td>Master’s-Level Clinical Intern (Supervised)</td>
            <td>Affordable <strong>$30 per session</strong> self-pay counseling under licensed clinical supervision (Katrina Amrine, Honora Cummings)</td>
        </tr>
    </tbody>
</table>

<h2>Step 3: Check Your Insurance—Including KanCare and TRICARE</h2>
<p>Because insurance paneling varies by individual clinician—not just by clinic—this is where most Wichita families hit snags. At ANew Wichita, our practice is contracted with major plans including <strong>Aetna, Ambetter, Blue Cross Blue Shield, Cigna, UMR, UnitedHealthcare, TRICARE / TriWest</strong>, and all three <strong>KanCare (Kansas Medicaid)</strong> plans: <strong>Healthy Blue, Sunflower Health Plan, and UnitedHealthcare Community Plan</strong>.</p>
<p>Here is how to verify coverage smoothly:</p>
<ol>
    <li><strong>Browse our interactive <a href="/insurance/">Insurance &amp; Payment Plan Finder</a></strong> or our dedicated <a href="/kancare-therapist-wichita-ks/">KanCare Providers page</a> to see which clinicians accept your exact card.</li>
    <li><strong>Ask about TRICARE and veteran-focused care:</strong> If you are connected to McConnell Air Force Base or are a veteran in Sedgwick County, clinicians like Army veteran Irene Keny, PMHNP-BC, retired military therapist Sid Mead, LCMFT, Ashley Ludlum, PMHNP-BC, Wes Smothermon, LCMFT, and Barb Meyer, LSCSW accept TRICARE.</li>
    <li><strong>Explore self-pay and CareCredit options:</strong> If you have a high-deductible plan or no insurance, ask about our <strong>$30 per session counselor interns</strong>, HSA/FSA payment, CareCredit financing, and upfront Good Faith Estimates.</li>
</ol>

<h2>Step 4: Decide Between East Wichita In-Person Care and Kansas Telehealth</h2>
<p>Location and environment matter more than people think when you are already feeling anxious or stretched thin. ANew’s office at <strong>8080 E Central Ave, Suite 190, Wichita, KS 67206</strong> (near Central &amp; Rock Rd) was intentionally designed by co-founders Wes and Cari Smothermon to feel warm, quiet, and home-like—surrounded by trees, natural light, coffee in the hallway, and even a puzzle in the lobby.</p>
<p>For families commuting from <a href="/andover-ks-mental-health/">Andover</a>, <a href="/derby-ks-mental-health/">Derby</a>, <a href="/bel-aire-kechi-ks-mental-health/">Bel Aire</a>, or <a href="/college-hill-eastborough-wichita-mental-health/">College Hill</a>, our East Central location is a quick drive. And if driving across town isn’t realistic—or you live elsewhere in Kansas—our <a href="/telehealth-therapy-kansas/">telehealth therapy and medication visits</a> let you meet securely from home, work, or a dorm room.</p>

<h2>Step 5: Look for Whole-Person Fit and Values Alignment</h2>
<p>Research consistently shows that the therapeutic relationship—feeling genuinely heard, respected, and safe—is one of the strongest predictors of healing. Take five minutes on our <a href="/meet-our-team/">Meet Our Team directory</a> to filter by condition and read each clinician’s real story. Whether you are a parent looking for play therapy, a couple wanting Gottman Method tools, a new mom navigating postpartum anxiety, or someone hoping for optional Christian faith integration, fit comes first.</p>

<h2>Step 6: What to Expect During Your First Appointment at ANew</h2>
<p>Knowing what happens after you click schedule takes away much of the first-visit anxiety. Once you submit our <a href="https://anewwichita.clientsecure.me/contact-widget" target="_blank" rel="noopener">SimplePractice intake</a> or call our front desk, Judy, Laurie, Denise, or Cari will follow up to confirm your insurance benefits, verify whether you prefer East Wichita in-person visits or Kansas telehealth, and pair you with a clinician whose schedule and specialties match yours.</p>
<p>Your first 50-minute therapy session or psychiatric intake isn’t a test—it’s a relaxed conversation. Your provider will ask what brought you in, listen to your goals, review confidentiality, and outline a realistic pace forward. If you are seeking care for a child or teen, parents are included in building a supportive plan from day one, and if medication or <a href="/services/tms-therapy/">TMS therapy</a> could complement counseling, your providers coordinate internally without making you start over somewhere new.</p>

<h2>Quick Checklist Before You Reach Out</h2>
<ul>
    <li>Have your insurance card (including KanCare or TRICARE ID) handy so our billing team can verify network status.</li>
    <li>Jot down two or three symptoms or goals you want to share (for example, better sleep, fewer panic episodes, or relationship repair).</li>
    <li>Check whether you prefer morning, afternoon, in-person East Wichita, or virtual Kansas telehealth appointments.</li>
    <li>Remember: if you are booking an <a href="/adhd-assessment/">ADHD assessment</a>, ask your primary care doctor or current therapist to fax a referral to (316) 260-9382 or email info@anewwichita.com.</li>
</ul>

<p>Ready to take the next step? Call our friendly front office at <a href="tel:+13162603777">(316) 260-3777</a> or schedule directly through our <a href="https://anewwichita.clientsecure.me/contact-widget" target="_blank" rel="noopener">SimplePractice appointment form</a> and we will match you with the right Wichita provider.</p>

<p class="note"><strong>In crisis?</strong> Call or text <a href="tel:988">988</a> (Suicide &amp; Crisis Lifeline), call Sedgwick County COMCARE Crisis Services 24/7 at <a href="tel:+13166607500">316-660-7500</a>, or call <a href="tel:911">911</a>.</p>
HTML,
    ],

];
