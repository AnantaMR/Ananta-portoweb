{{-- ============================================
     PUBLICATION
     ============================================ --}}
<section id="publication" class="section-padding relative">

    <div class="max-w-7xl mx-auto">

        <div class="mb-14" data-aos="fade-up">
            <p class="section-label">Research & Publication</p>
            <h2 class="reveal-title section-title">
                Published in <span class="gradient-text">IEEE</span>
            </h2>
        </div>

        <div class="pub-card glass-card glass-card-hover p-8 md:p-10 relative overflow-hidden" data-aos="fade-up">

            {{-- IEEE-style ribbon --}}
            <div class="absolute top-0 left-0 w-full h-1"
                 style="background: linear-gradient(90deg, #1a8a52 0%, #053a22 100%);"></div>

            {{-- Decorative book icon --}}
            <div class="absolute top-8 right-8 opacity-10">
                <svg class="w-32 h-32" viewBox="0 0 24 24" fill="none" stroke="#1a8a52" stroke-width="1">
                    <path d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2zM22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/>
                </svg>
            </div>

            <div class="relative max-w-3xl">

                {{-- Tags --}}
                <div class="flex flex-wrap gap-2 mb-5">
                    <span class="pill" style="background: rgba(26,138,82,0.15); border-color: rgba(26,138,82,0.4);">
                        {{ $publication['venue'] }}
                    </span>
                    <span class="pill">{{ $publication['topic'] }}</span>
                </div>

                {{-- Title --}}
                <h3 class="font-serif text-2xl md:text-3xl font-medium text-white leading-snug mb-5">
                    "{{ $publication['title'] }}"
                </h3>

                {{-- Summary --}}
                <p class="text-base text-slytherin-100/65 leading-relaxed mb-6">
                    {{ $publication['summary'] }}
                </p>

                {{-- CTA --}}
                <a href="#" class="inline-flex items-center gap-2 text-sm text-slytherin-300 hover:text-slytherin-200 transition-colors group">
                    <span class="border-b border-slytherin-500/40 group-hover:border-slytherin-400">Read on IEEE Xplore</span>
                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M7 17L17 7M17 7H8M17 7V16" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>

    </div>
</section>
