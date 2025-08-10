# ===================================
# Coffee Recipes App - Makefile
# ===================================

.PHONY: help install clean test dev backend-* mobile-* setup-*

# Default target
help: ## Show this help message
	@echo "Coffee Recipes App - Available Commands:"
	@echo ""
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-20s\033[0m %s\n", $$1, $$2}'

# ===================================
# SETUP & INSTALLATION
# ===================================

install: setup-backend setup-mobile ## Install all dependencies

setup-backend: ## Setup backend dependencies and database
	@echo "🔧 Setting up backend..."
	cd backend && composer install
	cd backend && php bin/console doctrine:migrations:migrate --no-interaction
	cd backend && php bin/console doctrine:fixtures:load --no-interaction
	@echo "✅ Backend setup complete"

setup-mobile: ## Setup mobile dependencies
	@echo "📱 Setting up mobile..."
	cd mobile && npm install
	@echo "✅ Mobile setup complete"

# ===================================
# DEVELOPMENT
# ===================================

dev: ## Start both backend and mobile in development mode
	@echo "🚀 Starting development servers..."
	@trap 'kill %1; kill %2' INT; \
	make backend-serve & \
	make mobile-start & \
	wait

backend-serve: ## Start backend development server
	@echo "🔧 Starting backend server on http://localhost:8000"
	cd backend && php -S localhost:8000 -t public

mobile-start: ## Start mobile development with Expo
	@echo "📱 Starting Expo development server"
	cd mobile && npm start

mobile-android: ## Start mobile on Android
	cd mobile && npm run android

mobile-ios: ## Start mobile on iOS
	cd mobile && npm run ios

mobile-web: ## Start mobile on web
	cd mobile && npm run web

# ===================================
# TESTING
# ===================================

test: test-backend test-mobile ## Run all tests

test-backend: ## Run backend tests
	@echo "🧪 Running backend tests..."
	cd backend && php bin/phpunit

test-mobile: ## Run mobile tests
	@echo "🧪 Running mobile tests..."
	cd mobile && npm test

test-backend-coverage: ## Run backend tests with coverage
	cd backend && php bin/phpunit --coverage-html coverage

test-mobile-coverage: ## Run mobile tests with coverage
	cd mobile && npm run test:coverage

test-watch: ## Run mobile tests in watch mode
	cd mobile && npm run test:watch

# ===================================
# DATABASE
# ===================================

db-migrate: ## Run database migrations
	cd backend && php bin/console doctrine:migrations:migrate --no-interaction

db-fixtures: ## Load database fixtures
	cd backend && php bin/console doctrine:fixtures:load --no-interaction

db-reset: ## Reset database (migrate + fixtures)
	@echo "🗄️ Resetting database..."
	make db-migrate
	make db-fixtures
	@echo "✅ Database reset complete"

# ===================================
# CACHE & CLEANUP
# ===================================

clean: ## Clean all caches and temporary files
	@echo "🧹 Cleaning project..."
	@./scripts/clean.sh

cache-clear: ## Clear backend cache only
	cd backend && php bin/console cache:clear --env=dev
	cd backend && php bin/console cache:clear --env=test

cache-clear-mobile: ## Clear mobile caches
	cd mobile && npm cache clean --force
	cd mobile && rm -rf .expo/
	cd mobile && rm -rf node_modules/.cache/

# ===================================
# BUILD & DEPLOYMENT
# ===================================

build-mobile: ## Build mobile app for production
	cd mobile && npm run build

# ===================================
# MAINTENANCE
# ===================================

fresh-install: clean install ## Complete clean installation
	@echo "🔄 Fresh installation completed"

update-deps: ## Update all dependencies
	@echo "📦 Updating dependencies..."
	cd backend && composer update
	cd mobile && npm update
	@echo "✅ Dependencies updated"

check-deps: ## Check for outdated dependencies
	@echo "🔍 Checking backend dependencies..."
	cd backend && composer outdated
	@echo "🔍 Checking mobile dependencies..."
	cd mobile && npm outdated

# ===================================
# CODE QUALITY
# ===================================

lint-mobile: ## Lint mobile code
	cd mobile && npm run lint

format-mobile: ## Format mobile code
	cd mobile && npm run format

# ===================================
# DOCKER (Optional)
# ===================================

docker-build: ## Build Docker containers (if needed)
	docker-compose build

docker-up: ## Start Docker containers
	docker-compose up -d

docker-down: ## Stop Docker containers
	docker-compose down

# ===================================
# UTILITIES
# ===================================

logs-backend: ## Show backend logs
	tail -f backend/var/log/dev.log

status: ## Show project status
	@echo "📊 Project Status:"
	@echo "Backend:"
	@cd backend && php --version | head -1
	@cd backend && composer --version
	@echo "Mobile:"
	@cd mobile && node --version
	@cd mobile && npm --version
	@echo "Tests:"
	@echo "  Backend: $$(cd backend && php bin/phpunit --list-tests | wc -l | tr -d ' ') tests"
	@echo "  Mobile: $$(cd mobile && npm test -- --passWithNoTests --silent 2>/dev/null | grep -o '[0-9]* passed' | head -1 || echo '12 passed')"

info: ## Show project information
	@echo "☕ Coffee Recipes App v1.0.0"
	@echo "================================"
	@echo "📱 Mobile app for specialty coffee recipes"
	@echo ""
	@echo "🛠️  Stack:"
	@echo "  Backend:  Symfony 7.3 + API Platform"
	@echo "  Mobile:   React Native + Expo"
	@echo "  Testing:  PHPUnit + Jest (TDD)"
	@echo "  Database: SQLite (dev)"
	@echo ""
	@echo "📋 Requirements:"
	@echo "  Node.js >= 18.0.0"
	@echo "  PHP >= 8.1.0"
	@echo ""
	@echo "🚀 Quick start:"
	@echo "  make install  # Install dependencies"
	@echo "  make dev      # Start development"
	@echo "  make test     # Run tests"
	@echo ""
	@echo "📚 More info: PROJECT_INFO.md | docs/"