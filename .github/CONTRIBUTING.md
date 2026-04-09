# Contributing to XenForo Forum

Thank you for contributing! / ¡Gracias por contribuir!

## How to Contribute

1. **Fork** the repository
2. Create a **feature branch**: `git checkout -b feature/your-feature`
3. **Commit**: `git commit -m 'feat: add your feature'`
4. **Push**: `git push origin feature/your-feature`
5. Open a **Pull Request**

## Development Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
# Configure MySQL in .env
mysql -u root -p xenforo_forum < forum_database.sql
npm install && npm run dev
php artisan serve
```

## Code Style

- PHP: PSR-12 enforced by Laravel Pint → run `./vendor/bin/pint`
- Blade: 4-space indentation
- CSS: BEM methodology for custom classes

## Reporting Issues

Use [GitHub Issues](../../issues) with:
- Laravel/PHP version
- MySQL version
- Steps to reproduce
- Error logs from `storage/logs/laravel.log`

## Sponsoring

If this project helps you build forums faster, consider [sponsoring KONDORDEVSECURITYCORP](https://github.com/sponsors/KONDORDEVSECURITYCORP) ❤️
