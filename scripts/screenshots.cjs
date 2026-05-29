const puppeteer = require('puppeteer');
const fs = require('fs');
const path = require('path');

const BASE = 'http://localhost:5174';
const OUT  = path.join(__dirname, '..', 'screenshots');

const pages = [
  { route: '/',            name: '01-home-hero',       scrollY: 0 },
  { route: '/',            name: '02-home-services',   scrollY: 900 },
  { route: '/',            name: '03-home-projects',   scrollY: 2200 },
  { route: '/about',       name: '04-about',           scrollY: 0 },
  { route: '/about',       name: '05-about-services',  scrollY: 1000 },
  { route: '/services',    name: '06-services',        scrollY: 0 },
  { route: '/services',    name: '07-services-cards',  scrollY: 700 },
  { route: '/properties',  name: '08-projects',        scrollY: 0 },
  { route: '/contact',     name: '09-contact',         scrollY: 0 },
];

(async () => {
  if (!fs.existsSync(OUT)) fs.mkdirSync(OUT, { recursive: true });

  const browser = await puppeteer.launch({
    headless: 'new',
    args: ['--no-sandbox', '--disable-setuid-sandbox'],
  });
  const page = await browser.newPage();
  await page.setViewport({ width: 1440, height: 900, deviceScaleFactor: 1.5 });

  for (const p of pages) {
    console.log(`  → ${p.name}`);
    await page.goto(`${BASE}${p.route}`, { waitUntil: 'networkidle0', timeout: 15000 });
    await new Promise(r => setTimeout(r, 800));
    if (p.scrollY > 0) {
      await page.evaluate(y => window.scrollTo({ top: y, behavior: 'instant' }), p.scrollY);
      await new Promise(r => setTimeout(r, 500));
    }
    await page.screenshot({ path: path.join(OUT, `${p.name}.png`), type: 'png' });
  }

  await browser.close();
  console.log(`\nDone — ${pages.length} screenshots saved to /screenshots`);
})();
