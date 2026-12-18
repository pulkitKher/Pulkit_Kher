<?php
$me = require __DIR__ . '/data.php';

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Cache-busts CSS and JS whenever the file changes.
function asset(string $path): string
{
    return $path . '?v=' . filemtime(__DIR__ . '/' . $path);
}

$icons = [
    'linkedin' => '<path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45z"/>',
    'github'   => '<path d="M12 .3a12 12 0 0 0-3.79 23.39c.6.11.82-.26.82-.58v-2.03c-3.34.73-4.04-1.61-4.04-1.61-.55-1.39-1.34-1.76-1.34-1.76-1.09-.75.08-.73.08-.73 1.21.08 1.84 1.24 1.84 1.24 1.07 1.83 2.81 1.3 3.5 1 .1-.78.42-1.31.76-1.61-2.67-.3-5.47-1.33-5.47-5.93 0-1.31.47-2.38 1.24-3.22-.13-.3-.54-1.52.11-3.18 0 0 1.01-.32 3.3 1.23a11.5 11.5 0 0 1 6.01 0c2.29-1.55 3.3-1.23 3.3-1.23.65 1.66.24 2.88.12 3.18.77.84 1.23 1.91 1.23 3.22 0 4.61-2.81 5.63-5.48 5.92.43.37.81 1.1.81 2.22v3.29c0 .32.22.7.83.58A12 12 0 0 0 12 .3z"/>',
    'whatsapp' => '<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>',
    'email'    => '<path d="M3 4.5h18A1.5 1.5 0 0 1 22.5 6v.4L12 13 1.5 6.4V6A1.5 1.5 0 0 1 3 4.5zM1.5 8.8V18A1.5 1.5 0 0 0 3 19.5h18a1.5 1.5 0 0 0 1.5-1.5V8.8L12 15.4 1.5 8.8z"/>',
];

$nav = ['experience' => 'Experience', 'projects' => 'Projects', 'skills' => 'Skills', 'education' => 'Education', 'contact' => 'Contact'];

function socials(array $links, array $icons): void
{
    foreach ($links as $link):
        $external = strpos($link['url'], 'http') === 0; ?>
        <li><a class="social social-<?= e($link['icon']) ?>" href="<?= e($link['url']) ?>"<?= $external ? ' target="_blank" rel="noopener"' : '' ?>>
            <svg viewBox="0 0 24 24" aria-hidden="true"><?= $icons[$link['icon']] ?></svg>
            <span><strong><?= e($link['label']) ?></strong><small><?= e($link['handle']) ?></small></span>
        </a></li>
    <?php endforeach;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($me['summary']) ?>">
    <title><?= e($me['name']) ?> | AI/ML Developer</title>
    <script>
        // Runs before first paint so a saved light theme does not flash dark.
        try { if (localStorage.getItem('theme') === 'light') document.documentElement.dataset.theme = 'light'; } catch (e) {}
    </script>
    <link rel="icon" href="assets/profile.jpg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700&family=Instrument+Sans:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="<?= asset('assets/style.css') ?>">
    <script src="<?= asset('assets/script.js') ?>" defer></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>

<header class="topbar">
    <div class="wrap">
        <a class="brand" href="#main"><?= e($me['name']) ?></a>
        <nav aria-label="Sections">
            <?php foreach ($nav as $id => $label): ?>
            <a href="#<?= $id ?>"><?= $label ?></a>
            <?php endforeach; ?>
        </nav>
        <button class="theme" type="button" aria-label="Switch to light theme">
            <svg class="sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4.5"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M4.9 19.1l1.8-1.8M17.3 6.7l1.8-1.8"/></svg>
            <svg class="moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5z"/></svg>
        </button>
    </div>
</header>

<main id="main" class="wrap">
    <section class="hero">
        <div>
            <p class="role"><?= e($me['role']) ?></p>
            <h1><?= e($me['headline']) ?></h1>
            <p class="lead"><?= e($me['summary']) ?></p>
            <p class="seeking"><?= e($me['seeking']) ?></p>
            <ul class="socials"><?php socials($me['socials'], $icons); ?></ul>
        </div>
        <img class="portrait" src="assets/profile.jpg" width="640" height="640" alt="Portrait of <?= e($me['name']) ?>">
    </section>

    <section id="experience">
        <h2>Experience</h2>
        <div>
            <?php foreach ($me['experience'] as $job): ?>
            <article>
                <div class="row"><h3><?= e($job['title']) ?>, <?= e($job['place']) ?></h3><span class="when"><?= e($job['period']) ?></span></div>
                <ul class="points">
                    <?php foreach ($job['points'] as $point): ?><li><?= e($point) ?></li><?php endforeach; ?>
                </ul>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="projects" class="stacked">
        <h2>Projects</h2>
        <div class="projects">
            <?php foreach ($me['projects'] as $project): ?>
            <article class="card">
                <h3><?= e($project['title']) ?></h3>
                <p class="sub"><?= e($project['sub']) ?></p>
                <ul class="points">
                    <?php foreach ($project['points'] as $point): ?><li><?= e($point) ?></li><?php endforeach; ?>
                </ul>
                <ul class="tags">
                    <?php foreach ($project['tags'] as $tag): ?><li><?= e($tag) ?></li><?php endforeach; ?>
                </ul>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="skills">
        <h2>Skills</h2>
        <dl class="skills">
            <?php foreach ($me['skills'] as $group => $items): ?>
            <div><dt><?= e($group) ?></dt><dd><?= e(implode(', ', $items)) ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </section>

    <section id="education">
        <h2>Education</h2>
        <div>
            <?php foreach ($me['education'] as $item): ?>
            <article>
                <div class="row"><h3><?= e($item['title']) ?></h3><span class="when"><?= e($item['period']) ?></span></div>
                <p><?= e($item['place']) ?></p>
                <p class="result"><?= e($item['result']) ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="responsibility">
        <h2>Responsibility</h2>
        <div>
            <?php foreach ($me['responsibility'] as $item): ?>
            <article>
                <div class="row"><h3><?= e($item['title']) ?></h3><span class="when"><?= e($item['period']) ?></span></div>
                <p><?= e($item['text']) ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="achievements">
        <h2>Achievements</h2>
        <ul class="points">
            <?php foreach ($me['achievements'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
        </ul>
    </section>

    <section id="contact" class="contact">
        <h2>Let’s talk</h2>
        <p>Have a role or a project in mind? Email me or find me here.</p>
        <ul class="socials"><?php socials($me['socials'], $icons); ?></ul>
    </section>
</main>

<footer class="wrap">© <?= date('Y') ?> <?= e($me['name']) ?></footer>
</body>
</html>
