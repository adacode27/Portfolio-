<?php
require_once __DIR__ . '/php/config.php';
$s = getSettings();
$projects = getDB()->query("SELECT * FROM projects WHERE is_visible=1 ORDER BY is_featured DESC, sort_order ASC, created_at DESC")->fetchAll();
$reviews  = getDB()->query("SELECT * FROM reviews WHERE is_approved=1 AND is_visible=1 ORDER BY created_at DESC")->fetchAll();
$skills   = getDB()->query("SELECT * FROM skills WHERE is_visible=1 ORDER BY sort_order ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="<?= htmlspecialchars($s['site_name']) ?> — <?= htmlspecialchars($s['tagline']) ?>"/>
  <title><?= htmlspecialchars($s['site_name']) ?> | Portfolio</title>
  <link rel="stylesheet" href="css/style.css"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <script>if(localStorage.getItem('theme')==='light')document.documentElement.classList.add('light-mode');</script>
</head>
<body>

<!-- LOADER -->
<div id="loader">
  <div class="loader-ring"></div>
  <span class="loader-text">AA</span>
</div>

<!-- CURSOR -->
<div class="cursor" id="cursor"></div>
<div class="cursor-dot" id="cursorDot"></div>

<!-- NAVBAR -->
<nav id="navbar">
  <div class="nav-inner">
    <a href="#hero" class="nav-logo">
      <span class="logo-bracket">&lt;</span>AA<span class="logo-bracket">/&gt;</span>
    </a>
    <ul class="nav-links" id="navLinks">
      <li><a href="#about">About</a></li>
      <li><a href="#skills">Skills</a></li>
      <li><a href="#projects">Projects</a></li>
      <li><a href="#reviews">Reviews</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
    <div class="nav-actions">
      <?php if (!empty($s['cv_file'])): ?>
      <a href="<?= htmlspecialchars($s['cv_file']) ?>" download class="btn-cv">
        <i class="fa-solid fa-download"></i> CV
      </a>
      <?php endif; ?>
      <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark/light mode">
        <i class="fa-solid fa-moon icon-moon"></i>
        <i class="fa-solid fa-sun icon-sun"></i>
      </button>
      <button class="hamburger" id="hamburger" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>

<!-- MOBILE MENU -->
<div class="mobile-overlay" id="mobileOverlay"></div>
<div class="mobile-menu" id="mobileMenu">
  <button class="mobile-close" id="mobileClose"><i class="fa-solid fa-xmark"></i></button>
  <ul>
    <li><a href="#about" class="mobile-link">About</a></li>
    <li><a href="#skills" class="mobile-link">Skills</a></li>
    <li><a href="#projects" class="mobile-link">Projects</a></li>
    <li><a href="#reviews" class="mobile-link">Reviews</a></li>
    <li><a href="#contact" class="mobile-link">Contact</a></li>
  </ul>
</div>

<!-- HERO -->
<section id="hero">
  <div class="hero-bg">
    <div class="hero-grid-lines"></div>
    <div class="hero-glow hero-glow-1"></div>
    <div class="hero-glow hero-glow-2"></div>
  </div>
  <div class="hero-content">
    <div class="hero-badge reveal">
      <span class="badge-dot"></span>
      Available for Projects
    </div>
    <h1 class="hero-title reveal">
      Hi, I'm <br/>
      <span class="hero-name"><?= htmlspecialchars($s['site_name']) ?></span>
    </h1>
    <p class="hero-role reveal">
      <span class="typed-text" id="typedText"></span><span class="typed-cursor">|</span>
    </p>
    <p class="hero-tagline reveal"><?= htmlspecialchars($s['tagline']) ?></p>
    <div class="hero-btns reveal">
      <a href="#projects" class="btn-primary">
        <span>View Projects</span>
        <i class="fa-solid fa-arrow-right"></i>
      </a>
      <a href="#contact" class="btn-outline">
        <span>Hire Me</span>
      </a>
    </div>
    <div class="hero-socials reveal">
      <?php if (!empty($s['telegram'])): ?>
      <a href="<?= htmlspecialchars($s['telegram']) ?>" target="_blank" aria-label="Telegram"><i class="fa-brands fa-telegram"></i></a>
      <?php endif; ?>
      <?php if (!empty($s['github'])): ?>
      <a href="<?= htmlspecialchars($s['github']) ?>" target="_blank" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
      <?php endif; ?>
      <?php if (!empty($s['instagram'])): ?>
      <a href="<?= htmlspecialchars($s['instagram']) ?>" target="_blank" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
      <?php endif; ?>
      <?php if (!empty($s['youtube'])): ?>
      <a href="<?= htmlspecialchars($s['youtube']) ?>" target="_blank" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
      <?php endif; ?>
    </div>
  </div>
  <div class="hero-stats reveal">
    <div class="stat-item">
      <span class="stat-num" data-target="<?= htmlspecialchars($s['years_experience']) ?>">0</span>
      <span class="stat-label">Years Exp.</span>
    </div>
    <div class="stat-divider"></div>
    <div class="stat-item">
      <span class="stat-num" data-target="<?= htmlspecialchars($s['projects_count']) ?>">0</span>
      <span class="stat-label">Projects</span>
    </div>
    <div class="stat-divider"></div>
    <div class="stat-item">
      <span class="stat-num" data-target="<?= htmlspecialchars($s['clients_count']) ?>">0</span>
      <span class="stat-label">Clients</span>
    </div>
    <div class="stat-divider"></div>
    <div class="stat-item">
      <span class="stat-num" data-target="<?= htmlspecialchars($s['certificates_count']) ?>">0</span>
      <span class="stat-label">Certificates</span>
    </div>
  </div>
  <div class="scroll-indicator">
    <div class="scroll-mouse"><div class="scroll-wheel"></div></div>
    <span>Scroll</span>
  </div>
</section>

<!-- ABOUT -->
<section id="about">
  <div class="container">
    <div class="about-grid">
      <div class="about-img-col reveal-left">
        <div class="about-img-wrap">
          <?php $profileImg = !empty($s['profile_image']) ? $s['profile_image'] : 'images/profile/default.jpg'; ?>
          <img src="<?= htmlspecialchars($profileImg) ?>"
               alt="<?= htmlspecialchars($s['site_name']) ?>"
               onerror="this.src='https://ui-avatars.com/api/?name=Addisu+Aschale&size=500&background=0ea5e9&color=fff&bold=true'"
               class="profile-img"/>
          <div class="img-decoration"></div>
          <div class="img-badge">
            <i class="fa-solid fa-certificate"></i>
            <span>Certified<br/>Technician</span>
          </div>
        </div>
      </div>
      <div class="about-text-col reveal-right">
        <p class="section-label">About Me</p>
        <h2 class="section-title">Who I <span>Am</span></h2>
        <p class="about-bio"><?= nl2br(htmlspecialchars($s['about_text'])) ?></p>
        <div class="about-highlights">
          <div class="highlight-item">
            <i class="fa-solid fa-graduation-cap"></i>
            <div>
              <strong>Computer Engineering</strong>
              <span>Bahir Dar Institute of Technology</span>
            </div>
          </div>
          <div class="highlight-item">
            <i class="fa-solid fa-mobile-screen"></i>
            <div>
              <strong>Phone Maintenance</strong>
              <span>Certified Professional Technician</span>
            </div>
          </div>
          <div class="highlight-item">
            <i class="fa-solid fa-code"></i>
            <div>
              <strong>Frontend Developer</strong>
              <span>HTML · CSS · JavaScript · PHP</span>
            </div>
          </div>
          <div class="highlight-item">
            <i class="fa-solid fa-film"></i>
            <div>
              <strong>Creative Skills</strong>
              <span>Video Editing · Graphic Design</span>
            </div>
          </div>
        </div>
        <div class="about-btns">
          <a href="#contact" class="btn-primary"><span>Hire Me</span><i class="fa-solid fa-arrow-right"></i></a>
          <?php if (!empty($s['cv_file'])): ?>
          <a href="<?= htmlspecialchars($s['cv_file']) ?>" download class="btn-outline"><i class="fa-solid fa-download"></i><span>Download CV</span></a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SKILLS -->
<section id="skills">
  <div class="container">
    <div class="section-header reveal">
      <p class="section-label">What I Know</p>
      <h2 class="section-title">My <span>Skills</span></h2>
    </div>
    <div class="skills-tabs reveal">
      <button class="skill-tab active" data-cat="all">All</button>
      <button class="skill-tab" data-cat="frontend">Frontend</button>
      <button class="skill-tab" data-cat="backend">Backend</button>
      <button class="skill-tab" data-cat="creative">Creative</button>
      <button class="skill-tab" data-cat="technical">Technical</button>
    </div>
    <div class="skills-grid" id="skillsGrid">
      <?php foreach ($skills as $skill): ?>
      <div class="skill-card reveal" data-cat="<?= htmlspecialchars($skill['category']) ?>">
        <div class="skill-icon">
          <i class="fa-solid <?= htmlspecialchars($skill['icon'] ?: 'fa-star') ?>"></i>
        </div>
        <div class="skill-info">
          <div class="skill-header">
            <span class="skill-name"><?= htmlspecialchars($skill['name']) ?></span>
            <span class="skill-percent"><?= $skill['level'] ?>%</span>
          </div>
          <div class="skill-bar">
            <div class="skill-fill" data-width="<?= $skill['level'] ?>"></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- PROJECTS -->
<section id="projects">
  <div class="container">
    <div class="section-header reveal">
      <p class="section-label">My Work</p>
      <h2 class="section-title">Featured <span>Projects</span></h2>
      <p class="section-desc">Projects I've built — click to explore, download, or view live demos.</p>
    </div>
    <div class="project-filters reveal">
      <button class="pf-btn active" data-pcat="all">All</button>
      <button class="pf-btn" data-pcat="web">Web Apps</button>
      <button class="pf-btn" data-pcat="design">Design</button>
      <button class="pf-btn" data-pcat="video">Video</button>
      <button class="pf-btn" data-pcat="other">Other</button>
    </div>
    <div class="projects-grid" id="projectsGrid">
      <?php foreach ($projects as $p): ?>
      <div class="project-card reveal" data-pcat="<?= htmlspecialchars($p['category']) ?>">
        <div class="project-cover">
          <?php if (!empty($p['cover_image'])): ?>
          <img src="<?= htmlspecialchars($p['cover_image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>"
               onerror="this.parentElement.classList.add('no-img')" loading="lazy"/>
          <?php else: ?>
          <div class="project-placeholder">
            <i class="fa-solid fa-code"></i>
          </div>
          <?php endif; ?>
          <?php if ($p['is_featured']): ?>
          <span class="featured-badge"><i class="fa-solid fa-star"></i> Featured</span>
          <?php endif; ?>
          <div class="project-overlay">
            <div class="project-links">
              <?php if (!empty($p['demo_url'])): ?>
              <a href="<?= htmlspecialchars($p['demo_url']) ?>" target="_blank" class="proj-link" title="Live Demo">
                <i class="fa-solid fa-external-link"></i>
              </a>
              <?php endif; ?>
              <?php if (!empty($p['github_url'])): ?>
              <a href="<?= htmlspecialchars($p['github_url']) ?>" target="_blank" class="proj-link" title="GitHub">
                <i class="fa-brands fa-github"></i>
              </a>
              <?php endif; ?>
              <?php if (!empty($p['video_url'])): ?>
              <a href="<?= htmlspecialchars($p['video_url']) ?>" target="_blank" class="proj-link" title="Watch Video">
                <i class="fa-solid fa-play"></i>
              </a>
              <?php endif; ?>
              <?php if (!empty($p['file_path'])): ?>
              <a href="<?= htmlspecialchars($p['file_path']) ?>" download class="proj-link" title="Download">
                <i class="fa-solid fa-download"></i>
              </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <div class="project-body">
          <span class="project-cat"><?= htmlspecialchars(ucfirst($p['category'])) ?></span>
          <h3><?= htmlspecialchars($p['title']) ?></h3>
          <p><?= htmlspecialchars(substr($p['description'], 0, 120)) ?><?= strlen($p['description']) > 120 ? '...' : '' ?></p>
          <?php if (!empty($p['tech_stack'])): ?>
          <div class="tech-tags">
            <?php foreach (explode(',', $p['tech_stack']) as $tech): ?>
            <span><?= htmlspecialchars(trim($tech)) ?></span>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (empty($projects)): ?>
      <div class="empty-state">
        <i class="fa-solid fa-folder-open"></i>
        <p>Projects coming soon!</p>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- REVIEWS -->
<section id="reviews">
  <div class="container">
    <div class="section-header reveal">
      <p class="section-label">Testimonials</p>
      <h2 class="section-title">What People <span>Say</span></h2>
    </div>
    <div class="reviews-slider-wrap">
      <div class="reviews-slider" id="reviewsSlider">
        <?php if (!empty($reviews)): ?>
          <?php foreach ($reviews as $i => $r): ?>
          <div class="review-slide <?= $i === 0 ? 'active' : '' ?>">
            <div class="review-card">
              <div class="review-stars">
                <?php for ($j = 0; $j < $r['rating']; $j++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
              </div>
              <p class="review-text">"<?= htmlspecialchars($r['review_text']) ?>"</p>
              <div class="review-author">
                <div class="reviewer-avatar">
                  <?php if (!empty($r['reviewer_avatar'])): ?>
                  <img src="<?= htmlspecialchars($r['reviewer_avatar']) ?>" alt="<?= htmlspecialchars($r['reviewer_name']) ?>"/>
                  <?php else: ?>
                  <div class="avatar-initials"><?= strtoupper(substr($r['reviewer_name'], 0, 1)) ?></div>
                  <?php endif; ?>
                </div>
                <div>
                  <strong><?= htmlspecialchars($r['reviewer_name']) ?></strong>
                  <span><?= htmlspecialchars($r['reviewer_role'] ?? '') ?></span>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="review-slide active">
            <div class="review-card empty-review">
              <p>No reviews yet. Be the first to leave a review!</p>
            </div>
          </div>
        <?php endif; ?>
      </div>
      <?php if (count($reviews) > 1): ?>
      <div class="slider-controls">
        <button class="slider-btn" id="reviewPrev"><i class="fa-solid fa-chevron-left"></i></button>
        <div class="slider-dots" id="reviewDots">
          <?php foreach ($reviews as $i => $r): ?>
          <span class="rdot <?= $i === 0 ? 'active' : '' ?>" data-idx="<?= $i ?>"></span>
          <?php endforeach; ?>
        </div>
        <button class="slider-btn" id="reviewNext"><i class="fa-solid fa-chevron-right"></i></button>
      </div>
      <?php endif; ?>
    </div>

    <!-- Leave a Review -->
    <div class="leave-review reveal">
      <h3>Leave a Review</h3>
      <form id="reviewForm" class="review-form">
        <div class="form-row">
          <div class="form-group">
            <input type="text" name="name" placeholder="Your Name *" required/>
          </div>
          <div class="form-group">
            <input type="email" name="email" placeholder="Your Email"/>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <input type="text" name="role" placeholder="Your Role (e.g. Client, Classmate)"/>
          </div>
          <div class="form-group rating-group">
            <label>Rating:</label>
            <div class="star-rating" id="starRating">
              <i class="fa-solid fa-star" data-val="1"></i>
              <i class="fa-solid fa-star" data-val="2"></i>
              <i class="fa-solid fa-star" data-val="3"></i>
              <i class="fa-solid fa-star" data-val="4"></i>
              <i class="fa-solid fa-star" data-val="5"></i>
            </div>
            <input type="hidden" name="rating" id="ratingInput" value="5"/>
          </div>
        </div>
        <div class="form-group">
          <textarea name="review" rows="4" placeholder="Your review *" required></textarea>
        </div>
        <button type="submit" class="btn-primary">
          <span>Submit Review</span>
          <i class="fa-solid fa-paper-plane"></i>
        </button>
        <div class="form-msg" id="reviewMsg"></div>
      </form>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact">
  <div class="container">
    <div class="contact-grid">
      <div class="contact-info reveal-left">
        <p class="section-label">Get In Touch</p>
        <h2 class="section-title">Let's <span>Connect</span></h2>
        <p class="contact-desc">Have a project, need a website, want phone repair, or just want to say hi? I'm always open to new opportunities.</p>
        <div class="contact-items">
          <a href="tel:<?= htmlspecialchars($s['phone']) ?>" class="contact-item">
            <div class="ci-icon"><i class="fa-solid fa-phone"></i></div>
            <div><strong>Phone</strong><span><?= htmlspecialchars($s['phone']) ?></span></div>
          </a>
          <a href="mailto:<?= htmlspecialchars($s['email']) ?>" class="contact-item">
            <div class="ci-icon"><i class="fa-solid fa-envelope"></i></div>
            <div><strong>Email</strong><span><?= htmlspecialchars($s['email']) ?></span></div>
          </a>
          <div class="contact-item">
            <div class="ci-icon"><i class="fa-solid fa-location-dot"></i></div>
            <div><strong>Location</strong><span><?= htmlspecialchars($s['location']) ?></span></div>
          </div>
        </div>
        <div class="contact-socials">
          <?php if (!empty($s['telegram'])): ?>
          <a href="<?= htmlspecialchars($s['telegram']) ?>" target="_blank" class="social-btn telegram">
            <i class="fa-brands fa-telegram"></i><span>Telegram</span>
          </a>
          <?php endif; ?>
          <?php if (!empty($s['facebook'])): ?>
          <a href="<?= htmlspecialchars($s['facebook']) ?>" target="_blank" class="social-btn facebook">
            <i class="fa-brands fa-facebook"></i><span>Facebook</span>
          </a>
          <?php endif; ?>
          <?php if (!empty($s['instagram'])): ?>
          <a href="<?= htmlspecialchars($s['instagram']) ?>" target="_blank" class="social-btn instagram">
            <i class="fa-brands fa-instagram"></i><span>Instagram</span>
          </a>
          <?php endif; ?>
          <?php if (!empty($s['youtube'])): ?>
          <a href="<?= htmlspecialchars($s['youtube']) ?>" target="_blank" class="social-btn youtube">
            <i class="fa-brands fa-youtube"></i><span>YouTube</span>
          </a>
          <?php endif; ?>
          <?php if (!empty($s['tiktok'])): ?>
          <a href="<?= htmlspecialchars($s['tiktok']) ?>" target="_blank" class="social-btn tiktok">
            <i class="fa-brands fa-tiktok"></i><span>TikTok</span>
          </a>
          <?php endif; ?>
          <?php if (!empty($s['twitter'])): ?>
          <a href="<?= htmlspecialchars($s['twitter']) ?>" target="_blank" class="social-btn twitter">
            <i class="fa-brands fa-x-twitter"></i><span>Twitter/X</span>
          </a>
          <?php endif; ?>
        </div>
      </div>
      <div class="contact-form-wrap reveal-right">
        <form id="contactForm" class="contact-form">
          <div class="form-row">
            <div class="form-group">
              <input type="text" name="name" placeholder="Full Name *" required/>
            </div>
            <div class="form-group">
              <input type="email" name="email" placeholder="Email Address *" required/>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <input type="tel" name="phone" placeholder="Phone Number"/>
            </div>
            <div class="form-group">
              <select name="service">
                <option value="" disabled selected>Service Needed</option>
                <option value="web">Web Development</option>
                <option value="phone">Phone Repair</option>
                <option value="video">Video Editing</option>
                <option value="design">Graphic Design</option>
                <option value="other">Other</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <input type="text" name="subject" placeholder="Subject"/>
          </div>
          <div class="form-group">
            <textarea name="message" rows="5" placeholder="Your Message *" required></textarea>
          </div>
          <button type="submit" class="btn-primary btn-full">
            <span>Send Message</span>
            <i class="fa-solid fa-paper-plane"></i>
          </button>
          <div class="form-msg" id="contactMsg"></div>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer id="footer">
  <div class="container">
    <div class="footer-inner">
      <div class="footer-brand">
        <a href="#hero" class="nav-logo">
          <span class="logo-bracket">&lt;</span>AA<span class="logo-bracket">/&gt;</span>
        </a>
        <p><?= htmlspecialchars($s['tagline']) ?></p>
      </div>
      <div class="footer-links">
        <a href="#about">About</a>
        <a href="#skills">Skills</a>
        <a href="#projects">Projects</a>
        <a href="#reviews">Reviews</a>
        <a href="#contact">Contact</a>
      </div>
      <div class="footer-copy">
        <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($s['site_name']) ?>. All rights reserved.</p>
        <p>Built with <i class="fa-solid fa-heart"></i> in Bahir Dar, Ethiopia</p>
      </div>
    </div>
  </div>
</footer>

<!-- BACK TO TOP -->
<button class="back-top" id="backTop" aria-label="Back to top">
  <i class="fa-solid fa-arrow-up"></i>
</button>

<script src="js/main.js"></script>
</body>
</html>
