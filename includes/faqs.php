<?php
/**
 * FAQ page content, grouped by topic.
 * ------------------------------------------------------------------
 * Answers are taken from the service and insurance pages so the site says one
 * thing. If you change an answer here, update it on its service page too.
 *
 * Each group: id (anchor), title, link [label, url] to the full page (or null), items [[q, a], ...].
 * Requires includes/config.php ($site, $common_faqs).
 */

$faq_groups = [

    [
        'id'    => 'getting-started',
        'title' => 'Getting started',
        'link'  => null,
        'items' => [
            ['How do I know if therapy is right for me?', 'If something is weighing on you — stress, worry, low mood, a loss, a relationship, or just feeling stuck — that’s reason enough to talk to someone. You don’t need a diagnosis or a crisis to start. Our team will help you figure out the best next step, whether that’s therapy, medication management, an assessment, or a combination.'],
            $common_faqs['start'],
            ['Do you offer telehealth?', 'Yes. Many of our therapists see clients both in person at our Wichita office and by telehealth, and some offer telehealth only. Ask our team which option fits you best when you reach out.'],
            ['Do you see children and teens?', 'Yes. ANew gladly welcomes children and their families, adolescents and adults. For younger children we also offer play therapy, which helps kids express what they can’t yet put into words.'],
            ['Is therapy confidential?', 'Therapy is a professional, confidential process. Your therapist will walk you through confidentiality and its legal limits at your first session so you know exactly what to expect.'],
            ['Where is ANew located?', 'Our office is at ' . $site['street'] . ', ' . $site['city'] . ', ' . $site['region'] . ' ' . $site['postal'] . '. Call us at ' . $site['phone'] . ' with any questions.'],
        ],
    ],

    [
        'id'    => 'insurance',
        'title' => 'Insurance & payment',
        'link'  => ['Insurance & payment details', '/insurance/'],
        'items' => [
            ['Do you accept my insurance?', 'ANew is contracted with many major plans, including Aetna, Ambetter, Blue Cross Blue Shield, Cigna, Healthy Blue, Sunflower Health Plan, TriWest, UMR and UnitedHealthcare. Each provider is in network with different plans, so call us at ' . $site['phone'] . ' and we’ll check for you.'],
            ['Do you accept KanCare (Kansas Medicaid)?', 'Yes — many of our therapists are in network with KanCare plans, including Healthy Blue, Sunflower Health Plan and United Community Plan. Call us and we’ll match you with a provider who accepts yours.'],
            ['Do you accept TRICARE?', 'Yes. Several of our providers accept TRICARE, including our medication management provider. Call us and we’ll match you with one.'],
            ['Can I pay out of pocket?', 'Yes. ANew accepts cash, all major credit cards, CareCredit, health savings accounts (HSA) and flexible spending accounts (FSA) for co-payments and self-pay sessions. Call our office to learn about per-session self-pay rates.'],
            ['Is telehealth covered by insurance?', 'Many plans cover telehealth sessions the same way as in-person visits, but coverage varies. We recommend confirming with your insurance company before your first appointment.'],
        ],
    ],

    [
        'id'    => 'therapy',
        'title' => 'Therapy',
        'link'  => ['More about therapy', '/talk-therapy/'],
        'items' => [
            ['Can therapy be combined with medication?', 'Yes — and at ANew it’s coordinated. Our therapists and medication providers work side by side, so if medication could help, your care stays connected under one roof.'],
            ['What is EMDR?', 'Eye Movement Desensitization and Reprocessing. It’s an evidence-based therapy that helps the brain reprocess distressing memories so they lose their emotional charge. It’s widely used for trauma and PTSD, and can also help with anxiety, depression, grief, phobias and more.'],
            ['What ages is play therapy for?', 'Play therapy is most often used with younger children, roughly ages 3 to 12, though it can be adapted for older kids. Call us and we’ll help you decide whether play therapy or another approach is the best fit for your child.'],
        ],
    ],

    [
        'id'    => 'medication',
        'title' => 'Medication management',
        'link'  => ['More about medication management', '/mental-health-medication-management/'],
        'items' => [
            ['What is a PMHNP?', 'A Psychiatric Mental Health Nurse Practitioner is an advanced practice nurse with specialized training in mental health diagnosis, treatment, and psychopharmacology. At ANew, our PMHNPs combine that medical expertise with a holistic, person-centered approach to care.'],
            ['Do you treat children?', 'Yes. Our medication management services support both children and adults.'],
            ['How often will I have appointments?', 'After your initial evaluation, you’ll have regular follow-up appointments to monitor your progress and adjust medications as needed. How often depends on your treatment and how you’re doing.'],
        ],
    ],

    [
        'id'    => 'adhd',
        'title' => 'ADHD assessment',
        'link'  => ['More about ADHD assessment', '/adhd-assessment/'],
        'items' => [
            ['Do I need a referral for an ADHD assessment?', 'Yes. You’ll need a doctor’s or therapist’s referral to start the process. Fax it to ' . $site['fax'] . ' or email it to ' . $site['email'] . '.'],
            ['Can adults be assessed for ADHD?', 'Yes. We assess children, teens and adults. Many adults find that an assessment finally helps them understand years of struggle.'],
            ['What is the T.O.V.A. test?', 'The T.O.V.A. is a computerized, objective test of attention that helps clinicians assess, evaluate and treat ADHD. It’s one part of the assessment, alongside an intake with one of our trained providers.'],
        ],
    ],

    [
        'id'    => 'tms',
        'title' => 'TMS therapy',
        'link'  => ['More about TMS therapy', '/services/tms-therapy/'],
        'items' => [
            ['Is TMS the same as ECT (shock therapy)?', 'No. TMS uses focused magnetic pulses, not electrical current through the body. There’s no anesthesia, no seizure is induced, and there’s no memory loss. You can drive yourself to and from appointments.'],
            ['How many sessions will I need?', 'A typical course is five sessions a week for about six weeks, and many people need 30 to 36 sessions to feel relief. Your provider will tailor the plan to you.'],
            ['Does insurance cover TMS?', 'Many insurance plans cover TMS for depression when certain criteria are met — often after trying antidepressants that didn’t help enough. Our team will help check your coverage before treatment begins. We also accept CareCredit, HSA and FSA.'],
        ],
    ],

];
