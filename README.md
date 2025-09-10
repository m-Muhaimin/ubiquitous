# MagicAI - Modern Web Template

A responsive web template built with PHP, Tailwind CSS, and vanilla JavaScript.

## Features
- Responsive design using Tailwind CSS
- Modular PHP components
- Clean and modern UI
- Optimized assets

## Prerequisites
- PHP 7.4 or higher
- Web server (Apache/Nginx)
- Composer (for dependency management)

## Installation

1. Clone the repository:
   ```bash
   git clone [repository-url]
   cd magicai
   ```

2. Install dependencies (if any):
   ```bash
   composer install
   ```

3. Set up your environment:
   - Copy `.env.example` to `.env`
   - Update the configuration in `.env` as needed

4. Start the development server:
   ```bash
   php -S localhost:8000
   ```

## Project Structure
```
magicai/
├── assets/              # Static assets
│   ├── css/            # Stylesheets
│   ├── fonts/          # Web fonts
│   ├── img/            # Images
│   └── js/             # JavaScript files
├── partials/           # Reusable PHP components
├── .env.example        # Environment configuration template
└── *.php              # Main PHP files
```

## Development
- Run `npm run dev` to start the development server (if configured)
- Run `npm run build` to build for production

## Browser Support
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## License
[Specify your license here]
