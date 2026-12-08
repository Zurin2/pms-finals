<?php
declare(strict_types=1);
require __DIR__ . '/_data.php';

$repo = new ContentRepository();
$profile = $repo->getProfile();
$sections = $repo->publishedPortfolio();

// Isolate "projects" section for the dedicated showcase grid
$projectsSection = $sections['projects'] ?? null;
// Other sections (excluding 'projects' if we display it separately, or keeping all)
$otherSections = array_filter($sections, fn($k) => $k !== 'projects', ARRAY_FILTER_USE_KEY);

function safeUrl(string $u): ?string
{
    return preg_match('#^https?://#i', $u) ? $u : null;
}

$displayName = !empty($profile['full_name']) ? $profile['full_name'] : SITE_NAME;
$tagline = !empty($profile['title_tagline']) ? $profile['title_tagline'] : 'Computer Science Student & Full Stack Web Developer';
$bio = !empty($profile['bio']) ? $profile['bio'] : 'Passionate about building intuitive web applications, crafting clean code, and creating modern visual designs. Experienced in PHP, MySQL, JavaScript, and responsive modern web interfaces.';
$avatarPath = !empty($profile['avatar_path']) ? $profile['avatar_path'] : 'assets/uploads/profile_avatar.svg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($displayName) ?> | Portfolio &amp; Developer Showcase</title>
  <meta name="description" content="<?= e($tagline) ?>">
  <meta name="theme-color" content="#0c1017">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🚀</text></svg>">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= (int) @filemtime(__DIR__ . '/assets/css/style.css') ?>">
</head>
<body>

<!-- Header / Navigation -->
<header class="site-header">
  <div class="container">
    <nav class="site-nav">
      <a href="#top" class="brand">
        <span class="brand-dot"></span>
        <span><?= e($displayName) ?></span>
      </a>

      <button class="nav-toggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="nav-menu">
        <span></span>
        <span></span>
        <span></span>
      </button>

      <div class="nav-desktop-right">
        <ul class="nav-links" id="nav-menu">
          <li><a href="#about" class="nav-link">About</a></li>
          <?php if ($projectsSection && !empty($projectsSection['items'])): ?>
            <li><a href="#projects" class="nav-link">Projects</a></li>
          <?php endif; ?>
          <li><a href="#skills" class="nav-link">Skillset</a></li>
          <?php foreach ($otherSections as $s): ?>
            <?php if ($s['slug'] !== 'about'): ?>
              <li><a href="#<?= e($s['slug']) ?>" class="nav-link"><?= e($s['title']) ?></a></li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      </div>
    </nav>
  </div>
</header>

<main id="top">
  <!-- Hero / Introduction Section -->
  <section id="about" class="hero-section">
    <div class="container">
      <div class="hero-grid">
        <div class="hero-content">
          <div class="status-badge">
            <span class="pulse-dot"></span>
            <span>Available for Opportunities</span>
            <span class="status-sep">&bull;</span>
            <span><?= !empty($profile['location']) ? e($profile['location']) : 'Zamboanga City, Philippines' ?></span>
          </div>

          <h1 class="hero-title">
            Hi, I'm <span class="text-gradient"><?= e($displayName) ?></span>
          </h1>

          <p class="hero-tagline"><?= e($tagline) ?></p>

          <!-- Quick Highlight Pills from Skillset Summary -->
          <div class="hero-highlights">
            <span class="highlight-badge focus">Next.js (Main Focus)</span>
            <span class="highlight-badge">Laravel + VILT</span>
            <span class="highlight-badge creative">Gemini AI Workflows</span>
            <span class="highlight-badge">FFmpeg Media Pipelines</span>
          </div>

          <p class="hero-bio"><?= nl2br(e($bio)) ?></p>

          <div class="hero-actions">
            <?php if ($projectsSection && !empty($projectsSection['items'])): ?>
              <a href="#projects" class="btn btn-primary">
                View My Projects
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
              </a>
            <?php endif; ?>

            <a href="#skills" class="btn btn-secondary">
              Skillset &amp; Stack
            </a>

            <?php if (!empty($profile['email'])): ?>
              <a href="mailto:<?= e($profile['email']) ?>" class="btn btn-secondary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                Contact
              </a>
            <?php endif; ?>

            <div class="hero-socials">
              <?php if (!empty($profile['github_url']) && ($gh = safeUrl($profile['github_url']))): ?>
                <a href="<?= e($gh) ?>" target="_blank" rel="noopener noreferrer" class="icon-btn" title="GitHub (@Zurin28)">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path></svg>
                </a>
              <?php endif; ?>

              <?php if (!empty($profile['linkedin_url']) && ($li = safeUrl($profile['linkedin_url']))): ?>
                <a href="<?= e($li) ?>" target="_blank" rel="noopener noreferrer" class="icon-btn" title="LinkedIn Profile">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <!-- Profile Avatar Card -->
        <div class="avatar-card-wrapper">
          <div class="avatar-ambient-glow"></div>
          <div class="avatar-card">
            <img src="<?= e($avatarPath) ?>" alt="<?= e($displayName) ?> Profile Photo" class="avatar-img" loading="eager">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Featured Projects Showcase Section -->
  <?php if ($projectsSection && !empty($projectsSection['items'])): ?>
    <section id="projects" class="section">
      <div class="container">
        <div class="section-header">
          <span class="section-label">Selected Work</span>
          <h2 class="section-title"><?= e($projectsSection['title']) ?></h2>
          <p class="section-desc">Real systems built end to end &mdash; POS engines, inventory trackers, AI content pipelines, and voice-first apps.</p>
        </div>

        <div class="projects-grid">
          <?php foreach ($projectsSection['items'] as $project): ?>
            <article class="project-card">
              <div class="project-media">
                <?php if (!empty($project['image'])): ?>
                  <img src="<?= e($project['image']) ?>" alt="<?= e($project['title']) ?>" loading="lazy">
                <?php else: ?>
                  <div class="project-media-empty">No Preview Attached</div>
                <?php endif; ?>
                <div class="project-overlay"></div>
              </div>

              <div class="project-body">
                <?php if (!empty($project['subtitle'])): ?>
                  <span class="project-category"><?= e($project['subtitle']) ?></span>
                <?php endif; ?>

                <h3 class="project-title"><?= e($project['title']) ?></h3>

                <?php if (!empty($project['content'])): ?>
                  <p class="project-desc"><?= nl2br(e($project['content'])) ?></p>
                <?php endif; ?>

                <?php if (!empty($project['meta']['tech_stack'])): ?>
                  <div class="tech-tags">
                    <?php foreach (array_filter(array_map('trim', explode(',', $project['meta']['tech_stack']))) as $tag): ?>
                      <span class="tech-pill"><?= e($tag) ?></span>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>

                <div class="project-footer">
                  <?php if (!empty($project['meta']['github_link']) && ($gh = safeUrl($project['meta']['github_link']))): ?>
                    <a href="<?= e($gh) ?>" target="_blank" rel="noopener noreferrer" class="btn-project-link">
                      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path></svg>
                      View Repository
                    </a>
                  <?php endif; ?>

                  <?php if (!empty($project['meta']['live_link']) && ($live = safeUrl($project['meta']['live_link']))): ?>
                    <a href="<?= e($live) ?>" target="_blank" rel="noopener noreferrer" class="btn-project-link">
                      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                      Live Demo
                    </a>
                  <?php endif; ?>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <!-- Skillset Summary & Capabilities Section -->
  <section id="skills" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-label">Competencies &amp; Toolkit</span>
        <h2 class="section-title">Skillset &amp; Technical Capabilities</h2>
        <p class="section-desc">Languages, framework specializations, data services, AI tooling, and creative multimedia experience.</p>
      </div>

      <div class="skills-layout">

        <!-- 1. Frameworks Spotlight (Next.js & Laravel) -->
        <div class="skill-category-card framework-spotlight-card">
          <div class="skill-card-header">
            <div>
              <h3 class="skill-card-title">Frameworks &amp; Backend Engineering</h3>
              <p class="skill-card-subtitle">Active focus and real-world production builds</p>
            </div>
          </div>

          <div class="spotlight-grid">
            <!-- Next.js -->
            <div class="spotlight-box active-focus">
              <div class="spotlight-box-header">
                <h4 class="spotlight-fw-name laravel">Next.js</h4>
                <span class="level-tag level-focus">Main Focus</span>
              </div>
              <p class="spotlight-desc">
                Full-stack apps on the <strong>App Router</strong> — server components, Tailwind CSS interfaces, and Vercel deployments wired to MySQL or Supabase data.
              </p>
              <div class="spotlight-note laravel">
                <p class="spotlight-note-label">Featured Builds</p>
                <p class="spotlight-note-value">Budget Buddy &bull; riff — Gemini-powered Next.js apps</p>
              </div>
            </div>

            <!-- Laravel -->
            <div class="spotlight-box">
              <div class="spotlight-box-header">
                <h4 class="spotlight-fw-name django">Laravel</h4>
                <span class="level-tag level-working">Working Knowledge</span>
              </div>
              <p class="spotlight-desc">
                VILT stack with <strong>Vue 3 + Inertia.js</strong> — routing, Eloquent relationships, and PHP backend logic across the full Phases 1–8 roadmap.
              </p>
              <div class="spotlight-note django">
                <p class="spotlight-note-label">Production Project</p>
                <p class="spotlight-note-value">CashIko — POS engine, utang ledger &amp; multi-tenant business scopes</p>
              </div>
            </div>
          </div>
        </div>

        <!-- 2. Core Languages -->
        <div class="skill-category-card">
          <div class="skill-card-header">
            <div>
              <h3 class="skill-card-title">Core Languages</h3>
              <p class="skill-card-subtitle">Foundations &amp; programming proficiencies</p>
            </div>
          </div>

          <div class="lang-list">
            <div class="lang-item">
              <span class="lang-name">HTML5</span>
              <span class="level-tag level-expert">Expert</span>
            </div>
            <div class="lang-item">
              <span class="lang-name">CSS3 / Responsive Styling</span>
              <span class="level-tag level-expert">Expert</span>
            </div>
            <div class="lang-item">
              <span class="lang-name">JavaScript (ES6+)</span>
              <span class="level-tag level-working">Working Knowledge</span>
            </div>
            <div class="lang-item">
              <span class="lang-name">TypeScript</span>
              <span class="level-tag level-working">Working Knowledge</span>
            </div>
            <div class="lang-item">
              <span class="lang-name">PHP</span>
              <span class="level-tag level-working">Working Knowledge</span>
            </div>
            <div class="lang-item">
              <span class="lang-name">Python</span>
              <span class="level-tag level-working">Working Knowledge</span>
            </div>
          </div>
        </div>

        <!-- 3. Tools & Workflow -->
        <div class="skill-category-card">
          <div class="skill-card-header">
            <div>
              <h3 class="skill-card-title">Tools &amp; Workflow</h3>
              <p class="skill-card-subtitle">Modern developer tooling &amp; automation</p>
            </div>
          </div>

          <div class="tool-groups">
            <div class="tool-group">
              <p class="tool-group-label">Development Environment</p>
              <div class="chips-cloud">
                <span class="workflow-chip">Laragon</span>
                <span class="workflow-chip">VS Code</span>
                <span class="workflow-chip">Git / GitHub</span>
                <span class="workflow-chip">Vercel</span>
              </div>
            </div>

            <div class="tool-group">
              <p class="tool-group-label">AI Coding Tools</p>
              <div class="chips-cloud">
                <span class="workflow-chip">Gemini API</span>
                <span class="workflow-chip">Cursor</span>
                <span class="workflow-chip">GitHub Copilot</span>
                <span class="workflow-chip">Cline</span>
              </div>
            </div>

            <div class="tool-group">
              <p class="tool-group-label">Data &amp; Backend Services</p>
              <div class="chips-cloud">
                <span class="workflow-chip">MySQL</span>
                <span class="workflow-chip">PostgreSQL</span>
                <span class="workflow-chip">Supabase</span>
              </div>
            </div>

            <div class="tool-group">
              <p class="tool-group-label">Automation &amp; Media</p>
              <div class="chips-cloud">
                <span class="workflow-chip">FFmpeg</span>
                <span class="workflow-chip">Telegram Bot API</span>
                <span class="workflow-chip">Notion</span>
              </div>
            </div>
          </div>
        </div>

        <!-- 4. Currently Learning / Roadmap -->
        <div class="skill-category-card">
          <div class="skill-card-header">
            <div>
              <h3 class="skill-card-title">Currently Learning / Next Up</h3>
              <p class="skill-card-subtitle">Active roadmaps &amp; 3rd year focus</p>
            </div>
          </div>

          <div class="learning-list">
            <div class="learning-priority-box">
              <span class="level-tag level-focus">Top Priority</span>
              <p class="learning-item-name">Laravel Mastery</p>
              <p class="learning-item-desc">Deepening Eloquent relationships, authentication, policy gates, and modern full-stack architectures.</p>
            </div>

            <div class="learning-next-items">
              <p class="tool-group-label">Also On the Roadmap</p>
              <div class="chips-cloud">
                <span class="learning-pill">Supabase</span>
                <span class="learning-pill">PostgreSQL</span>
                <span class="learning-pill">Software Engineering (3rd Year)</span>
              </div>
            </div>
          </div>
        </div>

        <!-- 5. Creative & Digital Media -->
        <div class="skill-category-card">
          <div class="skill-card-header">
            <div>
              <h3 class="skill-card-title">Creative &amp; Digital Media</h3>
              <p class="skill-card-subtitle">1 Year of Experience &mdash; Freelance &amp; Church Work</p>
            </div>
          </div>

          <div class="lang-list">
            <div class="lang-item">
              <span class="lang-name">Graphic Design</span>
              <span class="level-tag level-creative">Visuals &amp; Branding</span>
            </div>
            <div class="lang-item">
              <span class="lang-name">Video Editing</span>
              <span class="level-tag level-creative">Content Production</span>
            </div>
            <div class="lang-item">
              <span class="lang-name">Social Media Management</span>
              <span class="level-tag level-creative">1 Year Exp.</span>
            </div>
          </div>
          <p class="creative-note">Combines technical developer capabilities with graphic sensibility, visual communication, and layout craftsmanship.</p>
        </div>

      </div>
    </div>
  </section>  
</main>

<!-- Footer -->
<footer class="site-footer">
  <div class="container">
    <div class="footer-content">
      <p>&copy; <?= date('Y') ?> <?= e($displayName) ?> &bull; 3rd Year BSCS, WMSU. Built with pure Vanilla PHP, MySQL, HTML &amp; CSS.</p>
      <p>Zamboanga City, Philippines</p>
    </div>
  </div>
</footer>

<script>
  // Mobile navigation toggle
  (function () {
    const toggle = document.querySelector('.nav-toggle');
    const navLinks = document.getElementById('nav-menu');
    if (!toggle || !navLinks) return;

    toggle.addEventListener('click', function () {
      const isOpen = navLinks.classList.toggle('is-open');
      toggle.classList.toggle('is-open', isOpen);
      toggle.setAttribute('aria-expanded', String(isOpen));
    });

    // Close nav when a link is clicked
    navLinks.querySelectorAll('.nav-link').forEach(function (link) {
      link.addEventListener('click', function () {
        navLinks.classList.remove('is-open');
        toggle.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });

    // Close nav when clicking outside
    document.addEventListener('click', function (e) {
      if (!toggle.contains(e.target) && !navLinks.contains(e.target)) {
        navLinks.classList.remove('is-open');
        toggle.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  })();
</script>

</body>
</html>
