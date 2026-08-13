<?php
// =========================================================================
// DYNAMIC PORTFOLIO DATA CONFIGURATION
// Update your site details, content, skills, and projects here!
// =========================================================================

extract(require resource_path('views/partials/portfolio-data.php'));

// Load navigation links from config
$nav_links = require base_path('config/nav_links.php');
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= htmlspecialchars($profile['name']); ?></title>
    <meta name="description" content="<?= htmlspecialchars($profile['name'] . ' | ' . $profile['title']); ?>" />
    <link rel="icon" type="image/x-icon" href="/favicon.ico" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              brand: {
                bg: '#1e73be',      /* Exact Vibrant Ocean/Royal Blue */
                card: '#1b69ad',    /* Subtle contrast blue for cards */
                light: '#e0f2fe',   /* Light blue for subtle highlights */
                border: '#ffffff33' /* Semi-transparent white border */
              }
            }
          }
        }
      };
    </script>
    <style>
      body {
        font-family: 'Inter', system-ui, sans-serif;
      }
      /* Animations: floating shapes, fly-in, marquee, reveal */
      .floating { animation: float 6s ease-in-out infinite; }
      .floating-fast { animation: float 4s ease-in-out infinite; }
      .float-delay-1 { animation-delay: 0s; }
      .float-delay-2 { animation-delay: 0.9s; }
      .float-delay-3 { animation-delay: 1.6s; }

      @keyframes float {
        0% { transform: translateY(0) translateX(0) rotate(0deg); opacity: 0.95; }
        50% { transform: translateY(-18px) translateX(6px) rotate(6deg); opacity: 1; }
        100% { transform: translateY(0) translateX(0) rotate(0deg); opacity: 0.95; }
      }

      .fly-in { transform: translateY(12px); opacity: 0; transition: transform 700ms cubic-bezier(.2,.9,.3,1), opacity 700ms; }
      .fly-in.animate-in { transform: translateY(0); opacity: 1; }

      /* simple marquee */
      .marquee { overflow: hidden; white-space: nowrap; }
      .marquee-track { display: inline-block; padding-left: 100%; animation: marquee 18s linear infinite; }
      @keyframes marquee { 0% { transform: translateX(0%); } 100% { transform: translateX(-100%); } }

      /* small decorative shape styles */
      .shape { position: absolute; border-radius: 9999px; opacity: .95; mix-blend-mode: screen; }
      .shape-1 { width: 120px; height: 120px; background: rgba(96,165,250,.18); left: 6%; top: 18%; }
      .shape-2 { width: 180px; height: 180px; background: rgba(11,61,145,.12); right: 8%; top: 26%; }
      .shape-3 { width: 90px; height: 90px; background: rgba(30,115,190,.14); left: 34%; top: 58%; }

      /* reveal helper */
      .reveal { opacity: 0; transform: translateY(10px); transition: opacity 700ms ease, transform 700ms ease; }
      .reveal.visible { opacity: 1; transform: translateY(0); }

      /* parallax background */
      .parallax-bg { background-attachment: fixed; background-position: center; background-repeat: no-repeat; background-size: cover; }

      /* staggered card animations */
      .card-stagger { opacity: 0; transform: translateX(-20px); transition: opacity 600ms ease, transform 600ms ease; }
      .card-stagger.visible { opacity: 1; transform: translateX(0); }
      .card-stagger:nth-child(1) { transition-delay: 0ms; }
      .card-stagger:nth-child(2) { transition-delay: 120ms; }
      .card-stagger:nth-child(3) { transition-delay: 240ms; }
      .card-stagger:nth-child(4) { transition-delay: 360ms; }
      .card-stagger:nth-child(5) { transition-delay: 480ms; }
      .card-stagger:nth-child(6) { transition-delay: 600ms; }
    </style>
  </head>

  <body class="bg-brand-bg text-white antialiased">
    <!-- Navigation Bar -->
    <header class="fixed inset-x-0 top-0 z-50 bg-brand-bg/95 backdrop-blur-sm">
      <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-6">
        <a href="<?= route('welcome'); ?>" class="text-xl font-bold tracking-tight text-white"><?= htmlspecialchars($profile['short_name']); ?></a>
        
        <nav class="hidden items-center gap-8 text-sm font-medium text-white/90 md:flex">
          <?php foreach ($nav_links as $link): ?>
            <a href="<?= $link['url']; ?>" class="transition hover:text-white"><?= htmlspecialchars($link['label']); ?></a>
          <?php endforeach; ?>
          <?php if (auth()->check()): ?>
            <a href="{{ route('dashboard') }}" class="px-3 py-1 text-white bg-white/20 rounded-lg hover:bg-white/30 transition">Dashboard</a>
          <?php endif; ?>
        </nav>

        <!-- Hamburger Icon (Visible on mobile only) -->
        <button id="mobile-menu-button" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-white/90 hover:bg-white/10 focus:outline-none md:hidden" aria-expanded="false">
          <i class="fas fa-bars text-xl" id="menu-icon"></i>
        </button>
      </div>

      <!-- Mobile Dropdown Menu -->
      <div id="mobile-menu" class="hidden md:hidden bg-brand-bg px-6 pb-6 space-y-3 border-b border-white/10">
        <?php foreach ($nav_links as $link): ?>
          <a href="<?= $link['url']; ?>" class="block text-base font-medium text-white/90 hover:text-white transition py-1"><?= htmlspecialchars($link['label']); ?></a>
        <?php endforeach; ?>
        <?php if (auth()->check()): ?>
          <a href="{{ route('dashboard') }}" class="block text-center px-4 py-2 text-white bg-white/20 rounded-lg hover:bg-white/30 transition mt-2">Dashboard</a>
        <?php endif; ?>
      </div>
    </header>

    <!-- Decorative floating shapes + marquee -->
    <div aria-hidden="true" class="pointer-events-none">
      <div class="shape shape-1 floating float-delay-1"></div>
      <div class="shape shape-2 floating-fast float-delay-2"></div>
      <div class="shape shape-3 floating float-delay-3"></div>
    </div>

    <div class="mx-auto max-w-6xl px-6 mt-6">
      <div class="rounded-md bg-white/5 py-2 px-4 marquee text-sm text-white/90">
        <div class="marquee-track">Welcome to My Portfolio Page •Ask for Website development • system deployments • contact me 24/7 •</div>
      </div>
    </div>

    <main id="home" class="pt-28">
      <!-- Hero Section -->
      <section class="mx-auto max-w-6xl px-6">
        <div class="reveal fly-in">
          <!-- subtle intro line that will fly in -->
          <p class="text-sm uppercase tracking-[0.32em] text-white/80">Full-Stack Developer & Systems Specialist</p>
        </div>
      </section>
      <section class="bg-brand-bg">
        <div class="mx-auto grid max-w-6xl gap-12 px-6 py-16 md:grid-cols-12 md:items-center">
          
          <!-- Dynamic Profile Image -->
          <div class="md:col-span-5 flex justify-center">
            <div class="w-full max-w-sm aspect-square overflow-hidden rounded-[2rem] bg-white/10 shadow-xl border-2 border-white/20">
              <img src="<?= htmlspecialchars($profile['avatar']); ?>" alt="<?= htmlspecialchars($profile['name']); ?>" class="h-full w-full object-cover object-center" />
            </div>
          </div>

          <!-- Hero Text -->
          <div class="md:col-span-7">
            
            <!-- Typewriter Heading Structure -->
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold leading-tight text-white min-h-[3.5rem] flex items-center">
              <span id="typewriter" class="text-brand-light"></span>
              <span class="animate-pulse text-white font-normal ml-1">|</span>
            </h1>

            <p class="mt-6 max-w-xl text-lg leading-8 text-white/80">
              A young Developer who is passionate about creating innovative web solutions.
            </p>
            <div class="mt-8 flex flex-wrap gap-4">
              <a href="<?= route('about'); ?>" class="inline-flex items-center justify-center rounded-full bg-white px-8 py-3 text-sm font-semibold text-brand-bg transition hover:bg-brand-light">About Me</a>
              <a href="<?= route('work'); ?>" class="inline-flex items-center justify-center rounded-full border border-white px-8 py-3 text-sm font-semibold text-white transition hover:bg-white/10">View Work</a>
            </div>
          </div>

        </div>
      </section>

      <section class="bg-brand-bg py-20 border-t border-white/10">
        <div class="mx-auto max-w-6xl px-6">
          <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <a href="<?= route('about'); ?>" class="rounded-3xl border border-white/10 bg-white/5 p-8 transition hover:bg-white/10">
              <p class="text-sm uppercase tracking-[0.28em] text-white/70">About Me</p>
              <h3 class="mt-4 text-2xl font-semibold text-white">Who I am</h3>
              <p class="mt-3 text-sm leading-6 text-white/80">Learn about my background, skills, and experience.</p>
            </a>
            <a href="<?= route('work'); ?>" class="rounded-3xl border border-white/10 bg-white/5 p-8 transition hover:bg-white/10">
              <p class="text-sm uppercase tracking-[0.28em] text-white/70">Work</p>
              <h3 class="mt-4 text-2xl font-semibold text-white">Featured projects</h3>
              <p class="mt-3 text-sm leading-6 text-white/80">See the systems and applications I have built.</p>
            </a>
            <a href="<?= route('projects'); ?>" class="rounded-3xl border border-white/10 bg-white/5 p-8 transition hover:bg-white/10">
              <p class="text-sm uppercase tracking-[0.28em] text-white/70">Projects</p>
              <h3 class="mt-4 text-2xl font-semibold text-white">Portfolio</h3>
              <p class="mt-3 text-sm leading-6 text-white/80">Explore the portfolio details in a clean layout.</p>
            </a>
            
          </div>
        </div>
      </section>
    </main>

    <!-- Dynamic Footer -->
    <footer class="border-t border-white/10 bg-brand-bg py-8 text-center text-sm text-white/70">
      &copy; <?= $profile['year']; ?> <?= htmlspecialchars($profile['name']); ?>. All rights reserved.
    
        <div class="mt-4 flex justify-center gap-4" aria-label="Social links">
          <a href="https://vm.tiktok.com/ZS9kNGUNNFYPf-ZAf5q/" target="_blank" rel="noopener noreferrer" aria-label="TikTok" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/5 hover:bg-white/10 text-white transition">
          <i class="fab fa-tiktok" aria-hidden="true"></i>
        </a>
        <a href="https://instagram.com/johnstone.junior.450229" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/5 hover:bg-white/10 text-white transition">
          <i class="fab fa-instagram" aria-hidden="true"></i>
        </a>
        <a href="https://wa.me/255698088657" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/5 hover:bg-white/10 text-white transition">
          <i class="fab fa-whatsapp" aria-hidden="true"></i>
        </a>
        <a href="https://www.linkedin.com/in/johnson-rafael-672ab6336?utm_source=share_via&utm_content=profile&utm_medium=member_android" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/5 hover:bg-white/10 text-white transition">
          <i class="fab fa-linkedin" aria-hidden="true"></i>
        </a>
        <a href="https://github.com/johnsonrafael2580-sys" target="_blank" rel="noopener noreferrer" aria-label="GitHub" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/5 hover:bg-white/10 text-white transition">
          <i class="fab fa-github" aria-hidden="true"></i>
        </a>
      </div>
    </footer>

    <!-- Typewriter Animation Script -->
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const words = <?= json_encode($profile['hero_titles'] ?? [$profile['hero_heading'] ?? 'Meet Johnson Rafael.']); ?>;
        let wordIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        const target = document.getElementById('typewriter');

        if (!target || !words.length) return;

        function type() {
          const currentWord = words[wordIndex];
          
          if (isDeleting) {
            target.textContent = currentWord.substring(0, charIndex - 1);
            charIndex--;
          } else {
            target.textContent = currentWord.substring(0, charIndex + 1);
            charIndex++;
          }

          let speed = isDeleting ? 40 : 80;

          if (!isDeleting && charIndex === currentWord.length) {
            speed = 2000; // Subiri sekunde 2 kabla ya kufuta
            isDeleting = true;
          } else if (isDeleting && charIndex === 0) {
            isDeleting = false;
            wordIndex = (wordIndex + 1) % words.length;
            speed = 400;
          }

          setTimeout(type, speed);
        }

        type();
      });
    </script>

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');
        const icon = document.getElementById('menu-icon');

        if(btn && menu) {
          btn.addEventListener('click', function() {
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', !expanded);
            menu.classList.toggle('hidden');
            
            // Toggle icon between bars and X
            if (icon) {
              icon.classList.toggle('fa-bars');
              icon.classList.toggle('fa-xmark');
            }
          });
        }
      });
    </script>
    <script>
      // Count animation helper
      (function(){
        const easeOut = t => 1 - Math.pow(1 - t, 3);

        function animateValue(el, start, end, duration){
          const startTime = performance.now();
          function frame(now){
            const t = Math.min(1, (now - startTime) / duration);
            const v = Math.round(start + (end - start) * easeOut(t));
            el.textContent = v;
            if(t < 1) requestAnimationFrame(frame);
          }
          requestAnimationFrame(frame);
        }

        // Animate bar fill
        function setBarFill(barEl, percent, duration){
          barEl.style.transition = `width ${duration}ms cubic-bezier(.2,.9,.3,1)`;
          requestAnimationFrame(()=> barEl.style.width = percent + '%');
        }

        const io = new IntersectionObserver((entries, obs) => {
          entries.forEach(entry => {
            if(!entry.isIntersecting) return;
            const el = entry.target;
            if(el.classList.contains('count')){
              const target = parseInt(el.getAttribute('data-target') || '0', 10);
              animateValue(el, 0, target, 1200);
              // fill bar sibling
              const bar = el.closest('.skill')?.querySelector('[data-fill-target]');
              if(bar){ setBarFill(bar, target, 1200); }
              obs.unobserve(el);
            }
          });
        }, { threshold: 0.25 });

        document.querySelectorAll('.count').forEach(c => io.observe(c));

        // Also ensure bar elements have initial width 0
        document.querySelectorAll('[data-fill-target]').forEach(b=> b.style.width = '0%');
      })();
    </script>
    <script>
      (function(){
        // Reveal and fly-in elements + card stagger
        const io = new IntersectionObserver((entries, obs) => {
          entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            if (entry.target.classList.contains('reveal')) entry.target.classList.add('visible');
            if (entry.target.classList.contains('fly-in')) entry.target.classList.add('animate-in');
            if (entry.target.classList.contains('card-stagger')) entry.target.classList.add('visible');
            obs.unobserve(entry.target);
          });
        }, { threshold: 0.15 });

        document.querySelectorAll('.reveal, .fly-in, .card-stagger').forEach(el => io.observe(el));

        // marquee pause on hover
        document.querySelectorAll('.marquee').forEach(m => {
          const track = m.querySelector('.marquee-track');
          if (!track) return;
          m.addEventListener('mouseenter', () => track.style.animationPlayState = 'paused');
          m.addEventListener('mouseleave', () => track.style.animationPlayState = 'running');
        });

        // Parallax scroll effect
        const parallaxElements = document.querySelectorAll('[data-parallax]');
        if(parallaxElements.length > 0){
          window.addEventListener('scroll', () => {
            parallaxElements.forEach(el => {
              const speed = parseFloat(el.getAttribute('data-parallax') || '0.5');
              const yPos = window.scrollY * speed;
              el.style.backgroundPosition = `center ${yPos}px`;
            });
          }, { passive: true });
        }
      })();
    </script>
  </body>
</html>