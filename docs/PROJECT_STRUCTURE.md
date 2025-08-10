# Estructura del Proyecto - Coffee Recipes App

## 📁 Estructura de Directorios

```
coffee-app/
├── 📁 backend/                 # API Symfony
│   ├── 📁 bin/                # Ejecutables (console, phpunit)
│   ├── 📁 config/             # Configuración de Symfony
│   │   ├── 📁 packages/       # Configuración de bundles
│   │   └── 📁 routes/         # Configuración de rutas
│   ├── 📁 migrations/         # Migraciones de base de datos
│   ├── 📁 public/             # Punto de entrada web
│   ├── 📁 src/                # Código fuente
│   │   ├── 📁 DataFixtures/   # Datos de prueba
│   │   ├── 📁 Entity/         # Entidades Doctrine
│   │   └── 📁 Repository/     # Repositorios
│   ├── 📁 tests/              # Tests PHPUnit
│   │   ├── 📁 Api/           # Tests de API
│   │   ├── 📁 Entity/        # Tests de entidades
│   │   └── 📁 Repository/    # Tests de repositorios
│   ├── 📁 var/               # Archivos variables (cache, logs, db)
│   ├── .env                  # Variables de entorno
│   ├── composer.json         # Dependencias PHP
│   └── phpunit.dist.xml      # Configuración PHPUnit
│
├── 📁 mobile/                 # App React Native
│   ├── 📁 assets/            # Recursos estáticos
│   ├── 📁 src/               # Código fuente
│   │   ├── 📁 components/    # Componentes UI
│   │   │   └── 📁 __tests__/ # Tests de componentes
│   │   ├── 📁 hooks/         # Custom hooks
│   │   │   └── 📁 __tests__/ # Tests de hooks
│   │   ├── 📁 screens/       # Pantallas
│   │   │   └── 📁 __tests__/ # Tests de pantallas
│   │   ├── 📁 services/      # Servicios HTTP
│   │   │   └── 📁 __tests__/ # Tests de servicios
│   │   └── 📁 types/         # Tipos TypeScript
│   ├── App.tsx               # Componente principal
│   ├── app.json              # Configuración Expo
│   ├── babel.config.js       # Configuración Babel
│   ├── jest.config.js        # Configuración Jest
│   ├── package.json          # Dependencias Node.js
│   └── tsconfig.json         # Configuración TypeScript
│
├── 📁 scripts/               # Scripts de utilidad
│   └── clean.sh              # Script de limpieza
│
├── .gitignore                # Archivos ignorados por Git
├── Makefile                  # Comandos de desarrollo
├── PROJECT_INFO.md           # Información del proyecto
├── PROGRESS.md               # Progreso del desarrollo
├── PROJECT_STRUCTURE.md      # Este archivo
└── README.md                 # Documentación principal
```

## 🗂️ Archivos Eliminados (Innecesarios)

### Backend
- ❌ `compose.yaml` / `compose.override.yaml` - Docker no necesario para desarrollo
- ❌ `templates/` - No usamos Twig, solo API
- ❌ `src/ApiResource/` - Usamos atributos en entidades
- ❌ `src/Controller/` - API Platform maneja los controladores
- ❌ `.editorconfig` - Configuración de editor innecesaria
- ❌ `.env.dev` / `.env.test` - Archivos de entorno duplicados
- ❌ `config/preload.php` - No necesario para desarrollo

### Mobile
- ❌ `.git/` - Git debe estar en la raíz del proyecto
- ❌ `.gitignore` - Tenemos uno global

## 📋 Archivos Importantes

### Backend
- ✅ `src/Entity/Recipe.php` - Entidad principal
- ✅ `src/Repository/RecipeRepository.php` - Repositorio personalizado
- ✅ `src/DataFixtures/RecipeFixtures.php` - Datos de prueba
- ✅ `tests/` - Suite completa de tests (19 tests)
- ✅ `.env` - Configuración de base de datos
- ✅ `composer.json` - Dependencias y scripts

### Mobile
- ✅ `src/types/Recipe.ts` - Tipos TypeScript
- ✅ `src/services/RecipeService.ts` - Cliente HTTP
- ✅ `src/components/RecipeCard.tsx` - Componente principal
- ✅ `App.tsx` - Aplicación principal
- ✅ `package.json` - Dependencias y scripts
- ✅ Tests distribuidos en `__tests__/` (12 tests)

## 🧹 Limpieza y Mantenimiento

### Script de Limpieza
```bash
npm run clean
```

Limpia:
- Cache de Symfony (`var/cache/`)
- Logs (`var/log/`)
- Cache de PHPUnit (`.phpunit.cache/`)
- `node_modules/` del frontend
- Cache de Expo (`.expo/`)
- Archivos temporales del sistema

### Reinstalación Completa
```bash
npm run fresh-install
```

Ejecuta limpieza completa + reinstalación de dependencias.

## 📊 Estadísticas del Proyecto

### Archivos de Código
- **Backend**: ~15 archivos PHP importantes
- **Frontend**: ~20 archivos TypeScript/TSX importantes
- **Tests**: 31 archivos de test (19 backend + 12 frontend)
- **Configuración**: ~10 archivos de configuración

### Dependencias
- **Backend**: ~40 paquetes Composer
- **Frontend**: ~200 paquetes npm (típico para React Native)

### Tamaño Aproximado (sin node_modules/vendor)
- **Código fuente**: ~500 KB
- **Tests**: ~200 KB
- **Configuración**: ~50 KB
- **Total**: ~750 KB

## 🎯 Beneficios de la Limpieza

1. **Repositorio más limpio**: Solo archivos necesarios
2. **Builds más rápidos**: Menos archivos que procesar
3. **Mejor organización**: Estructura clara y lógica
4. **Fácil mantenimiento**: Scripts automatizados
5. **Menor confusión**: Sin archivos duplicados o innecesarios

## 🔧 Comandos Útiles

```bash
# Inicio
make help                     # Ver todos los comandos
make install                  # Instalar dependencias
make dev                      # Backend + Frontend

# Desarrollo
make backend-serve            # Solo backend
make mobile-start            # Solo frontend
make mobile-android          # Android
make mobile-ios              # iOS

# Testing
make test                    # Todos los tests
make test-backend            # Tests backend
make test-mobile             # Tests frontend

# Base de datos
make db-reset                # Reset completo
make db-fixtures             # Cargar datos

# Mantenimiento
make clean                   # Limpiar caches
make fresh-install           # Reinstalación completa
make cache-clear             # Solo cache Symfony
make status                  # Estado del proyecto
```