{{-- ============================================
     HOBBY — GAME DEVELOPMENT
     ============================================ --}}
<section id="hobby" class="section-padding relative">

    <div class="max-w-7xl mx-auto">

        <div class="grid lg:grid-cols-[1fr_1.2fr] gap-12 items-center">

            {{-- Left: Visual --}}
            <div class="relative" data-aos="fade-right">

                {{-- Game-engine-styled card --}}
                <div class="relative aspect-square max-w-md mx-auto">

                    {{-- Outer frame --}}
                    <div class="absolute inset-0 rounded-3xl"
                         style="background: linear-gradient(135deg, #1a8a52 0%, transparent 50%, #053a22 100%); padding: 2px;">
                        <div class="w-full h-full rounded-3xl bg-ink-soft"></div>
                    </div>

                    {{-- Inner content --}}
                    <div class="relative h-full flex flex-col items-center justify-center p-10 text-center gap-6">

                        {{-- Engine logo squares --}}
                        <div class="flex gap-6">

                            {{-- Godot --}}
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-24 h-24 rounded-2xl flex items-center justify-center p-4 animate-float"
                                     style="background: linear-gradient(135deg, #0d2b1e, #0a1a12); border: 1px solid rgba(26,138,82,0.35); box-shadow: 0 0 20px rgba(26,138,82,0.15);">
                                    <img src="/img/godot.png" alt="Godot Engine" class="w-full h-full object-contain">
                                </div>
                                <span class="text-sm font-medium text-white">Godot</span>
                            </div>

                            {{-- Unity --}}
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-24 h-24 rounded-2xl flex items-center justify-center p-4 animate-float"
                                     style="background: linear-gradient(135deg, #0d2b1e, #0a1a12); border: 1px solid rgba(26,138,82,0.35); box-shadow: 0 0 20px rgba(26,138,82,0.15); animation-delay: 0.4s;">
                                    <img src="/img/unity.png" alt="Unity Engine" class="w-full h-full object-contain">
                                </div>
                                <span class="text-sm font-medium text-white">Unity</span>
                            </div>

                        </div>

                        <p class="text-xs tracking-[0.3em] uppercase text-slytherin-400">// Side Quest</p>
                    </div>

                    {{-- Decorative corners --}}
                    <div class="absolute top-3 left-3 w-6 h-6 border-t border-l border-slytherin-500/60"></div>
                    <div class="absolute top-3 right-3 w-6 h-6 border-t border-r border-slytherin-500/60"></div>
                    <div class="absolute bottom-3 left-3 w-6 h-6 border-b border-l border-slytherin-500/60"></div>
                    <div class="absolute bottom-3 right-3 w-6 h-6 border-b border-r border-slytherin-500/60"></div>
                </div>
            </div>

            {{-- Right: Text --}}
            <div data-aos="fade-left" data-aos-delay="200">
                <p class="section-label">Hobby & Side Interest</p>
                <h2 class="reveal-title section-title">
                    Games taught me <br>
                    <span class="gradient-text">user experience.</span>
                </h2>

                <div class="space-y-4 text-base text-slytherin-100/70 leading-relaxed mb-8">
                    <p>
                        I dabble in game development with <strong class="text-slytherin-300">Godot</strong> and <strong class="text-slytherin-300">Unity</strong> — not because I want to make the next AAA hit, but because games are the ultimate UX laboratory.
                    </p>
                    <p>
                        Every frame matters. Every input has feedback. Every transition tells a story. This obsession with detail carries directly into the web apps and tools I build at work.
                    </p>
                </div>

                {{-- Insight cards --}}
                <div class="grid grid-cols-2 gap-4">
                    <div class="glass-card p-5">
                        <div class="text-2xl mb-2">⚡</div>
                        <h4 class="text-sm font-medium text-white mb-1">Snappy Feedback</h4>
                        <p class="text-xs text-slytherin-100/55">Every click should feel as responsive as a button press in a fighting game.</p>
                    </div>
                    <div class="glass-card p-5">
                        <div class="text-2xl mb-2">🎬</div>
                        <h4 class="text-sm font-medium text-white mb-1">Motion as Story</h4>
                        <p class="text-xs text-slytherin-100/55">Transitions aren't decoration — they communicate state and intent.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
