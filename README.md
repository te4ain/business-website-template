# Ember & Oak — Restaurant Website

A modern, responsive restaurant website built with PHP and vanilla CSS/JS. Features a dark, warm design theme with smooth interactions, a contact form backed by MySQL, and a simple admin panel for viewing submissions.

![Screenshot Placeholder](https://via.placeholder.com/1200x600/1a1a1a/e8853b?text=Ember+%26+Oak+Screenshot)

## Features

- **Responsive Design** — Mobile-first layout that works across all screen sizes
- **Dark/Warm Theme** — Modern aesthetic with accent colors and smooth typography
- **Contact Form** — Client-side validation + server-side processing with AJAX submission
- **SQL Injection Prevention** — All database queries use PDO prepared statements
- **Admin Panel** — View all contact submissions in a clean data table
- **Security Headers** — XSS protection, clickjacking prevention, MIME-sniffing defense
- **Smooth Scrolling** — Anchor-based navigation with scroll offset handling
- **Mobile Navigation** — Animated hamburger menu with slide-in drawer

## Tech Stack

| Layer     | Technology                        |
|-----------|-----------------------------------|
| Backend   | PHP 8.x                          |
| Database  | MySQL 8.x / MariaDB              |
| Frontend  | HTML5, CSS3 (custom), Vanilla JS  |
| Fonts     | Google Fonts (Playfair Display, Inter) |
| Server    | Apache with mod_rewrite           |

## Project Structure

```
business-website-template/
├── index.php              # Main landing page
├── contact.php            # Form handler (POST → JSON)
├── .htaccess              # URL rewriting & security headers
├── .gitignore
├── css/
│   └── style.css          # All styles (mobile-first)
├── js/
│   └── main.js            # Navigation, validation, AJAX
├── includes/
│   ├── config.php         # Database credentials (gitignored)
│   └── db.php             # PDO connection helper
├── admin/
│   └── messages.php       # Admin view for contact submissions
└── sql/
    └── schema.sql         # Database & table creation script
```

## Setup

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) or [MAMP](https://www.mamp.info/) (Apache + PHP + MySQL)
- PHP 8.0 or higher
- MySQL 8.0 or MariaDB 10.5+

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/boujeepants24/business-website-template.git
   cd business-website-template
   ```

2. **Set up the database**
   - Open phpMyAdmin or MySQL CLI
   - Run the schema file:
     ```bash
     mysql -u root -p < sql/schema.sql
     ```

3. **Configure database credentials**
   - Copy or create `includes/config.php`
   - Update `DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME` to match your setup
   - Default XAMPP values (root / no password) are pre-configured

4. **Start the server**
   - Place the project folder in your web root (`htdocs/` for XAMPP, `htdocs/` for MAMP)
   - Start Apache and MySQL from the XAMPP/MAMP control panel
   - Visit `http://localhost/business-website-template/`

### Quick Start with PHP Built-in Server

```bash
php -S localhost:8000
```
Then open `http://localhost:8000` in your browser.

> **Note:** The built-in server does not support `.htaccess` rules. Use XAMPP/MAMP for full functionality.

## Deployment

For production deployment:

1. Set `APP_ENV` to `'production'` and `APP_DEBUG` to `false` in `config.php`
2. Update database credentials for your production MySQL server
3. Uncomment the HTTPS redirect in `.htaccess`
4. Ensure `includes/` directory is not publicly accessible (handled by `.htaccess`)

## License

MIT
