<div align="center">

# ALDER & FINCH LAW

<p align="center">Built by <a href="https://skovalev.com">Sergey Kovalev</a></p>

**A custom WordPress theme and website for an estate planning law firm**

A fast, accessible, plugin-free site for a small Des Moines practice: practice-area pages, a blog,
an FAQ accordion and a consultation form that saves every request as a lead in the admin.

![WordPress](https://img.shields.io/badge/WordPress-21759B?style=for-the-badge&logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-003545?style=for-the-badge&logo=mariadb&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![CSS](https://img.shields.io/badge/Vanilla_CSS-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/Vanilla_JS-F7DF1E?style=for-the-badge&logo=javascript&logoColor=111111)

### [🔗 Live demo](https://alder-finch-law-production.up.railway.app/)

<img src="docs/hero.jpg" alt="Home page hero" width="720">

</div>

## ✨ Highlights

- 🪶 **Lightweight, no page builder.** Hand-written theme, no Elementor, no Jetpack, no jQuery. One stylesheet and one small script.
- 📥 **Leads without a plugin.** The contact form stores each request as a private `af_lead` post with a status (new / contacted / closed), a menu counter and list columns with a message preview. Nonce, honeypot and a rate limit protect it.
- ✅ **Instant "thank you" state.** After a request the form is replaced by a confirmation block.
- 🪗 **Smooth FAQ accordion.** Pure CSS grid-rows animation, keyboard and screen reader friendly.
- 🔤 **Self-hosted fonts.** Inter and Playfair Display ship inside the theme as variable woff2 files, preloaded, no third-party requests.
- 🔍 **SEO basics.** A meta description per page, Open Graph tags and a social image.
- 🔒 **Privacy policy page.** Created on activation and registered as the site's privacy page.
- 📱 **Full-screen mobile menu.** The page does not jump when the menu opens, the scrollbar width is compensated.
- ⚙️ **One-click starter content.** Activating the theme creates pages, menu, front page, posts and the privacy policy.

## 🖼️ Screens

| Practice areas | Attorney |
| :---: | :---: |
| ![Practice areas](docs/practice.jpg) | ![Attorney](docs/attorney.jpg) |
| **Client experiences** | **Commitments** |
| ![Reviews](docs/reviews.jpg) | ![Commitments](docs/commitments.jpg) |
| **How it works** | **FAQ** |
| ![Steps](docs/steps.jpg) | ![FAQ](docs/faq.jpg) |
| **Estate planning** | **Other legal matters** |
| ![Estate planning](docs/estate-planning.jpg) | ![Other legal matters](docs/other-legal-matters.jpg) |
| **Blog** | **Article** |
| ![Blog](docs/blog.jpg) | ![Article](docs/article-body.jpg) |
| **Consultation form** | **After submitting** |
| ![Form](docs/form.jpg) | ![Thank you](docs/thanks.jpg) |
| **Leads in the admin** | **Lead details and status** |
| ![Leads](docs/leads.jpg) | ![Lead details](docs/lead-detail.jpg) |
| **Privacy policy** | **Mobile** |
| ![Privacy policy](docs/privacy.jpg) | <img src="docs/mobile.jpg" alt="Mobile" width="180"> <img src="docs/mobile-menu.jpg" alt="Mobile menu" width="180"> |

## 🚀 Run locally

You only need [Docker](https://www.docker.com/products/docker-desktop/).

```bash
git clone https://github.com/sergeykovalev3/alder-finch-law.git
cd alder-finch-law
docker compose up -d
```

1. Open http://localhost:8088/ and finish the short WordPress installer.
2. Go to *Appearance → Themes* and activate **Alder & Finch**.

Activation creates the pages, menu, front page, blog posts and the privacy policy by itself, so the site looks complete right away. Leads from the contact form appear under *Leads* in the admin menu.

Without Docker, zip the `alder-finch` folder and upload it through *Appearance → Themes → Add New → Upload* on any WordPress 6+ site with PHP 8+.

## 🛠️ Technical decisions

- **Theme, not a builder.** Page templates (`Template Name`), template parts with arguments, `wp_nav_menu` locations and `title-tag` support. Business data (name, address, FAQ, reviews) lives in `inc/firm.php`, so a new firm is a one-file change.
- **Self-contained setup.** `inc/setup.php` seeds pages, menus, posts and the privacy page on `after_switch_theme` and re-seeds when `AF_SEED_VERSION` changes, so edits to demo content ship with the theme.
- **Safe form handler.** `admin-post.php` endpoint with nonce check, hidden honeypot field, sanitising and a 30-second rate limit. The lead is saved first, the notification e-mail goes through `wp_mail()` afterwards, so a request is never lost if mail is not configured.
- **Cache-safe assets.** Stylesheet and script versions use `filemtime`, so new CSS is picked up at once.
- **Layout details.** First screen of every page is exactly viewport minus header (`100svh`), the sticky header survives the menu scroll lock, and accessibility states (focus rings, `aria-expanded`, skip link) are in place.
- **Contrast.** Gold accents on light backgrounds use a darker tone so text and buttons stay readable.

## 📁 Layout

```
alder-finch/        the theme
  functions.php    setup, assets, meta description, Open Graph, form handler
  inc/             firm data, demo seeding, posts, privacy policy, lead post type
  template-parts/  FAQ, call to action, contact form
  assets/          images, fonts (woff2), main.js
  *.php            front page, page templates, blog, single, 404
  style.css        all styles
docs/              images for this page
docker-compose.yml local WordPress + MariaDB
```

---

<div align="center">

Not legal advice.

</div>
