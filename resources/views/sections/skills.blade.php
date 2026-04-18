{{-- ============================================
     SKILLS
     ============================================ --}}
<section id="skills" class="section-padding relative overflow-hidden">

    {{-- Decorative wavy lines (top right) --}}
    <svg class="absolute top-0 right-0 w-64 h-48 opacity-10 pointer-events-none" viewBox="0 0 260 190" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M20 25 C60 5, 110 55, 150 25 S220 5, 255 25"   stroke="#1a8a52" stroke-width="1.2" stroke-linecap="round" fill="none"/>
        <path d="M20 55 C60 35, 110 85, 150 55 S220 35, 255 55"  stroke="#00ff95" stroke-width="0.8" stroke-linecap="round" fill="none"/>
        <path d="M20 85 C60 65, 110 115, 150 85 S220 65, 255 85" stroke="#1a8a52" stroke-width="0.6" stroke-linecap="round" fill="none"/>
        <path d="M20 115 C60 95, 110 145, 150 115 S220 95, 255 115" stroke="#1a8a52" stroke-width="0.4" stroke-linecap="round" fill="none"/>
    </svg>

    {{-- Decorative wavy lines (bottom left) --}}
    <svg class="absolute bottom-0 left-0 w-52 h-36 opacity-10 pointer-events-none" viewBox="0 0 210 140" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M5 20 C40 5, 80 45, 115 20 S175 5, 208 20"   stroke="#1a8a52" stroke-width="1"   stroke-linecap="round" fill="none"/>
        <path d="M5 50 C40 35, 80 75, 115 50 S175 35, 208 50"  stroke="#00ff95" stroke-width="0.7" stroke-linecap="round" fill="none"/>
        <path d="M5 80 C40 65, 80 105, 115 80 S175 65, 208 80" stroke="#1a8a52" stroke-width="0.5" stroke-linecap="round" fill="none"/>
        <path d="M5 110 C40 95, 80 130, 115 110 S175 95, 208 110" stroke="#1a8a52" stroke-width="0.3" stroke-linecap="round" fill="none"/>
    </svg>

    <div class="max-w-7xl mx-auto">

        <div class="text-center mb-14" data-aos="fade-up">
            <p class="section-label justify-center" style="display: inline-flex;">Capabilities</p>
            <h2 class="reveal-title section-title">
                Tools of <span class="gradient-text">the trade</span>
            </h2>
            <p class="text-base text-slytherin-100/60 max-w-2xl mx-auto">
                A curated stack — the technologies I reach for when I want to build something serious.
            </p>
        </div>

        {{-- Skills grid --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($skills as $i => $skill)
                <div class="skill-card glass-card glass-card-hover p-5"
                     data-aos="fade-up"
                     data-aos-delay="{{ $i * 80 }}">

                    <div class="text-3xl mb-3">{{ $skill['icon'] }}</div>
                    <h3 class="text-sm font-medium text-white mb-3 tracking-wide">{{ $skill['name'] }}</h3>

                    {{-- Bar --}}
                    <div class="relative h-[3px] rounded-full bg-slytherin-900 overflow-hidden">
                        <div class="skill-bar-fill absolute top-0 left-0 h-full rounded-full"
                             data-target="{{ $skill['level'] }}"
                             style="width: 0%; background: linear-gradient(90deg, #053a22, #1a8a52, #6dbf91);"></div>
                    </div>

                    <div class="mt-2 text-right text-[10px] font-mono text-slytherin-400/70">
                        {{ $skill['level'] }}%
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Bottom note --}}
        <div class="mt-12 text-center" data-aos="fade-up">
            <p class="text-sm text-slytherin-100/40 italic font-serif">
                "The best tool is the one you can use to ship something that matters."
            </p>
        </div>
    </div>
</section>
