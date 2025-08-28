# Local Testing Guide for NLT Reskin

## Testing at http://127.0.0.1:10003/

### ✅ What Should Work Immediately:

1. **Homepage Layout**: Complete Figma design structure
2. **Responsive Design**: Mobile, tablet, desktop layouts
3. **Typography**: Proper font families and sizing
4. **Colors**: Exact color scheme from Figma
5. **Spacing**: Precise margins, padding, and gaps

### 🔧 Verification Steps:

#### 1. Check Child Theme is Active
- Go to **Appearance → Themes** in WordPress admin
- Ensure "NLT Reskin (Child)" is the active theme
- If not active, click "Activate" on the child theme

#### 2. Verify CSS is Loading
- Visit homepage and right-click → "View Page Source"
- Look for this line in the `<head>`:
```html
<link rel='stylesheet' id='nlt-child-style-css' href='http://127.0.0.1:10003/wp-content/themes/nlt-reskin-child/style.css?ver=0.1.0' media='all' />
```

#### 3. Check for Debug Info
- If WP_DEBUG is enabled, look for this comment at bottom of page:
```html
<!-- NLT Child Theme Active: nlt-reskin-child -->
<!-- Theme Version: 0.1.0 -->
```

### 🚨 If Styles Aren't Loading:

#### Option 1: Clear All Caches
```bash
# Clear any caching plugins
# Clear browser cache (Ctrl+F5 or Cmd+Shift+R)
```

#### Option 2: Force Refresh CSS
- Add `?v=123` to the end of your local URL: 
- `http://127.0.0.1:10003/?v=123`

#### Option 3: Check File Permissions
```bash
# Navigate to theme directory
cd "/Users/scottcook/Local Sites/nlt-reskin/app/public/wp-content/themes/nlt-reskin-child"

# Ensure files are readable
chmod 644 style.css front-page.php header.php footer.php
chmod 755 img/
```

### 📱 Testing Responsive Design:

#### Desktop (1440px+):
- Large hero text (120px "Journey Deeper")
- Three-column seasons section
- Horizontal blog cards layout

#### Tablet (768px-1200px):
- Medium hero text (80px)
- Reduced spacing
- Maintained grid layouts

#### Mobile (≤768px):
- Small hero text (48px)
- Single column layouts
- Stacked navigation
- Touch-friendly buttons

### 🖼️ Image Placeholders:

The theme will show broken image icons until you add actual images to the `/img/` directory. This is expected behavior. See `img/README.md` for the complete list of required images.

### 🔍 Troubleshooting:

#### CSS Not Loading?
1. Check WordPress admin → Appearance → Theme Editor
2. Verify `style.css` file exists and has content
3. Try switching to a different theme and back to child theme

#### Layout Looks Wrong?
1. Check browser console for CSS errors (F12)
2. Ensure no parent theme CSS is overriding child styles
3. Verify container max-width is 1440px

#### Fonts Not Loading?
1. Check internet connection (Google Fonts require online access)
2. Look for font loading errors in browser console
3. Fallback fonts (Arial, sans-serif) should still work

### 📞 Support:

If you encounter issues:
1. Check browser console for errors (F12)
2. Verify WordPress admin access works
3. Ensure all files were uploaded correctly
4. Try testing on a different browser

---

**Expected Result**: Homepage should match Figma design exactly, minus the placeholder images that need to be added to `/img/` directory.
