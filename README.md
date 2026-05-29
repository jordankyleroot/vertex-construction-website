# Build & Save Construction Company Website

A professional, modern website for Build & Save Construction Company, featuring both construction services and land development offerings.

## Features

- **Modern Design**: Clean, professional layout with smooth animations and transitions
- **Responsive**: Fully responsive design that works on all devices
- **Property Search**: Advanced filtering and search functionality for properties and land
- **Service Showcase**: Detailed information about construction and land development services
- **Contact Form**: Validated contact form with multiple service options
- **Interactive Elements**: Hover effects, smooth scrolling, and engaging animations

## Technology Stack

- **Frontend**: Vue 3 (Composition API)
- **Backend**: Node.js with Express
- **Build Tool**: Vite
- **Styling**: Tailwind CSS
- **Icons**: Heroicons
- **Routing**: Vue Router
- **Email**: Nodemailer (optional)

## Pages

1. **Home**: Hero section, property search widget, featured properties, services overview, and statistics
2. **About**: Company story, mission & values, team information, and why choose us
3. **Services**: Detailed construction and land development services with process workflow
4. **Properties**: Filterable property listings with grid/list view toggle
5. **Contact**: Contact form, company information, business hours, and social media links

## Getting Started

### Prerequisites

- Node.js (version 14 or higher)
- npm or yarn

### Installation

1. Clone the repository
2. Install dependencies:
   ```bash
   npm install
   ```

3. Start the development server:
   ```bash
   npm run dev
   ```

4. Open your browser and navigate to `http://localhost:3000`

### Building for Production

```bash
npm run build
```

The built files will be in the `dist` directory.

### Running with Node.js Server

After building, you can run the production server:

```bash
npm start
```

Or with production environment:

```bash
npm run start:prod
```

The server will:
- Serve your Vue.js application
- Handle API routes (contact form)
- Support Vue Router history mode
- Run on port 3000 (or PORT environment variable)

## Project Structure

```
src/
├── components/          # Reusable Vue components
│   ├── Navbar.vue      # Navigation header
│   ├── Footer.vue      # Site footer
│   ├── Hero.vue        # Hero section component
│   ├── PropertyCard.vue # Property listing card
│   ├── PropertySearch.vue # Property search widget
│   ├── ServiceCard.vue # Service offering card
│   └── StatsSection.vue # Statistics display
├── views/              # Page components
│   ├── Home.vue        # Homepage
│   ├── About.vue       # About page
│   ├── Services.vue    # Services page
│   ├── PropertyList.vue # Properties listing page
│   └── Contact.vue     # Contact page
├── router/             # Vue Router configuration
├── assets/             # Static assets
└── style.css          # Global styles and Tailwind CSS
```

## Customization

### Colors
The color scheme can be customized in `tailwind.config.js`. The primary color is currently set to green (`#22c55e`).

### Content
- Update company information in the Footer and Contact components
- Modify property listings in the Home and PropertyList views
- Customize services in the Services view
- Update company story and values in the About view

### Images
Replace placeholder images with actual company photos:
- Hero section backgrounds
- Property images
- Team photos
- Project galleries

## Hosting

### Option 1: PHP Hosting with cPanel (Recommended for Crystal Webhosting)

Perfect for cPanel hosting with PHP support:

1. **Build the project:**
   ```bash
   npm run build
   ```

2. **Upload files to cPanel:**
   - Upload all contents of the `dist` folder to `public_html`
   - Upload the `api` folder (containing `contact.php`) to `public_html/api`
   - Upload the `.htaccess` file to `public_html`

3. **Configure email in `api/contact.php`:**
   - Open `api/contact.php` in File Manager
   - Change `$to_email` to your cPanel email address
   - Save the file

4. **Set file permissions:**
   - Set `api/contact.php` permissions to `644` or `755`

5. **Test the contact form**

**See `PHP_SETUP.md` for detailed setup instructions.**

### Option 2: Static Hosting (No Backend)

If you want to host as static files only:

1. Build the project: `npm run build`
2. Upload the contents of the `dist` folder to your hosting provider
3. Make sure to include the `.htaccess` file for Apache servers (for Vue Router)

**Note**: With static hosting, the contact form will not work unless you use a third-party service.

### Option 3: Node.js Hosting

For full functionality including the contact form API:

1. **Build the project:**
   ```bash
   npm run build
   ```

2. **Set up environment variables:**
   Create a `.env` file in the root directory:
   ```env
   PORT=3000
   NODE_ENV=production
   
   # Optional: Email configuration for contact form
   SMTP_HOST=smtp.gmail.com
   SMTP_PORT=587
   SMTP_USER=your-email@gmail.com
   SMTP_PASS=your-app-password
   CONTACT_EMAIL=buildandsaveconstructioncompany@gmail.com
   ```

3. **Upload to Crystal Webhosting:**
   - Upload all project files (except `node_modules`)
   - Run `npm install --production` on the server
   - Run `npm run build` on the server (or build locally and upload `dist` folder)
   - Start the server with `npm start` or use a process manager like PM2

4. **Requirements for Crystal Webhosting:**
   - Node.js support (check if your hosting plan includes Node.js)
   - Ability to run Node.js applications
   - Port access (usually port 3000 or as configured)
   - Process manager (PM2 recommended for production)

5. **Using PM2 (Recommended for Production):**
   ```bash
   npm install -g pm2
   pm2 start server.js --name "build-and-save"
   pm2 save
   pm2 startup
   ```

### API Endpoints

**PHP Version (cPanel):**
- `POST /api/contact.php` - Submit contact form (sends email via cPanel)

**Node.js Version:**
- `POST /api/contact` - Submit contact form
- `GET /api/health` - Health check endpoint

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## License

This project is proprietary software for Build & Save Construction Company.

