<!-- Selected Projects Section -->
<section id="work" class="bg-brand-bg py-20 border-t border-white/10">
  <div class="mx-auto max-w-6xl px-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
      <div>
        <p class="text-xs uppercase tracking-widest text-white/70 font-semibold">Projects</p>
        <h2 class="mt-2 text-3xl font-bold text-white">Major Project i have Done so far!</h2>
      </div>
      <a href="{{ route('projects') }}" class="mt-4 md:mt-0 text-sm font-semibold underline underline-offset-4 hover:text-white/80">View all portfolio</a>
    </div>

    <!-- Dynamic Projects Loop -->
    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3" id="projects-grid">
      @foreach ($projects as $project)
        <article class="p-6 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition card-stagger flex flex-col justify-between group">
          <div>
            <!-- Live Website Preview / Image Container -->
            <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer" class="block overflow-hidden rounded-xl mb-5 border border-white/10 relative group-hover:border-white/30 transition">
              <img 
                src="{{ $project['image'] ?? 'https://image.thum.io/get/width/600/crop/800/' . $project['url'] }}" 
                alt="{{ $project['title'] }}" 
                class="w-full h-48 object-cover object-top transition-transform duration-500 group-hover:scale-105"
                loading="lazy"
              />
              <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                <span class="bg-white/20 backdrop-blur-md text-white text-xs px-3 py-1.5 rounded-full font-medium flex items-center gap-1.5 border border-white/20">
                  Open Platform<i class="fas fa-external-link-alt text-[10px]"></i>
                </span>
              </div>
            </a>

            <!-- Category & Title -->
            <span class="text-xs uppercase tracking-wider text-white/70 font-semibold">{{ $project['category'] }}</span>
            <h3 class="mt-2 text-2xl font-bold text-white group-hover:text-brand-light transition">
              <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer">
                {{ $project['title'] }}
              </a>
            </h3>
            
            <!-- Description -->
            <p class="mt-3 text-sm leading-relaxed text-white/80">{{ $project['description'] }}</p>
          </div>

          <!-- Bottom Link Button -->
          <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between">
            <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm font-semibold text-white hover:underline transition">
              Visit Website <i class="fas fa-arrow-up-right-from-square text-xs"></i>
            </a>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>