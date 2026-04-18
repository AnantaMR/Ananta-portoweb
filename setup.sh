#!/bin/bash

# ============================================
# Ananta Portfolio - Quick Setup Script
# ============================================

echo "🐍 Setting up Ananta Portfolio (Slytherin theme)..."
echo ""

# Check if we're inside a Laravel project
if [ ! -f "artisan" ]; then
    echo "⚠️  This doesn't look like a Laravel project root."
    echo "    Run 'composer create-project laravel/laravel ananta-portfolio' first,"
    echo "    then copy the files from this package into the project."
    exit 1
fi

echo "📦 Installing PHP dependencies..."
composer install

echo ""
echo "📦 Installing Node dependencies..."
npm install

echo ""
echo "🔧 Setting up environment..."
if [ ! -f ".env" ]; then
    cp .env.example .env
    php artisan key:generate
fi

echo ""
echo "🎨 Building assets..."
npm run build

echo ""
echo "✅ Done! Now run:"
echo "    php artisan serve"
echo ""
echo "Then open http://localhost:8000 in your browser. ✨"
