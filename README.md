# MS. Portfolio Website

A modern, professional, and stylish portfolio website built with PHP, HTML5, CSS3, and JavaScript.

## Features

✨ **Modern Design** - Clean, contemporary aesthetic with smooth animations
🎨 **Responsive Layout** - Works perfectly on desktop, tablet, and mobile devices
⚡ **Fast Performance** - Optimized assets and minimal dependencies
🔧 **Easy to Customize** - Well-structured PHP with modular components
🌙 **Dark Theme** - Professional dark color scheme with vibrant accents
📱 **Mobile Friendly** - Mobile-first responsive design

## Project Structure

```
Portfolio/
├── index.php                 # Home page
├── .htaccess                 # Apache configuration
├── README.md                 # This file
│
├── css/
│   ├── style.css            # Main styles (global & home page)
│   └── pages.css            # Styles for additional pages
│
├── js/
│   └── script.js            # JavaScript interactions
│
├── pages/
│   ├── projects.php         # Projects showcase
│   ├── about.php            # About page
│   └── contact.php          # Contact form
│
├── includes/
│   ├── header.php           # HTML head & meta tags
│   ├── nav.php              # Navigation bar
│   └── footer.php           # Footer section
│
└── assets/                  # Place images, icons here
```

## Pages

### 1. **Home (index.php)**
- Hero section with call-to-action
- Skills showcase with animated cards
- Technology toolkit display

### 2. **Projects (pages/projects.php)**
- Grid showcase of project cards
- Project descriptions and technologies used
- Links to live demos or repositories

### 3. **About (pages/about.php)**
- Personal introduction
- Journey and expertise overview
- Statistics and achievements

### 4. **Contact (pages/contact.php)**
- Contact information
- Contact form with validation
- Social media links

## Color Scheme

- **Primary Dark**: `#0f1a2e`
- **Secondary Dark**: `#1a2a47`
- **Accent Cyan**: `#00d4ff`
- **Accent Purple**: `#a855f7`
- **Accent Orange**: `#f97316`
- **Text Primary**: `#ffffff`
- **Text Secondary**: `#8b9db3`

## Installation & Setup

### Requirements
- PHP 7.4 or higher
- Apache with mod_rewrite enabled
- Modern web browser

### Steps

1. **Place files in XAMPP**
   ```
   Copy the portfolio folder to: C:\xampp\htdocs\
   ```

2. **Enable mod_rewrite** (if not already enabled)
   - Edit `C:\xampp\apache\conf\httpd.conf`
   - Uncomment: `LoadModule rewrite_module modules/mod_rewrite.so`
   - Restart Apache

3. **Access the website**
   - Open browser and visit: `http://localhost/Protfolio/`

4. **Customize**
   - Edit content in PHP files
   - Update colors in `css/style.css`
   - Add your project images and information

## Customization Guide

### Change Colors
Edit `:root` variables in `css/style.css`:
```css
:root {
    --accent-cyan: #00d4ff;
    --accent-purple: #a855f7;
    /* ... more colors ... */
}
```

### Add Projects
Edit `pages/projects.php` and duplicate the `.project-card` div:
```html
<div class="project-card">
    <div class="project-image"></div>
    <div class="project-content">
        <h3 class="project-title">Project Name</h3>
        <p class="project-desc">Description here</p>
        <!-- ... -->
    </div>
</div>
```

### Add Skills
Update the toolkit section in `index.php` by adding more `.skill-item` divs:
```html
<div class="skill-item">
    <div class="skill-item-icon">📱</div>
    <div class="skill-item-name">SKILL NAME</div>
</div>
```

### Update Contact Info
Edit `pages/contact.php` to update:
- Email address
- Phone number
- Location
- Social media links

## Features in Detail

### Responsive Design
- Mobile-first approach
- Breakpoints at 1024px, 768px, and 480px
- Touch-friendly buttons and forms

### Animations
- Fade-in effects on scroll
- Hover animations on cards
- Smooth transitions throughout

### Form Validation
- Client-side HTML5 validation
- Server-side PHP validation
- Success/error messages

### SEO Ready
- Semantic HTML5 structure
- Meta tags in header
- Accessible markup

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Performance Tips

1. **Optimize Images**
   - Compress images before uploading
   - Use modern formats (WebP)

2. **Minify CSS/JS** (for production)
   - Use online tools or build processes
   - Reduce file sizes

3. **Enable Caching**
   - The `.htaccess` file includes cache headers
   - Browsers will cache static assets

## Troubleshooting

### Pages not loading correctly
- Check if Apache mod_rewrite is enabled
- Verify `.htaccess` file is in root directory
- Check file permissions

### Styles not loading
- Clear browser cache (Ctrl+Shift+Delete)
- Check CSS file paths in HTML
- Verify file exists in css folder

### Form not submitting
- Check PHP is enabled on server
- Verify form method is POST
- Check server error logs

## Deployment

### To Deploy on Shared Hosting:
1. Upload files via FTP to `public_html/`
2. Ensure PHP version is 7.4+
3. Check if mod_rewrite is enabled
4. Test all pages and forms

### To Deploy on Free Hosting (like 000webhost):
1. Follow hosting provider's upload instructions
2. Modify file paths if needed
3. Update contact form to use hosting provider's mail function

## License

This portfolio template is free to use and modify for personal or commercial projects.

## Support & Tips

- Use Chrome DevTools to test responsive design
- Test on actual mobile devices
- Get feedback from users
- Keep content updated regularly

---

**Created with ❤️ for modern portfolio websites**

*Last Updated: December 2025*
