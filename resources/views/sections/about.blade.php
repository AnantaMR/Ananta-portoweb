{{-- ============================================
     ABOUT
     ============================================ --}}
<section id="about" class="section-padding relative">

    <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-16 items-start">

        {{-- Left: text --}}
        <div data-aos="fade-right">
            <p class="section-label">About</p>
            <h2 class="reveal-title section-title">
                A fresh mind with <br>
                <span class="gradient-text">a craftsman's spirit.</span>
            </h2>

            <div class="space-y-4 text-base text-slytherin-100/70 leading-relaxed">
                <p>
                    Hi, I'm <strong class="text-white">{{ $profile['call_name'] }}</strong> — a fresh graduate with a sharp focus on backend development and AI integration. My journey began with curiosity and grew into a discipline: how can we make systems work smarter, not just harder?
                </p>
                <p>
                    During my year at <span class="text-slytherin-300 font-medium">PrivyID</span>, I learned that the best engineers aren't just coders — they're problem-solvers who understand the business they serve. I built automation systems that saved real hours for real teams.
                </p>
                <p>
                    My side passion for <span class="text-slytherin-300 font-medium">game development</span> with Godot and Unity sharpened my obsession with user experience — every interaction should feel intentional, every detail should serve a purpose.
                </p>
            </div>
        </div>

        {{-- Right: highlights cards --}}
        <div class="space-y-4" data-aos="fade-left" data-aos-delay="200">

            {{-- Card 1 --}}
            <div class="glass-card glass-card-hover p-6 group">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl flex-shrink-0"
                         style="background: linear-gradient(135deg, #053a22, #02261a); border: 1px solid rgba(26,138,82,0.3);">
                        🎯
                    </div>
                    <div>
                        <h3 class="text-lg font-medium text-white mb-1">Mission-Driven</h3>
                        <p class="text-sm text-slytherin-100/60 leading-relaxed">I solve problems that have measurable impact on people's daily work.</p>
                    </div>
                </div>
            </div>

            {{-- Card 2 --}}
            <div class="glass-card glass-card-hover p-6 group">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl flex-shrink-0"
                         style="background: linear-gradient(135deg, #053a22, #02261a); border: 1px solid rgba(26,138,82,0.3);">
                        🧠
                    </div>
                    <div>
                        <h3 class="text-lg font-medium text-white mb-1">AI-Native Builder</h3>
                        <p class="text-sm text-slytherin-100/60 leading-relaxed">From OpenAI to Claude — I leverage AI APIs to multiply my productivity and build smarter products.</p>
                    </div>
                </div>
            </div>

            {{-- Card 3 --}}
            <div class="glass-card glass-card-hover p-6 group">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl flex-shrink-0"
                         style="background: linear-gradient(135deg, #053a22, #02261a); border: 1px solid rgba(26,138,82,0.3);">
                        ✨
                    </div>
                    <div>
                        <h3 class="text-lg font-medium text-white mb-1">UX-Obsessed</h3>
                        <p class="text-sm text-slytherin-100/60 leading-relaxed">Years of game dev hobby trained my eye for what makes interfaces feel <em>right</em>.</p>
                    </div>
                </div>
            </div>


        </div>
    </div>
</section>
