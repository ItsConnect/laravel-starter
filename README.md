# Laravel Starter — ITS Connect

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/TailwindCSS-4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="TailwindCSS 4">
  <img src="https://img.shields.io/badge/Alpine.js-3-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white" alt="Alpine.js">
  <img src="https://img.shields.io/badge/License-MIT-00c9a7?style=for-the-badge" alt="MIT License">
</p>

**Lightweight boilerplate for Laravel 12 institutional websites** with TailwindCSS 4 dark theme, Alpine.js interactivity, AOS scroll animations, and built-in SEO optimization. Designed as a reference starting point — not a full application.

---

## Features

- **Dark Theme** — Carefully crafted color palette optimized for readability and modern aesthetics
- **Fully Responsive** — Mobile-first design with adaptive navbar, grids, and typography
- **SEO Optimized** — Meta tags, Open Graph, structured data configuration, and sitemap-ready setup
- **Contact Form Ready** — Pre-wired form structure with CSRF protection and validation patterns
- **Google Analytics Ready** — Drop-in GA4 integration point in the base layout
- **Security Headers** — CSP, X-Frame-Options, and HSTS-ready configuration patterns
- **Scroll Animations** — AOS (Animate On Scroll) integration with sensible defaults
- **Alpine.js Interactivity** — Lightweight reactivity for menus, modals, and UI state

---

## Tech Stack

| Technology | Version | Purpose |
|---|---|---|
| **Laravel** | 12.x | PHP framework, routing, templating |
| **TailwindCSS** | 4.x | Utility-first CSS with custom dark theme |
| **Alpine.js** | 3.x | Lightweight JavaScript interactivity |
| **Vite** | 6.x | Asset bundling and HMR |
| **AOS** | 2.x | Scroll-triggered animations |
| **Inter** | — | Primary typeface (Google Fonts) |

---

## Color Palette

The ITS Connect dark theme uses a carefully selected palette for optimal contrast and visual hierarchy:

| Token | Hex | Usage |
|---|---|---|
| `primary` | `#0f4c81` | Primary actions, links, key UI elements |
| `accent` | `#00c9a7` | Highlights, CTAs, interactive elements |
| `dark` | `#0d1117` | Deep background |
| `dark-light` | `#161b22` | Surface / card backgrounds |
| `dark-elevated` | `#21262d` | Elevated surfaces, dropdowns |
| `border` | `#30363d` | Borders and dividers |
| `text-primary` | `#ffffff` | Headings and titles |
| `text-body` | `#c9d1d9` | Body text |
| `text-muted` | `#8b949e` | Secondary text, captions |

---

## Quick Start

```bash
# Clone this repository
git clone https://github.com/ItsConnect/laravel-starter.git my-project

# Install dependencies
cd my-project
composer install
npm install

# Configure environment
cp .env.example .env
php artisan key:generate

# Start development server
npm run dev
php artisan serve
```

### Using as Reference

This repository is structured as a **reference boilerplate**, not a complete Laravel installation. Copy the files you need into your project:

```
src/
├── css/app.css              # TailwindCSS theme configuration
├── views/
│   ├── layouts/app.blade.php        # Base HTML layout
│   ├── components/
│   │   ├── navbar.blade.php         # Responsive navigation
│   │   └── footer.blade.php        # Site footer
│   └── pages/home.blade.php        # Example home page
└── config/seo.php                   # SEO defaults
```

---

## Project Structure

```
laravel-starter/
├── src/
│   ├── css/
│   │   └── app.css                  # TailwindCSS 4 theme + component classes
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php        # Base Blade layout with meta, fonts, Vite
│   │   ├── components/
│   │   │   ├── navbar.blade.php     # Fixed navbar with mobile menu (Alpine.js)
│   │   │   └── footer.blade.php     # 4-column footer with social links
│   │   └── pages/
│   │       └── home.blade.php       # Example page: hero, services, stats, CTA
│   └── config/
│       └── seo.php                  # SEO meta, OG defaults, sitemap config
├── .gitignore
├── LICENSE
└── README.md
```

---

## License

This project is open-sourced under the [MIT License](LICENSE).

---

<p align="center">
  Built by <a href="https://itsconnect.com.br"><strong>ITS Connect</strong></a>
</p>
