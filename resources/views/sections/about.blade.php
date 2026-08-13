<!-- Intro / About Section -->
<section id="about" class="bg-brand-bg py-20 border-t border-white/10">
  <div class="mx-auto max-w-6xl px-6">
    <div class="grid gap-12 md:grid-cols-12">
      <div class="md:col-span-4 flex items-center gap-4">
        <div class="h-[1px] w-20 bg-white/40"></div>
        <span class="text-sm uppercase tracking-widest text-white/80 font-medium">Intro</span>
      </div>
      <div class="md:col-span-8">
        <p class="text-lg md:text-xl leading-relaxed text-white/90">
          {{ $profile['bio'] ?? 'About content here' }}
        </p>
        
        <!-- Dynamic Highlights Loop -->
        <div class="mt-12 grid grid-cols-2 gap-6 sm:grid-cols-4">
          @foreach ($highlights as $item)
            <div class="p-4 rounded-xl bg-white/5 border border-white/10">
              <p class="text-xs uppercase tracking-wider text-white/70">{{ $item['label'] }}</p>
              <p class="mt-2 text-lg font-bold text-white">{{ $item['value'] }}</p>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>
