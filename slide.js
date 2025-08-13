let slideIndex = 1;
const slides = document.getElementById('slides');
const totalSlides = document.querySelectorAll('.slide').length;
let slideInterval;
let isAnimating = false;

// Initialize slideshow
showSlides(slideIndex);
startSlideShow();

function plusSlides(n) {
    if (isAnimating) return;
    resetSlideInterval();
    showSlides(slideIndex += n);
}

function currentSlide(n) {
    if (isAnimating) return;
    resetSlideInterval();
    showSlides(slideIndex = n);
}

function showSlides(n) {
    if (n > totalSlides) { slideIndex = 1 }
    if (n < 1) { slideIndex = totalSlides }
    
    isAnimating = true;
    
    // Calculate the transform value based on slide index
    const transformValue = - (slideIndex - 1) * 100;
    slides.style.transform = `translateX(${transformValue}%)`;
    
    // Update dots
    const dots = document.getElementsByClassName('dot');
    for (let i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(' active', '');
    }
    dots[slideIndex - 1].className += ' active';
    
    // Reset animation flag after transition
    setTimeout(() => {
        isAnimating = false;
    }, 800);
}

function startSlideShow() {
    slideInterval = setInterval(() => {
        if (!isAnimating) {
            plusSlides(1);
        }
    }, 5000);
}

function resetSlideInterval() {
    clearInterval(slideInterval);
    startSlideShow();
}

// Pause slideshow when hovering over container
document.querySelector('.slideshow-container').addEventListener('mouseenter', () => {
    clearInterval(slideInterval);
});

// Resume slideshow when mouse leaves
document.querySelector('.slideshow-container').addEventListener('mouseleave', () => {
    startSlideShow();
});

// Touch events for mobile swipe
let touchStartX = 0;
let touchEndX = 0;

document.querySelector('.slideshow-container').addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
    clearInterval(slideInterval);
}, {passive: true});

document.querySelector('.slideshow-container').addEventListener('touchend', (e) => {
    touchEndX = e.changedTouches[0].screenX;
    handleSwipe();
    startSlideShow();
}, {passive: true});

function handleSwipe() {
    if (touchEndX < touchStartX - 50) {
        plusSlides(1); // Swipe left - next slide
    }
    if (touchEndX > touchStartX + 50) {
        plusSlides(-1); // Swipe right - previous slide
    }
}