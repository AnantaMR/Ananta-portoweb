# Ananta Mahardika Rachmat — Personal Portfolio

A modern, luxurious personal portfolio built with **Laravel 11**, featuring a **Slytherin-inspired** black & dark green theme.

## ✨ Features

- 🎨 **Black & Dark Green theme** (Slytherin-inspired)
- ⚡ **Laravel 11** with Blade components
- 🎭 **Tailwind CSS v3** for styling
- 🌀 **GSAP + AOS** for premium scroll animations
- 💚 **Custom cursor glow** effect
- ⌨️ **Typing animation** in hero section
- 📱 **Fully responsive** (mobile-first)
- 🔮 **Glassmorphism** & subtle parallax effects
- ✨ **Animated grid background** with serpent-like glow

## 🚀 Installation

### 1. Create a new Laravel 11 project (if you haven't)

```bash
composer create-project laravel/laravel ananta-portfolio
cd ananta-portfolio
```

### 2. Copy the files from this package

Copy all files into your Laravel project, replacing existing ones:
- `routes/web.php`
- `app/Http/Controllers/HomeController.php`
- `resources/views/` (all blade files)
- `resources/css/app.css`
- `resources/js/app.js`
- `tailwind.config.js`
- `package.json`
- `vite.config.js`

### 3. Install dependencies

```bash
composer install
npm install
```

### 4. Setup environment

```bash
cp .env.example .env
php artisan key:generate
```

### 5. Build assets & run

```bash
# Development (with hot reload)
npm run dev

# In another terminal
php artisan serve
```

Open `http://localhost:8000` in your browser. ✨

### 6. Production build

```bash
npm run build
php artisan serve
```

## 📁 Structure

```
├── app/Http/Controllers/HomeController.php
├── routes/web.php
├── resources/
│   ├── css/app.css                    ← Tailwind + custom CSS
│   ├── js/app.js                      ← GSAP, AOS, animations
│   └── views/
│       ├── layouts/app.blade.php      ← Main layout
│       ├── home.blade.php             ← Page composition
│       └── sections/
│           ├── navbar.blade.php
│           ├── hero.blade.php
│           ├── ai-highlight.blade.php
│           ├── about.blade.php
│           ├── skills.blade.php
│           ├── experience.blade.php
│           ├── publication.blade.php
│           ├── hobby.blade.php
│           ├── contact.blade.php
│           └── footer.blade.php
├── tailwind.config.js
├── vite.config.js
└── package.json
```

## 🎨 Customization

### Change colors
Edit `tailwind.config.js` — the `slytherin` palette controls the entire theme.

### Update content
All content lives in the section blade files under `resources/views/sections/`.

### Replace avatar
Add your photo to `public/images/avatar.jpg` and update the hero section.

## 📝 Credits

Built by Ananta Mahardika Rachmat
Powered by Laravel 11 · Tailwind CSS · GSAP · AOS
