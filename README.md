# Laravel Inertia React TypeScript Starter

A modern full-stack Laravel starter template with **Inertia.js**, **React 18**, and **TypeScript** pre-configured.

## Tech Stack

- **Backend**: Laravel 12
- **Frontend**: React 18 + TypeScript
- **Routing**: Inertia.js
- **Styling**: Tailwind CSS 4
- **Build Tool**: Vite 7
- **API Auth**: Laravel Sanctum

## Requirements

- PHP 8.2+
- Node.js 18+
- Composer

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/ade-ridwan/laravel-inertia-react-ts.git
cd laravel-inertia-react-ts
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database setup

```bash
# Configure your database in .env, then run:
php artisan migrate
```

### 5. Build assets

```bash
npm run build
```

## Development

Run the development server with hot reload:

```bash
# Option 1: Run all services together
composer run dev

# Option 2: Run separately
php artisan serve    # Terminal 1
npm run dev          # Terminal 2
```

Visit **http://localhost:8000** to see your app.

## Project Structure

```
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/           # API Controllers
│   │   └── Middleware/
│   │       └── HandleInertiaRequests.php
│   ├── Repositories/          # Repository pattern
│   │   ├── Contracts/
│   │   └── BaseRepository.php
│   └── Services/              # Service layer
│       └── BaseService.php
├── resources/
│   ├── js/
│   │   ├── layouts/           # React layout components
│   │   ├── pages/             # Inertia page components
│   │   ├── types/             # TypeScript type definitions
│   │   └── app.tsx            # Application entry point
│   └── views/
│       └── app.blade.php      # Root Blade template
├── routes/
│   ├── web.php                # Web routes (Inertia)
│   └── api.php                # API routes
├── tsconfig.json              # TypeScript config
└── vite.config.ts             # Vite config
```

## Path Aliases

Use `@/` as an alias for `resources/js/`:

```tsx
import AppLayout from '@/layouts/AppLayout';
import { MyComponent } from '@/components/MyComponent';
```

## Creating Pages

Create new pages in `resources/js/pages/`:

```tsx
// resources/js/pages/About.tsx
import AppLayout from '@/layouts/AppLayout';

export default function About() {
    return (
        <AppLayout title="About">
            <h1>About Page</h1>
        </AppLayout>
    );
}
```

Add a route in `routes/web.php`:

```php
Route::get('/about', fn() => Inertia::render('About'));
```

## API Architecture

The project includes a structured API setup:

- **Controllers**: `app/Http/Controllers/Api/V1/`
- **Resources**: `app/Http/Resources/`
- **Requests**: `app/Http/Requests/Api/`
- **Routes**: `routes/api.php`

## Scripts

| Command | Description |
|---------|-------------|
| `npm run dev` | Start Vite dev server |
| `npm run build` | Build for production |
| `composer run dev` | Start all dev servers |
| `composer run test` | Run tests |
| `php artisan serve` | Start Laravel server |

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
