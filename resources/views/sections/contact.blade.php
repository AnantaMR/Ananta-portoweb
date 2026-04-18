{{-- ============================================
     CONTACT
     ============================================ --}}
<section id="contact" class="section-padding relative overflow-hidden">

    {{-- Background glow --}}
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] bg-radial-glow blur-3xl opacity-40 pointer-events-none"></div>

    <div class="relative max-w-5xl mx-auto">

        {{-- Header --}}
        <div class="text-center mb-12" data-aos="fade-up">
            <p class="section-label justify-center" style="display: inline-flex;">Contact</p>
            <h2 class="reveal-title section-title">
                Let's build <span class="gradient-text">something great</span>
            </h2>
            <p class="text-base text-slytherin-100/60 max-w-2xl mx-auto">
                Have a project in mind, a role to fill, or just want to chat about AI and backend architecture? My inbox is always open.
            </p>
        </div>

        <div class="grid lg:grid-cols-[1fr_1.4fr] gap-8 items-start">

            {{-- Left: Info cards --}}
            <div class="space-y-4" data-aos="fade-right">

                {{-- Email card --}}
                <div class="glass-card glass-card-hover p-6">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-lg flex items-center justify-center flex-shrink-0"
                             style="background: linear-gradient(135deg, #053a22, #02261a); border: 1px solid rgba(26,138,82,0.3);">
                            <svg class="w-5 h-5 text-slytherin-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] tracking-[0.2em] uppercase text-slytherin-400 mb-1">Email</p>
                            <a href="mailto:{{ $profile['email'] }}" class="text-sm text-white break-all hover:text-slytherin-300 transition-colors">
                                {{ $profile['email'] }}
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Location card --}}
                <div class="glass-card glass-card-hover p-6">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-lg flex items-center justify-center flex-shrink-0"
                             style="background: linear-gradient(135deg, #053a22, #02261a); border: 1px solid rgba(26,138,82,0.3);">
                            <svg class="w-5 h-5 text-slytherin-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] tracking-[0.2em] uppercase text-slytherin-400 mb-1">Location</p>
                            <p class="text-sm text-white">{{ $profile['location'] }}</p>
                            <p class="text-xs text-slytherin-100/50 mt-1">Open to remote opportunities</p>
                        </div>
                    </div>
                </div>

                {{-- Response time card --}}
                <div class="glass-card glass-card-hover p-6">
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-lg flex items-center justify-center flex-shrink-0"
                             style="background: linear-gradient(135deg, #053a22, #02261a); border: 1px solid rgba(26,138,82,0.3);">
                            <svg class="w-5 h-5 text-slytherin-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] tracking-[0.2em] uppercase text-slytherin-400 mb-1">Response Time</p>
                            <p class="text-sm text-white">Within 24 hours</p>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-glow animate-pulse-glow"></span>
                                <span class="text-xs text-slytherin-100/50">Currently available</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: Form --}}
            <div data-aos="fade-left" data-aos-delay="200">
                <form id="contact-form" action="{{ route('contact.send') }}" method="POST" class="glass-card p-6 md:p-8 space-y-5">
                    @csrf

                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-xs tracking-[0.2em] uppercase text-slytherin-400 mb-2">
                            Your Name
                        </label>
                        <input type="text" id="name" name="name" required
                               placeholder="John Doe"
                               class="w-full px-4 py-3 bg-black/40 border border-slytherin-800 rounded-lg text-white placeholder-slytherin-100/30 focus:border-slytherin-500 focus:ring-1 focus:ring-slytherin-500 focus:outline-none transition-colors">
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-xs tracking-[0.2em] uppercase text-slytherin-400 mb-2">
                            Email Address
                        </label>
                        <input type="email" id="email" name="email" required
                               placeholder="you@company.com"
                               class="w-full px-4 py-3 bg-black/40 border border-slytherin-800 rounded-lg text-white placeholder-slytherin-100/30 focus:border-slytherin-500 focus:ring-1 focus:ring-slytherin-500 focus:outline-none transition-colors">
                    </div>

                    {{-- Subject --}}
                    <div>
                        <label for="subject" class="block text-xs tracking-[0.2em] uppercase text-slytherin-400 mb-2">
                            Subject
                        </label>
                        <select id="subject" name="subject"
                                class="w-full px-4 py-3 bg-black/40 border border-slytherin-800 rounded-lg text-white focus:border-slytherin-500 focus:ring-1 focus:ring-slytherin-500 focus:outline-none transition-colors">
                            <option value="job" class="bg-black">Job Opportunity</option>
                            <option value="project" class="bg-black">Project Collaboration</option>
                            <option value="ai" class="bg-black">AI Integration Help</option>
                            <option value="general" class="bg-black">General Inquiry</option>
                        </select>
                    </div>

                    {{-- Message --}}
                    <div>
                        <label for="message" class="block text-xs tracking-[0.2em] uppercase text-slytherin-400 mb-2">
                            Your Message
                        </label>
                        <textarea id="message" name="message" rows="5" required
                                  placeholder="Tell me a bit about what you have in mind..."
                                  class="w-full px-4 py-3 bg-black/40 border border-slytherin-800 rounded-lg text-white placeholder-slytherin-100/30 focus:border-slytherin-500 focus:ring-1 focus:ring-slytherin-500 focus:outline-none transition-colors resize-none"></textarea>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="btn-primary w-full justify-center">
                        <span>Send Message</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>

                    <p class="text-xs text-center text-slytherin-100/40 italic">
                        Or just email me directly — I read everything.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>
