/**
 * Handle broken images gracefully in local development
 */
document.addEventListener('DOMContentLoaded', function() {
    // Handle broken images
    const images = document.querySelectorAll('img[src*="/assets/img/"]');
    
    images.forEach(function(img) {
        img.addEventListener('error', function() {
            // Add a class to style broken images
            this.classList.add('image-placeholder');
            
            // Set a gradient background based on the image type
            if (this.src.includes('hero')) {
                this.style.background = 'linear-gradient(135deg, #073959 0%, #4b6c7f 50%, #106297 100%)';
            } else if (this.src.includes('blog')) {
                this.style.background = 'linear-gradient(45deg, #7e1f3d 0%, #a6335a 100%)';
            } else if (this.src.includes('social')) {
                this.style.background = 'linear-gradient(45deg, #cea6b8 0%, #d4b5a0 100%)';
            } else if (this.src.includes('footer') || this.src.includes('logo')) {
                this.style.background = 'linear-gradient(45deg, #1c1c1c 0%, #333 100%)';
            } else {
                this.style.background = 'linear-gradient(135deg, #073959 0%, #106297 100%)';
            }
            
            // Ensure the image maintains its dimensions
            this.style.objectFit = 'cover';
            this.style.position = 'relative';
            
            // Prevent the broken image icon from showing
            this.style.color = 'transparent';
            this.style.textIndent = '-9999px';
        });
        
        // Also check if image is already broken
        if (img.complete && img.naturalHeight === 0) {
            img.dispatchEvent(new Event('error'));
        }
    });
});
