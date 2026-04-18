{{-- ============================================
     NAVBAR
     ============================================ --}}
<nav id="navbar"
     x-data="{ mobileOpen: false }"
     class="fixed top-0 left-0 right-0 z-50 transition-all duration-500"
     :class="mobileOpen ? 'bg-black' : ''">

    <style>
        #navbar.navbar-scrolled {
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 0.5px solid rgba(26, 138, 82, 0.2);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
        }
        .nav-link {
            position: relative;
            transition: color 0.3s;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 1px;
            background: #1a8a52;
            transition: width 0.3s;
        }
        .nav-link:hover::after,
        .nav-link.active::after { width: 100%; }
        .nav-link.active { color: #6dbf91; }
    </style>

    <div class="max-w-7xl mx-auto px-6 md:px-12 py-5 flex items-center justify-between">

        {{-- Logo --}}
        <a href="#hero" class="flex items-center gap-2 group">
            <div class="relative w-9 h-9 flex items-center justify-center">
                <div class="absolute inset-0 rounded-lg bg-slytherin-800 group-hover:bg-slytherin-700 transition-colors"></div>
                <div class="absolute inset-0 rounded-lg border border-slytherin-500/40"></div>
                <span class="relative font-serif text-xl font-bold text-white">A</span>
            </div>
            <div class="leading-tight">
                <div class="text-sm font-semibold text-white tracking-wider">ANANTA</div>
                <div class="text-[10px] text-slytherin-400 tracking-[0.2em] uppercase">Portfolio</div>
            </div>
        </a>

        {{-- Desktop Nav --}}
        <ul class="hidden md:flex items-center gap-10 text-xs font-medium tracking-[0.15em] uppercase text-slytherin-100/70">
            <li><a href="#hero"        class="nav-link active">Home</a></li>
            <li><a href="#about"       class="nav-link">About</a></li>
            <li><a href="#skills"      class="nav-link">Skills</a></li>
            <li><a href="#experience"  class="nav-link">Experience</a></li>
            <li><a href="#publication" class="nav-link">Research</a></li>
            <li><a href="#contact"     class="nav-link">Contact</a></li>
        </ul>

        {{-- CTA --}}
        <a href="#contact" class="hidden md:inline-flex btn-primary !py-2 !px-5 !text-xs">
            Hire Me
        </a>

        {{-- Mobile toggle --}}
        <button @click="mobileOpen = !mobileOpen"
                class="md:hidden w-10 h-10 flex items-center justify-center rounded-lg border border-slytherin-800">
            <svg x-show="!mobileOpen" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slytherin-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <svg x-show="mobileOpen" x-cloak xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slytherin-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Mobile menu --}}
    <div x-show="mobileOpen" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="md:hidden border-t border-slytherin-800/50 bg-black">
        <ul class="px-6 py-6 space-y-4 text-sm uppercase tracking-wider text-slytherin-100/80">
            <li><a href="#hero"        @click="mobileOpen = false" class="block py-2">Home</a></li>
            <li><a href="#about"       @click="mobileOpen = false" class="block py-2">About</a></li>
            <li><a href="#skills"      @click="mobileOpen = false" class="block py-2">Skills</a></li>
            <li><a href="#experience"  @click="mobileOpen = false" class="block py-2">Experience</a></li>
            <li><a href="#publication" @click="mobileOpen = false" class="block py-2">Research</a></li>
            <li><a href="#contact"     @click="mobileOpen = false" class="block py-2">Contact</a></li>
            <li class="pt-4">
                <a href="#contact" @click="mobileOpen = false" class="btn-primary w-full justify-center">Hire Me</a>
            </li>
        </ul>
    </div>
</nav>
