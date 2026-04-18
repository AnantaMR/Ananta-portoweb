{{-- ============================================
     FOOTER
     ============================================ --}}
<footer class="relative border-t border-slytherin-800/40 mt-20">

    {{-- Decorative top serpent line --}}
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-1/2 h-[1px] bg-gradient-to-r from-transparent via-slytherin-500 to-transparent"></div>

    <div class="max-w-7xl mx-auto px-6 md:px-12 py-12">

        <div class="grid md:grid-cols-3 gap-8 mb-10">

            {{-- Brand --}}
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="relative w-9 h-9 flex items-center justify-center rounded-lg bg-slytherin-800 border border-slytherin-500/40">
                        <span class="font-serif text-xl font-bold text-white">A</span>
                    </div>
                    <div class="leading-tight">
                        <div class="text-sm font-semibold text-white tracking-wider">ANANTA</div>
                        <div class="text-[10px] text-slytherin-400 tracking-[0.2em] uppercase">Portfolio</div>
                    </div>
                </div>
                <p class="text-sm text-slytherin-100/55 leading-relaxed max-w-xs">
                    Building modern web apps and AI-powered automation systems with care and craftsmanship.
                </p>
            </div>

            {{-- Quick links --}}
            <div>
                <p class="text-xs tracking-[0.3em] uppercase text-slytherin-400 mb-4">Navigate</p>
                <ul class="space-y-2 text-sm text-slytherin-100/65">
                    <li><a href="#about"       class="hover:text-slytherin-300 transition-colors">About</a></li>
                    <li><a href="#skills"      class="hover:text-slytherin-300 transition-colors">Skills</a></li>
                    <li><a href="#experience"  class="hover:text-slytherin-300 transition-colors">Experience</a></li>
                    <li><a href="#publication" class="hover:text-slytherin-300 transition-colors">Research</a></li>
                    <li><a href="#contact"     class="hover:text-slytherin-300 transition-colors">Contact</a></li>
                </ul>
            </div>

            {{-- Connect --}}
            <div>
                <p class="text-xs tracking-[0.3em] uppercase text-slytherin-400 mb-4">Connect</p>
                <div class="flex gap-3 mb-5">
                    {{-- LinkedIn --}}
                    <a href="#" aria-label="LinkedIn"
                       class="group w-10 h-10 rounded-full border border-slytherin-700 flex items-center justify-center text-slytherin-300 hover:border-slytherin-500 hover:bg-slytherin-900/40 hover:text-white transition-all">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                        </svg>
                    </a>
                    {{-- GitHub --}}
                    <a href="#" aria-label="GitHub"
                       class="group w-10 h-10 rounded-full border border-slytherin-700 flex items-center justify-center text-slytherin-300 hover:border-slytherin-500 hover:bg-slytherin-900/40 hover:text-white transition-all">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                    </a>
                    {{-- Email --}}
                    <a href="mailto:{{ $profile['email'] ?? 'ananta.mahardika@example.com' }}" aria-label="Email"
                       class="group w-10 h-10 rounded-full border border-slytherin-700 flex items-center justify-center text-slytherin-300 hover:border-slytherin-500 hover:bg-slytherin-900/40 hover:text-white transition-all">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>

                {{-- Status --}}
                <div class="inline-flex items-center gap-2 text-xs text-slytherin-100/50">
                    <span class="w-2 h-2 rounded-full bg-emerald-glow animate-pulse-glow"></span>
                    <span>Available for new projects</span>
                </div>
            </div>
        </div>

        {{-- Divider --}}
        <div class="serpent-divider mb-6"></div>

        {{-- Bottom bar --}}
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-slytherin-100/40">
            <p>
                © {{ date('Y') }} Ananta Mahardika Rachmat. Crafted with care.
            </p>
            <p class="flex items-center gap-2">
                <span>Built with</span>
                <span class="text-slytherin-400">Laravel 11</span>
                <span>·</span>
                <span class="text-slytherin-400">Tailwind</span>
                <span>·</span>
                <span class="text-slytherin-400">GSAP</span>
            </p>
        </div>

        {{-- Easter egg quote --}}
        <p class="text-center text-[11px] text-slytherin-700/70 mt-6 font-serif italic tracking-wide">
            "Greatness inspires envy, envy engenders spite, spite spawns lies." — said no developer ever
        </p>
    </div>
</footer>
