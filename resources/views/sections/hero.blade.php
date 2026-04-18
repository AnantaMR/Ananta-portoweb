{{-- ============================================
     HERO
     ============================================ --}}
<section id="hero" class="relative min-h-screen flex items-center pt-24 overflow-hidden">

    {{-- Animated background grid --}}
    <div class="hero-grid absolute inset-0 bg-grid opacity-40 pointer-events-none"></div>

    {{-- Animated radial glow --}}
    <div class="hero-glow-bg absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] rounded-full bg-radial-glow blur-3xl pointer-events-none"></div>

    {{-- Decorative wavy lines (top right) --}}
    <svg class="absolute top-24 right-8 w-48 h-40 opacity-20 hidden lg:block animate-float" viewBox="0 0 200 160" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M10 30 C40 10, 80 50, 110 30 S170 10, 195 30"  stroke="#1a8a52" stroke-width="1.2" stroke-linecap="round" fill="none"/>
        <path d="M10 55 C40 35, 80 75, 110 55 S170 35, 195 55"  stroke="#1a8a52" stroke-width="0.8" stroke-linecap="round" fill="none"/>
        <path d="M10 80 C40 60, 80 100, 110 80 S170 60, 195 80" stroke="#00ff95" stroke-width="0.6" stroke-linecap="round" fill="none"/>
        <path d="M10 105 C40 85, 80 125, 110 105 S170 85, 195 105" stroke="#1a8a52" stroke-width="0.5" stroke-linecap="round" fill="none"/>
        <path d="M10 130 C40 110, 80 150, 110 130 S170 110, 195 130" stroke="#1a8a52" stroke-width="0.3" stroke-linecap="round" fill="none"/>
    </svg>

    {{-- Decorative wavy lines (bottom left) --}}
    <svg class="absolute bottom-16 left-6 w-40 h-32 opacity-15 hidden lg:block" viewBox="0 0 160 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M5 20 C30 5, 60 40, 90 20 S140 5, 158 20"   stroke="#1a8a52" stroke-width="1"   stroke-linecap="round" fill="none"/>
        <path d="M5 45 C30 30, 60 65, 90 45 S140 30, 158 45"  stroke="#00ff95" stroke-width="0.7" stroke-linecap="round" fill="none"/>
        <path d="M5 70 C30 55, 60 90, 90 70 S140 55, 158 70"  stroke="#1a8a52" stroke-width="0.5" stroke-linecap="round" fill="none"/>
        <path d="M5 95 C30 80, 60 115, 90 95 S140 80, 158 95" stroke="#1a8a52" stroke-width="0.3" stroke-linecap="round" fill="none"/>
    </svg>

    <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-12 grid lg:grid-cols-2 gap-12 items-center w-full">

        {{-- Left: Text --}}
        <div class="space-y-6">

            {{-- Status badge --}}
            <div class="hero-badge pill pill-glow">
                {{ $profile['status'] }}
            </div>

            {{-- Subtitle --}}
            <p class="hero-sub text-sm tracking-[0.4em] uppercase text-slytherin-400">
                Fullstack Developer
            </p>

            {{-- Title --}}
            <h1 class="hero-title font-serif text-5xl md:text-6xl lg:text-7xl font-medium leading-[1.05] text-white">
                {{ $profile['first_name'] }}
                <br>
                <span class="gradient-text">{{ $profile['last_name'] }}</span>
            </h1>

            {{-- Call name --}}
            <p class="hero-callname text-base text-slytherin-300 italic font-serif">
                — call me <span class="text-slytherin-400 not-italic font-medium">{{ $profile['call_name'] }}</span>
            </p>

            {{-- Typed roles --}}
            <p class="text-lg text-slytherin-100/80">
                Currently <span id="typed-roles" class="text-slytherin-400 font-medium"></span>
            </p>

            {{-- Description --}}
            <p class="hero-desc text-base text-slytherin-100/60 max-w-xl leading-relaxed">
                {{ $profile['tagline'] }}
            </p>

            {{-- Buttons --}}
            <div class="hero-buttons flex flex-wrap gap-4 pt-4">
                <a href="#experience" class="btn-primary">
                    <span>View My Work</span>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                <a href="#contact" class="btn-outline">
                    <span>Get in Touch</span>
                </a>
            </div>

            {{-- Scroll cue --}}
            <div class="hidden md:flex items-center gap-3 pt-12 text-xs tracking-[0.3em] uppercase text-slytherin-400/60">
                <span>Scroll</span>
                <span class="w-12 h-[1px] bg-slytherin-400/40"></span>
            </div>
        </div>

        {{-- Right: Avatar + Stats --}}
        <div class="hero-avatar relative flex items-center justify-center lg:justify-end">

            <div class="relative">

                {{-- Pulsating rectangle glow behind the photo --}}
                <div class="absolute -inset-[3px] rounded-3xl animate-ring-pulse pointer-events-none"
                     style="background: linear-gradient(135deg, #1a8a52 0%, #00ff95 50%, #053a22 100%); filter: blur(6px);"></div>

                {{-- Avatar frame --}}
                <div class="relative w-56 h-72 md:w-64 md:h-80 rounded-3xl p-[3px]"
                     style="background: linear-gradient(135deg, #1a8a52 0%, #053a22 50%, #02261a 100%);">
                    <div class="w-full h-full rounded-[22px] overflow-hidden"
                         style="background: linear-gradient(160deg, #0a0a0a 0%, #02261a 100%);">

                        <img src="/img/profilephoto.jpeg" alt="{{ $profile['call_name'] }}" class="w-full h-full object-cover object-top">

                    </div>
                </div>

                {{-- Floating stat chips --}}
                <div class="absolute -right-4 md:-right-8 top-8 space-y-3">
                    @foreach($stats as $stat)
                        <div class="stat-chip glass-card px-4 py-2.5 text-right min-w-[100px]">
                            <div class="text-lg font-semibold text-slytherin-300 leading-none">{{ $stat['value'] }}</div>
                            <div class="text-[10px] text-slytherin-100/40 tracking-wider uppercase mt-1">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>

                {{-- Decorative tag bottom-left --}}
                <div class="absolute -left-4 md:-left-8 -bottom-4 glass-card px-4 py-2.5">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-glow shadow-[0_0_8px_#00ff95] animate-pulse-glow"></span>
                        <span class="text-xs text-slytherin-100/80">Available worldwide</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
