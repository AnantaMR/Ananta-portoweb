/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        // Slytherin-inspired palette: black & dark green
        slytherin: {
          50:  '#e6f5ec',
          100: '#c4e6d2',
          200: '#9dd5b6',
          300: '#6dbf91',
          400: '#3fa56e',
          500: '#1a8a52',  // primary green accent
          600: '#0e6b3f',
          700: '#08502f',
          800: '#053a22',  // dark surface
          900: '#02261a',  // very dark
          950: '#010f0a',  // near black
        },
        ink: {
          DEFAULT: '#000000',
          soft:    '#0a0a0a',
          card:    '#0f1410',
          border:  '#1a2a1f',
        },
        emerald: {
          glow: '#00ff95',
        },
      },
      fontFamily: {
        sans:    ['Inter', 'system-ui', 'sans-serif'],
        serif:   ['"Cormorant Garamond"', 'Playfair Display', 'serif'],
        mono:    ['"JetBrains Mono"', 'monospace'],
      },
      animation: {
        'pulse-glow':    'pulseGlow 2s ease-in-out infinite',
        'float':         'float 6s ease-in-out infinite',
        'shimmer':       'shimmer 3s linear infinite',
        'glow-rotate':   'glowRotate 8s linear infinite',
        'ring-pulse':    'ringPulse 2.5s ease-in-out infinite',
        'fade-in-up':    'fadeInUp 0.8s ease-out forwards',
        'serpent':       'serpent 12s linear infinite',
      },
      keyframes: {
        pulseGlow: {
          '0%, 100%': { opacity: '1', boxShadow: '0 0 20px rgba(26,138,82,0.4)' },
          '50%':      { opacity: '0.7', boxShadow: '0 0 40px rgba(26,138,82,0.8)' },
        },
        float: {
          '0%, 100%': { transform: 'translateY(0)' },
          '50%':      { transform: 'translateY(-12px)' },
        },
        shimmer: {
          '0%':   { backgroundPosition: '-200% 0' },
          '100%': { backgroundPosition: '200% 0' },
        },
        glowRotate: {
          '0%':   { transform: 'rotate(0deg)' },
          '100%': { transform: 'rotate(360deg)' },
        },
        ringPulse: {
          '0%, 100%': { opacity: '0.5', boxShadow: '0 0 15px rgba(26,138,82,0.5), 0 0 30px rgba(26,138,82,0.2)' },
          '50%':      { opacity: '1',   boxShadow: '0 0 35px rgba(26,138,82,0.9), 0 0 70px rgba(0,255,149,0.35), 0 0 100px rgba(26,138,82,0.15)' },
        },
        fadeInUp: {
          '0%':   { opacity: '0', transform: 'translateY(30px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
        serpent: {
          '0%':   { strokeDashoffset: '1000' },
          '100%': { strokeDashoffset: '0' },
        },
      },
      backgroundImage: {
        'grid-slytherin': 'linear-gradient(rgba(26,138,82,0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(26,138,82,0.04) 1px, transparent 1px)',
        'radial-glow':    'radial-gradient(ellipse at center, rgba(26,138,82,0.15) 0%, transparent 60%)',
        'shimmer-text':   'linear-gradient(90deg, #1a8a52 0%, #6dbf91 50%, #1a8a52 100%)',
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
    require('@tailwindcss/typography'),
  ],
};
