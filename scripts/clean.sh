#!/bin/bash

# ===================================
# Coffee Recipes App - Clean Script
# ===================================

echo "🧹 Cleaning Coffee Recipes App..."

# Backend cleanup
echo "🔧 Cleaning Backend (Symfony)..."
if [ -d "backend" ]; then
    cd backend
    
    # Clear Symfony cache
    if [ -f "bin/console" ]; then
        php bin/console cache:clear --env=dev
        php bin/console cache:clear --env=test
    fi
    
    # Remove cache directories
    rm -rf var/cache/*
    rm -rf var/log/*
    rm -rf .phpunit.cache/
    
    # Remove test database
    rm -f var/data_test.db
    
    echo "✅ Backend cleaned"
    cd ..
fi

# Frontend cleanup
echo "📱 Cleaning Frontend (React Native)..."
if [ -d "mobile" ]; then
    cd mobile
    
    # Clear npm cache
    npm cache clean --force 2>/dev/null || true
    
    # Remove node_modules and reinstall
    rm -rf node_modules/
    rm -f package-lock.json
    
    # Clear Expo cache
    rm -rf .expo/
    rm -rf dist/
    rm -rf web-build/
    
    # Clear Metro cache
    rm -rf .metro-health-check*
    
    # Clear test coverage
    rm -rf coverage/
    
    echo "✅ Frontend cleaned"
    cd ..
fi

# General cleanup
echo "🗑️  General cleanup..."
find . -name ".DS_Store" -delete 2>/dev/null || true
find . -name "*.log" -delete 2>/dev/null || true
find . -name "*.cache" -delete 2>/dev/null || true
find . -name "Thumbs.db" -delete 2>/dev/null || true

echo "✨ Cleanup completed!"
echo ""
echo "To reinstall dependencies:"
echo "  make install        # Install all dependencies"
echo "  make fresh-install  # Clean + install"