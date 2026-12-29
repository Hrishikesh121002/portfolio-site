<?php
declare(strict_types=1);
require dirname(__DIR__) . '/src/bootstrap.php';

$projects = $pdo->query('SELECT title, summary, stack, project_url, source_url, accent FROM projects WHERE featured=1 ORDER BY sort_order')->fetchAll();
$profile = [
    'name' => getenv('PORTFOLIO_NAME') ?: 'Hrishikesh Mudgal',
    'role' => getenv('PORTFOLIO_ROLE') ?: 'PHP & WordPress Developer',
    'location' => getenv('PORTFOLIO_LOCATION') ?: 'Vadodara, Gujarat, India',
    'email' => getenv('PORTFOLIO_EMAIL') ?: 'hrishikeshmudgal@gmail.com',
    'phone' => getenv('PORTFOLIO_PHONE') ?: '8160847179',
    'linkedin' => getenv('LINKEDIN_URL') ?: 'https://www.linkedin.com/in/hrishikesh-mudgal-9a58b0212',
    'github' => getenv('GITHUB_URL') ?: 'https://github.com/Hrishikesh121002',
];
$notice = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?><!doctype html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($profile['name']) ?> — <?= e($profile['role']) ?></title>
<meta name="description" content="<?= e($profile['name']) ?> is a PHP and WordPress developer from <?= e($profile['location']) ?>, focused on practical and user-friendly web experiences.">
<meta name="theme-color" content="#f6f6f3"><meta property="og:type" content="website">
<meta property="og:title" content="<?= e($profile['name']) ?> — Web Developer">
<meta property="og:description" content="PHP, WordPress and frontend web development.">
<link rel="canonical" href="<?= e(rtrim(getenv('SITE_URL') ?: 'http://localhost:8080', '/') . '/') ?>">
<link rel="preconnect" href="https://cdn.jsdelivr.net">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/site.css" rel="stylesheet">
<script src="assets/js/theme-init.js"></script>
</head>
<body>
<div class="progress-track"><span id="scroll-progress"></span></div><a class="skip-link" href="#main">Skip to content</a>
<nav class="navbar navbar-expand-lg fixed-top site-nav" aria-label="Main navigation"><div class="container">
<a class="navbar-brand" href="#top"><span class="brand-mark">HM</span><?= e($profile['name']) ?></a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav"><ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
<li><a class="nav-link" href="#about">About</a></li><li><a class="nav-link" href="#work">Projects</a></li><li><a class="nav-link" href="#experience">Experience</a></li><li><a class="nav-link" href="#contact">Contact</a></li><li><button class="theme-toggle" id="theme-toggle" type="button" aria-label="Switch to dark mode">◐</button></li>
</ul></div></div></nav>
<main id="main">
<section class="hero section-pad" id="top"><div class="container">
<div class="hero-kicker reveal"><span class="availability-dot"></span>Web developer · <?= e($profile['location']) ?></div>
<div class="row align-items-end g-5"><div class="col-lg-9">
<h1 class="hero-title reveal">Websites with<br><span class="muted-title">care in every detail.</span></h1>
<p class="hero-copy reveal">I’m <?= e($profile['name']) ?> — a <?= e($profile['role']) ?> who enjoys turning ideas into useful, easy-to-use web experiences.</p>
<div class="d-flex flex-wrap gap-3 reveal"><a class="btn btn-dark rounded-pill px-4 py-3" href="#work">View my projects ↗</a><a class="btn btn-outline-secondary rounded-pill px-4 py-3" href="assets/resume.pdf" target="_blank" rel="noopener">View résumé ↗</a></div>
</div><div class="col-lg-3 hero-side reveal"><div class="orbit-card" aria-label="Initials HM in a minimal orbit illustration"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="orbit-core">HM</div><span class="orbit-caption">Thoughtful interfaces<br>Practical development</span></div></div></div>
<div class="hero-bottom reveal"><span>Scroll to explore</span><span class="hero-line"></span><span>01 — 05</span></div><a class="scroll-cue" href="#about" aria-label="Scroll to the about section"><span aria-hidden="true"></span></a>
</div></section>
<section class="intro-band"><div class="container"><p class="eyebrow">My approach</p><p class="intro-statement">I like web experiences that are <em>clear, useful and dependable.</em> I bring care to the interface and the code behind it.</p></div></section>
<div class="section-divider" aria-hidden="true"><svg viewBox="0 0 1200 32" preserveAspectRatio="none"><path d="M0 16H1200" pathLength="1" /></svg></div>
<section class="section-pad" id="about"><div class="container">
<div class="section-heading reveal"><p class="eyebrow">01 / About</p><h2>PHP, WordPress<br><span class="text-secondary">and the web.</span></h2></div>
<div class="row g-5"><div class="col-lg-6 reveal">
<p class="body-large">I’m a web developer with hands-on experience in PHP development and WordPress customization.</p>
<p class="body-copy">I’ve worked on WordPress themes and plugins, frontend e-commerce pages, and an online food-ordering project. I’m a recent Information Technology graduate from Parul Institute of Engineering and Technology in Vadodara.</p>
<div class="stats-grid"><div><strong>B.Tech</strong><span>Information Technology</span></div><div><strong>2</strong><span>Featured projects</span></div><div><strong>PHP</strong><span>Development focus</span></div></div>
</div><div class="col-lg-5 offset-lg-1 reveal"><p class="eyebrow mb-4">Skills from my résumé</p>
<div class="skill-cloud"><?php foreach (['PHP','WordPress','HTML','CSS','JavaScript','MySQL','phpMyAdmin','SEO'] as $skill): ?><span><?= e($skill) ?></span><?php endforeach; ?></div>
<div class="skill-meters" aria-label="Skill areas"><div class="skill-meter"><div><span>PHP & WordPress</span><span>Focus area</span></div><div class="skill-track"><i data-skill-bar data-level="100"></i></div></div><div class="skill-meter"><div><span>Frontend</span><span>Focus area</span></div><div class="skill-track"><i data-skill-bar data-level="100"></i></div></div><div class="skill-meter"><div><span>MySQL & SEO</span><span>Focus area</span></div><div class="skill-track"><i data-skill-bar data-level="100"></i></div></div></div>
<p class="eyebrow mt-5 mb-3">How I work</p><p class="body-copy">Adaptable, attentive to detail, collaborative, and mindful of time and delivery.</p>
</div></div></div></section>
<section class="work-section section-pad" id="work"><div class="container">
<div class="project-story"><div class="project-story-intro reveal"><p class="eyebrow">02 / Selected projects</p><h2>Learning by<br><span class="text-secondary">building.</span></h2><p class="section-aside">Two web projects from my résumé, exploring ordering flows and e-commerce interfaces.</p><a class="text-link" href="#contact">Let’s build something ↗</a></div>
<div class="project-stack" data-stagger><?php foreach ($projects as $i => $project): ?><article class="project-item reveal"><div class="project-card">
<div class="project-art art-<?= e($project['accent']) ?>"><span class="project-index">0<?= $i + 1 ?></span><div class="art-shape" aria-hidden="true"></div><span class="art-label"><?= e($project['title']) ?></span></div>
<div class="project-info"><div><h3><?= e($project['title']) ?></h3><p><?= e($project['summary']) ?></p><div class="project-tags"><?php foreach (explode(',', $project['stack']) as $tag): ?><span><?= e(trim($tag)) ?></span><?php endforeach; ?></div></div>
<div class="project-links"><?php if ($project['project_url']): ?><a href="<?= e($project['project_url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="View <?= e($project['title']) ?> live">↗</a><?php endif; ?><?php if ($project['source_url']): ?><a href="<?= e($project['source_url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="View <?= e($project['title']) ?> source">⌘</a><?php endif; ?></div>
</div></div></article><?php endforeach; ?></div></div></section>
<section class="section-pad" id="experience"><div class="container">
<div class="section-heading reveal"><p class="eyebrow">03 / Experience</p><h2>Hands-on work<br><span class="text-secondary">in web development.</span></h2></div>
<div class="timeline"><?php $jobs = [
['Aug 2025 — Oct 2025','PHP Developer | WordPress Specialist','Akshar Softweb Pvt. Ltd.','Worked on WordPress themes and plugins, including customizations, performance improvements, and bug fixes for web development and client projects.'],
['Jan 2024 — Mar 2024','Web Developer Intern','Arth Consultancy Services','Built practical experience with PHP programming, learned web development fundamentals and industry standards, and worked through real development tasks.'],
]; foreach ($jobs as $job): ?><article class="timeline-item reveal"><div class="timeline-date"><?= e($job[0]) ?></div><div><h3><?= e($job[1]) ?></h3><p class="timeline-org"><?= e($job[2]) ?></p><p><?= e($job[3]) ?></p></div></article><?php endforeach; ?></div>
</div></section>
<section class="cert-section section-pad"><div class="container"><div class="row align-items-center g-5">
<div class="col-lg-5 reveal"><p class="eyebrow">04 / Education</p><h2>Learning<br><span class="text-secondary">the foundations.</span></h2><p class="body-copy mt-4">Information Technology education at Parul institutions in Vadodara.</p></div>
<div class="col-lg-6 offset-lg-1">
<div class="cert-card reveal"><span class="cert-icon">IT</span><div><h3>Bachelor of Technology, Information Technology</h3><p>Parul Institute of Engineering and Technology · Vadodara · GPA 7.01/10</p></div><span class="cert-year">2021–2024</span></div>
<div class="cert-card reveal"><span class="cert-icon azure">IT</span><div><h3>Diploma, Information Technology</h3><p>Parul Polytechnic Institute · GPA 8.83/10</p></div><span class="cert-year">2018–2021</span></div>
</div></div></div></section>
<section class="contact-section section-pad" id="contact"><div class="container"><div class="row g-5">
<div class="col-lg-5 reveal"><p class="eyebrow">05 / Contact</p><h2>Let’s talk<br><span class="text-secondary">about your project.</span></h2><p class="body-copy mt-4">For web development work or opportunities, get in touch.</p>
<a class="email-link" href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?> ↗</a><p class="body-copy mt-3"><a href="tel:<?= e(preg_replace('/\D+/', '', $profile['phone'])) ?>"><?= e($profile['phone']) ?></a> · <?= e($profile['location']) ?></p>
<div class="social-links"><a href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a><a href="<?= e($profile['github']) ?>" target="_blank" rel="noopener noreferrer">GitHub ↗</a></div>
</div><div class="col-lg-6 offset-lg-1 reveal"><?php if ($notice): ?><div class="alert alert-<?= e($notice['type']) ?>" role="status"><?= e($notice['message']) ?></div><?php endif; ?>
<form method="post" action="contact.php" class="contact-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="hp-field" aria-hidden="true"><label for="website">Leave blank</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
<div class="form-floating mb-3"><input class="form-control" id="name" name="name" placeholder="Your name" required maxlength="120" autocomplete="name"><label for="name">Your name</label></div>
<div class="form-floating mb-3"><input class="form-control" id="email" type="email" name="email" placeholder="Email address" required maxlength="190" autocomplete="email"><label for="email">Email address</label></div>
<div class="form-floating mb-3"><input class="form-control" id="subject" name="subject" placeholder="Subject" required maxlength="180"><label for="subject">What’s this about?</label></div>
<div class="form-floating mb-3"><textarea class="form-control message-box" id="message" name="message" placeholder="Message" required maxlength="5000"></textarea><label for="message">A little more detail</label></div>
<button class="btn btn-dark rounded-pill px-4 py-3" type="submit">Send message ↗</button><p class="form-note">Your details are used only to reply to your message.</p></form>
</div></div></div></section>
</main>
<footer class="site-footer"><div class="container"><div class="footer-top"><a class="navbar-brand" href="#top"><span class="brand-mark">HM</span><?= e($profile['name']) ?></a><span>PHP · WordPress · Web development</span><a class="back-top" href="#top">Back to top ↑</a></div><div class="footer-bottom"><span>© <?= date('Y') ?> <?= e($profile['name']) ?>. All rights reserved.</span><span><?= e($profile['location']) ?></span></div></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script><script src="assets/js/site.js" defer></script>
</body></html>
