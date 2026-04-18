{{-- ============================================
     EXPERIENCE
     ============================================ --}}
<section id="experience" class="section-padding relative">

    <div class="max-w-7xl mx-auto">

        <div class="mb-14" data-aos="fade-up">
            <p class="section-label">Professional Experience</p>
            <h2 class="reveal-title section-title">
                Where I <span class="gradient-text">honed my craft</span>
            </h2>
        </div>

        {{-- Timeline --}}
        <div class="relative">

            {{-- Vertical line --}}
            <div class="absolute left-3 md:left-6 top-0 bottom-0 w-[1px] bg-gradient-to-b from-slytherin-500 via-slytherin-700 to-transparent"></div>

            @foreach($experience as $exp)
                <div class="relative pl-12 md:pl-20 pb-10" data-aos="fade-up">

                    {{-- Dot --}}
                    <div class="absolute left-0 md:left-3 top-2 w-6 h-6 rounded-full flex items-center justify-center"
                         style="background: radial-gradient(circle, #1a8a52 0%, #053a22 100%); box-shadow: 0 0 20px rgba(26,138,82,0.5);">
                        <div class="w-2 h-2 rounded-full bg-emerald-glow animate-pulse-glow"></div>
                    </div>

                    {{-- Card --}}
                    <div class="exp-card glass-card glass-card-hover p-6 md:p-8 relative overflow-hidden">

                        {{-- Period badge (top right) --}}
                        <div class="absolute top-6 right-6">
                            <span class="text-[10px] tracking-[0.2em] uppercase font-medium px-3 py-1.5 rounded-full bg-slytherin-900/60 border border-slytherin-700/60 text-slytherin-300">
                                {{ $exp['period'] }}
                            </span>
                        </div>

                        {{-- Header --}}
                        <div class="mb-6 pr-32 md:pr-44">
                            <h3 class="text-xl md:text-2xl font-medium text-white mb-1">{{ $exp['role'] }}</h3>
                            <div class="flex flex-wrap items-center gap-2 text-sm">
                                <span class="text-slytherin-400 font-medium">{{ $exp['company'] }}</span>
                                <span class="text-slytherin-700">·</span>
                                <span class="text-slytherin-100/50">{{ $exp['location'] }}</span>
                            </div>
                        </div>

                        {{-- Highlights --}}
                        <ul class="space-y-3 mb-6">
                            @foreach($exp['highlights'] as $hl)
                                <li class="flex gap-3 text-sm md:text-base text-slytherin-100/70 leading-relaxed">
                                    <svg class="w-4 h-4 mt-1 text-slytherin-400 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span>{!! $hl !!}</span>
                                </li>
                            @endforeach
                        </ul>

                        {{-- Tools --}}
                        <div class="flex flex-wrap gap-2 pt-5 border-t border-slytherin-800/50">
                            @foreach($exp['tools'] as $tool)
                                <span class="tool-tag">{{ $tool }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

    </div>
</section>
