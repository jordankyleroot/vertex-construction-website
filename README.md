# Vertex Construction Ltd. — Portfolio Website

> A fully responsive, portfolio-ready construction company website built with **Vue 3**, **Vite**, and **Tailwind CSS**.

![Home Hero](screenshots/01-home-hero.png)

---

## 📸 Screenshots

### Home — Hero
![Home Hero](screenshots/01-home-hero.png)

### Home — Services Section
![Home Services](screenshots/02-home-services.png)

### Home — Featured Projects
![Home Projects](screenshots/03-home-projects.png)

### About Page
![About Page](screenshots/04-about.png)

### About — Core Services
![About Services](screenshots/05-about-services.png)

### Services Page
![Services Page](screenshots/06-services.png)

### Services — Image Cards
![Services Cards](screenshots/07-services-cards.png)

### Projects & Land Portfolio
![Projects Page](screenshots/08-projects.png)

### Contact Page
![Contact Page](screenshots/09-contact.png)

---

## ✨ Features

- **Cinematic Hero** — Full-viewport hero with real project photo, bold gold typography, CTA buttons and floating stats bar
- **Scroll-aware Navbar** — Transparent on load, solid dark on scroll, with amber "Call Us" CTA button
- **Animated Service Cards** — SVG icons, large number watermarks, top-border hover animations
- **Project Portfolio** — 47 filterable project cards across 6 categories (Residential, Interior, Construction, Land & Survey, Land for Sale)
- **About Page** — Stacked image layout, full-bleed mission/impact section, company timeline
- **Testimonials Section** — Client reviews with star ratings
- **Auto Gallery** — Dynamic image grid with smooth lightbox viewer
- **Contact Page** — Gold quick-contact strip, styled contact form, embedded Google Map, office hours
- **Fully Responsive** — Mobile-first design, works on all screen sizes
- **Portfolio-ready** — Generic company branding, all client info replaced

---

## 🛠 Tech Stack

| Technology | Purpose |
|---|---|
| [Vue 3](https://vuejs.org/) | Frontend framework (Composition API + `<script setup>`) |
| [Vite](https://vitejs.dev/) | Blazing-fast build tool & dev server |
| [Tailwind CSS](https://tailwindcss.com/) | Utility-first CSS with custom design tokens |
| [Vue Router](https://router.vuejs.org/) | Client-side SPA routing |
| [Pinia](https://pinia.vuejs.org/) | State management |

---

## 📁 Project Structure

```
src/
├── assets/images/        # 100+ real project photos
├── components/
│   ├── Navbar.vue        # Scroll-aware transparent → dark navbar
│   ├── Hero.vue          # Full-screen hero with stats bar
│   ├── ServiceCard.vue   # Animated card with SVG icon + number watermark
│   ├── PropertyCard.vue  # Image card with hover overlay & tag badges
│   ├── StatsSection.vue  # Full-width dark stats band
│   ├── Gallery.vue       # Auto-loading masonry gallery + lightbox
│   ├── ContactForm.vue   # Styled form with PHP/API backend support
│   └── Footer.vue        # Multi-column footer with links & contact info
├── views/
│   ├── Home.vue          # Landing page with all sections
│   ├── About.vue         # Company story, services, mission, timeline
│   ├── Services.vue      # Image service cards + land survey section
│   ├── PropertyList.vue  # Filterable 47-project portfolio grid
│   └── Contact.vue       # Contact form, office info, Google Map
└── styles.css            # Global Tailwind base + reusable components
```

---

## ⚙️ Getting Started

```bash
# Clone the repo
git clone https://github.com/jordankyleroot/vertex-construction-website.git
cd vertex-construction-website

# Install dependencies
npm install

# Start dev server
npm run dev

# Build for production
npm run build
```

---

## 🎨 Design System

| Token | Value | Usage |
|---|---|---|
| Brand / Accent | `#f59e0b` (Amber) | CTAs, icons, highlights |
| Dark BG | `#0f172a` (Slate 900) | Navbar, hero overlay, footer |
| Body text | `#475569` (Slate 600) | Paragraph text |
| Headings | `#0f172a` (Slate 900) | H1–H3 |
| Font | Inter (900 → 300) | Google Fonts |
| Buttons | Sharp corners, uppercase, tracked | `.btn-primary` / `.btn-outline` |

---

## 📄 Pages

| Route | Page | Key Sections |
|---|---|---|
| `/` | **Home** | Hero, Services, About strip, Stats, Projects, Gallery, Testimonials, CTA |
| `/about` | **About** | Story, Image collage, Core Services, Mission & Impact, Timeline, Gallery |
| `/services` | **Services** | Photo service cards, Specialised grid, Land Survey split, Gallery, Why Us |
| `/properties` | **Projects & Land** | Filter bar (6 categories), 47-card responsive grid |
| `/contact` | **Contact** | Quick-contact strip, Form, Office info, Embedded map |

---

## 🔧 Adapting for a Real Client

1. **Branding** — Update company name, monogram and colors in `Navbar.vue`, `Footer.vue` and `tailwind.config.js`
2. **Contact details** — Replace phone, email, address in `Footer.vue` and `Contact.vue`
3. **Images** — Drop new photos into `src/assets/images/`
4. **Stats** — Edit numbers in `Hero.vue` and `StatsSection.vue`
5. **Form backend** — Configure `api/contact.php` with real SMTP / email settings
6. **SEO** — Update `<title>` and `<meta description>` in `index.html`

---

## 👨‍💻 Developer

**Jordan Kyle** — Full-Stack Developer & UI Designer  
🔗 [github.com/jordankyleroot](https://github.com/jordankyleroot)

---

*This project is a portfolio demonstration. All company details shown are fictional and for display purposes only.*
