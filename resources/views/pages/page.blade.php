@php
$nav_links = config('nav_links');
@endphp
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $pageTitle ?? ucfirst($section) }} | {{ $profile['name'] }}</title>
    <meta name="description" content="{{ $profile['name'] }} | {{ $profile['title'] }}" />
    <link rel="icon" type="image/x-icon" href="/favicon.ico" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              brand: {
                bg: '#1e73be',
                card: '#1b69ad',
                light: '#e0f2fe',
                border: '#ffffff33'
              }
            }
          }
        }
      };
    </script>
    <style>
      body { font-family: 'Inter', system-ui, sans-serif; }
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
      .marquee { overflow: hidden; white-space: nowrap; }
      .marquee-track { display: inline-block; padding-left: 100%; animation: marquee 18s linear infinite; }
      @keyframes marquee { 0% { transform: translateX(0%); } 100% { transform: translateX(-100%); } }
      .shape { position: absolute; border-radius: 9999px; opacity: .95; mix-blend-mode: screen; }
      .shape-1 { width: 120px; height: 120px; background: rgba(96,165,250,.18); left: 6%; top: 18%; }
      .shape-2 { width: 180px; height: 180px; background: rgba(11,61,145,.12); right: 8%; top: 26%; }
      .shape-3 { width: 90px; height: 90px; background: rgba(30,115,190,.14); left: 34%; top: 58%; }
      .reveal { opacity: 0; transform: translateY(10px); transition: opacity 700ms ease, transform 700ms ease; }
      .reveal.visible { opacity: 1; transform: translateY(0); }
      .parallax-bg { background-attachment: fixed; background-position: center; background-repeat: no-repeat; background-size: cover; }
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
    <header class="fixed inset-x-0 top-0 z-50 bg-brand-bg/95 backdrop-blur-sm">
      <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-6">
        <a href="{{ route('welcome') }}" class="text-xl font-bold tracking-tight text-white">{{ $profile['short_name'] }}</a>
        <nav class="hidden items-center gap-8 text-sm font-medium text-white/90 md:flex">
          @foreach ($nav_links as $link)
            <a href="{{ $link['url'] }}" class="transition hover:text-white">{{ $link['label'] }}</a>
          @endforeach
        </nav>
      </div>
    </header>

    <div class="mx-auto max-w-6xl px-6 mt-28">
      <div class="rounded-md bg-white/5 py-2 px-4 marquee text-sm text-white/90">
        <div class="marquee-track">Welcome to My Portfolio updates • New projects • System deployments • Contact me through email on contact link • I'm 24/7 available •</div>
      </div>
    </div>

    <main class="pt-10">
      <section class="mx-auto max-w-6xl px-6 py-16">
        <div class="reveal fly-in">
          <p class="text-sm uppercase tracking-[0.32em] text-white/80">{{ $pageTitle }} page</p>
        </div>
        <div class="mt-8">
          <h1 class="text-4xl font-bold tracking-tight text-white">{{ $pageTitle }}</h1>
          <p class="mt-4 max-w-3xl text-lg leading-8 text-white/80">This page contains the dedicated {{ strtolower($pageTitle) }} section on its own route.</p>
        </div>
      </section>

      @include('sections.' . $section)
    </main>

    <footer class="border-t border-white/10 bg-brand-bg py-8 text-center text-sm text-white/70">
      &copy; {{ $profile['year'] }} {{ $profile['name'] }}. All rights reserved.
    </footer>

    <script>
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
      document.querySelectorAll('.marquee').forEach(m => {
        const track = m.querySelector('.marquee-track');
        if (!track) return;
        m.addEventListener('mouseenter', () => track.style.animationPlayState = 'paused');
        m.addEventListener('mouseleave', () => track.style.animationPlayState = 'running');
      });
    </script>
  </body>
</html>
