# North Lake Tahoe Reskin Project

A comprehensive WordPress child theme reskin for the North Lake Tahoe tourism website, featuring modern design patterns, responsive layouts, and sustainable tourism messaging.

## Project Overview

This project transforms the existing North Lake Tahoe website with:
- **Modern Figma-based Design**: Clean, nature-focused aesthetic with sophisticated typography
- **WordPress Block Patterns**: 14+ custom patterns for flexible content creation
- **Responsive Design**: Mobile-first approach with comprehensive breakpoints
- **Accessibility**: WCAG-compliant markup and focus management
- **Performance**: Optimized assets and selective script loading

## Theme Structure

```
wp-content/themes/nlt-reskin-child/
├── assets/
│   ├── css/
│   │   ├── app.css              # Main component styles
│   │   ├── editor.css           # Gutenberg editor styles
│   │   └── tahoe-css-tokens.css # Design system tokens
│   ├── img/                     # Theme images and placeholders
│   └── js/
│       └── app.js               # Theme JavaScript
├── patterns/                    # WordPress block patterns
│   ├── hero-enhanced.php        # Full homepage hero
│   ├── sustainability.php       # Environmental stewardship
│   ├── blog-stories.php         # Featured content
│   ├── social-proof.php         # Instagram gallery
│   ├── newsletter.php           # Email signup
│   ├── lodging-search.php       # Booking form
│   └── [8 more patterns...]
├── template-parts/
│   └── shared/
│       └── utility-bar.php      # Quick navigation bar
├── functions.php                # Theme functionality
├── style.css                    # Main stylesheet with design tokens
├── theme.json                   # WordPress theme configuration
├── front-page.php              # Homepage template
├── header.php                  # Main header template
├── header-minimal.php          # Minimal header for front page
└── footer.php                  # Footer template
```

## Key Features

### Design System
- **CSS Custom Properties**: Comprehensive design tokens for colors, typography, spacing
- **WordPress Theme.json**: Full integration with WordPress block editor
- **Responsive Breakpoints**: Mobile-first design with 5 breakpoint system
- **Typography**: Big Caslon, Gotham, and Roboto font stacks

### Block Patterns
All patterns are registered under the "NLT Reskin (Child)" category in the WordPress block editor:

1. **Hero Enhanced** - Full-width hero with overlay and action buttons
2. **About Section** - Introduction tiles with feature highlights
3. **Dive Deeper** - Feature cards for main site sections
4. **Experience Guides** - Travel resources and planning tools
5. **Seasons** - Seasonal content showcase
6. **Sustainability** - Environmental stewardship messaging
7. **Blog Stories** - Featured content with side cards
8. **Social Proof** - Instagram-style photo gallery
9. **Newsletter** - Email subscription form
10. **Lodging Search** - Accommodation booking interface
11. **Campaign Band** - Call-to-action sections
12. **Photo Grid** - Flexible image layouts

### Performance Optimizations
- **Selective Asset Loading**: Core block styles enforced, legacy parent scripts dequeued on front page
- **Image Optimization**: Placeholder system for development
- **CSS Architecture**: Modular, token-based styling system

### Development Tools
- **MU Tracer** (`wp-content/mu-plugins/trace.php`): Debug tool for template/asset verification
- **Debug Helpers**: Pattern registration verification and asset loading confirmation

## Local Development

### Requirements
- WordPress 6.0+
- PHP 8.0+
- Parent theme: `nlt-theme`

### Setup
1. Ensure parent theme `nlt-theme` is installed
2. Activate child theme `NLT Reskin (Child)`
3. Set up menus: Appearance → Menus → assign Primary and Footer menus
4. Configure homepage: Settings → Reading → set static front page

### Testing
- **Homepage**: http://127.0.0.1:10003/
- **Admin**: http://127.0.0.1:10003/wp-admin/
- **Tracer**: Add `?trace=1` to any URL for debug info
- **Pattern Cache**: Add `?refresh_patterns=1` to clear pattern cache

## Deployment Notes

### Before Production
1. Remove debug tools:
   - Delete `wp-content/mu-plugins/trace.php`
   - Remove debug functions from `functions.php`
2. Optimize images in `assets/img/`
3. Test all patterns in block editor
4. Verify responsive design across devices

### Environment Variables
Ensure these are properly configured:
- `WP_DEBUG`: Set to `false` in production
- Database credentials
- Site URL settings

## Browser Support
- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Mobile Safari iOS 14+
- Chrome Mobile Android 90+

## Contributing

When adding new patterns:
1. Place PHP files in `patterns/` directory
2. Use proper WordPress block markup
3. Include required header comment with Title, Slug, Categories
4. Utilize existing CSS classes from the design system
5. Test in block editor before committing

## License

This child theme is built for the North Lake Tahoe tourism organization. All design assets and content are proprietary.

---

**Built with ❤️ for sustainable Lake Tahoe tourism**
