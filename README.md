# StarterKit WordPress Theme

A modern WordPress theme built with Tailwind CSS. Clean, responsive, and customizable starter theme.

## Features

- ✅ Responsive design with Tailwind CSS
- ✅ Custom header with navigation menu
- ✅ Footer with widget areas
- ✅ Post and page templates
- ✅ Archive, search, and 404 pages
- ✅ Sidebar support
- ✅ Comments system
- ✅ Custom logo support
- ✅ Post thumbnails support
- ✅ SEO friendly

## Installation

1. Upload the `starterkit` folder to `/wp-content/themes/`
2. Activate the theme through the 'Themes' menu in WordPress
3. Go to Appearance > Menus to set up your navigation menu
4. Go to Appearance > Widgets to add widgets to sidebar and footer

## Tailwind CSS Setup

To build the Tailwind CSS file, you need to:

1. Navigate to the theme directory:
   ```bash
   cd wp-content/themes/starterkit
   ```

2. Install dependencies:
   ```bash
   npm install
   ```

3. Build the CSS (one-time):
   ```bash
   npm run build-css
   ```

4. Or watch for changes during development:
   ```bash
   npm run watch-css
   ```

The compiled CSS will be output to `assets/css/tailwind.css`.

## Theme Structure

```
starterkit/
├── assets/
│   ├── css/
│   │   ├── input.css      # Tailwind source file
│   │   └── tailwind.css   # Compiled CSS (generated)
│   └── js/
│       └── navigation.js  # Mobile menu toggle
├── inc/
│   ├── template-tags.php  # Template helper functions
│   └── extras.php         # Additional functions
├── template-parts/
│   ├── content.php
│   ├── content-none.php
│   ├── content-search.php
│   └── content-single.php
├── 404.php
├── archive.php
├── comments.php
├── footer.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── search.php
├── searchform.php
├── sidebar.php
├── single.php
├── style.css
├── tailwind.config.js
└── package.json
```

## Customization

### Colors

Edit `tailwind.config.js` to customize the color scheme.

### Menus

The theme supports two menu locations:
- Primary Menu (header)
- Footer Menu

Set them up in Appearance > Menus.

### Widget Areas

The theme includes:
- Sidebar (sidebar-1)
- Footer Widget Area 1 (footer-1)
- Footer Widget Area 2 (footer-2)
- Footer Widget Area 3 (footer-3)

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- Node.js and npm (for Tailwind CSS compilation)

## License

GPL-2.0-or-later

