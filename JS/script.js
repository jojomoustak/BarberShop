document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const overlay = document.getElementById('overlay');
    
    btn.onclick = function() {
        // hamburger -> X
        this.classList.toggle('active');
        
        // Toggle menu slide
        mobileMenu.classList.toggle('show');
        overlay.classList.toggle('show');
    }
    
    // Κλείσιμο με overlay 
    overlay.onclick = function() {
        mobileMenu.classList.remove('show');
        overlay.classList.remove('show');
        btn.classList.remove('active');
    }
});