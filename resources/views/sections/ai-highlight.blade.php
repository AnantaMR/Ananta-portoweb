{{-- ============================================
     AI HIGHLIGHT — FEATURED CARD
     ============================================ --}}
<section id="ai-highlight" class="section-padding relative">

    <div class="max-w-7xl mx-auto" data-aos="fade-up">

        <p class="section-label">Featured · AI Integration Experience</p>

        {{-- Featured card --}}
        <div class="gradient-border p-1">
            <div class="relative rounded-2xl p-8 md:p-12 overflow-hidden"
                 style="background: linear-gradient(135deg, rgba(5,58,34,0.4) 0%, rgba(2,38,26,0.2) 50%, rgba(0,0,0,0.6) 100%);">

                {{-- Top decorative line --}}
                <div class="absolute top-0 left-0 right-0 h-[1px]"
                     style="background: linear-gradient(90deg, transparent, #1a8a52, transparent);"></div>

                {{-- Floating bg shapes --}}
                <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-slytherin-500/10 blur-3xl"></div>
                <div class="absolute -bottom-20 -left-20 w-64 h-64 rounded-full bg-slytherin-700/10 blur-3xl"></div>

                <div class="relative grid lg:grid-cols-[1fr_auto] gap-8 items-center">

                    {{-- Left: Content --}}
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-2xl animate-pulse-glow">⚡</span>
                            <span class="text-xs tracking-[0.3em] uppercase text-slytherin-400 font-medium">AI-First Approach</span>
                        </div>

                        <h2 class="font-serif text-3xl md:text-4xl lg:text-5xl font-medium text-white leading-tight mb-4">
                            {!! $ai['headline'] !!}
                            <style>#ai-highlight h2 span { color: #6dbf91; background: linear-gradient(135deg, #6dbf91, #1a8a52); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }</style>
                        </h2>

                        <p class="text-base text-slytherin-100/70 leading-relaxed max-w-2xl">
                            {{ $ai['sub'] }}
                        </p>

                        {{-- Quick stats below text --}}
                        <div class="flex flex-wrap gap-6 mt-6 pt-6 border-t border-slytherin-800/50">
                            <div>
                                <div class="text-2xl font-semibold text-slytherin-300">2+</div>
                                <div class="text-xs text-slytherin-100/50 tracking-wider uppercase">AI APIs Mastered</div>
                            </div>
                            <div>
                                <div class="text-2xl font-semibold text-slytherin-300">100%</div>
                                <div class="text-xs text-slytherin-100/50 tracking-wider uppercase">Production-Ready</div>
                            </div>
                            <div>
                                <div class="text-2xl font-semibold text-slytherin-300">∞</div>
                                <div class="text-xs text-slytherin-100/50 tracking-wider uppercase">Curiosity</div>
                            </div>
                        </div>
                    </div>

                    {{-- Right: API badges --}}
                    <div class="flex lg:flex-col gap-4 flex-wrap">
                        @foreach($ai['apis'] as $api)
                            <div class="group relative px-6 py-4 rounded-xl border border-slytherin-700/60 bg-black/60 backdrop-blur transition-all hover:border-slytherin-500 hover:bg-slytherin-900/40 cursor-pointer">
                                <div class="flex items-center gap-3">
                                    <span class="w-2 h-2 rounded-full bg-emerald-glow shadow-[0_0_8px_#00ff95]"></span>
                                    <span class="text-sm font-medium text-white tracking-wide">{{ $api }}</span>
                                </div>
                                <div class="absolute inset-0 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity"
                                     style="background: radial-gradient(circle at center, rgba(26,138,82,0.1), transparent 70%);"></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
