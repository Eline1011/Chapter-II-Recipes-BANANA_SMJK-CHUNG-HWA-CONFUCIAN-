document.addEventListener('DOMContentLoaded', function() {
    // Navbar scroll effect
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // Mobile menu toggle
    const mobileMenuBtn = document.querySelector('.mobile-menu');
    const navLinks = document.querySelector('.nav-links');
    if (mobileMenuBtn && navLinks) {
        mobileMenuBtn.addEventListener('click', function() {
            navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
        });
    }

    // Smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
                
                // Close mobile menu
                if (window.innerWidth <= 768) {
                    navLinks.style.display = 'none';
                }
            }
        });
    });

    // Load recipes data
    loadRecipes();

    // Form submission
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            // Here you would add form validation and AJAX submission
            alert('Thank you for your message! We will get back to you soon.');
            this.reset();
        });
}
const slides = document.getElementById('slides');
const totalSlides = document.querySelectorAll('.slide').length;
let slideInterval;
let isAnimating = false;
let slideIndex = 1;

if (slides && totalSlides > 0) {
    showSlides(slideIndex);
    startSlideShow();
}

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
    const transformValue = - (slideIndex - 1) * 100;
    slides.style.transform = `translateX(${transformValue}%)`;
    
    const dots = document.getElementsByClassName('dot');
    for (let i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(' active', '');
    }
    dots[slideIndex - 1].className += ' active';
    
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
const slideshowContainer = document.querySelector('.slideshow-container');
let touchStartX = 0;
let touchEndX = 0;

if (slideshowContainer) {
    slideshowContainer.addEventListener('mouseenter', () => {
        clearInterval(slideInterval);
    });

    slideshowContainer.addEventListener('mouseleave', () => {
        startSlideShow();
    });

    slideshowContainer.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
        clearInterval(slideInterval);
    }, {passive: true});

    slideshowContainer.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
        startSlideShow();
    }, {passive: true});
}
        plusSlides(1);
    });

    function handleSwipe() {
        if (touchEndX < touchStartX - 50) {
            plusSlides(1);
        }
        if (touchEndX > touchStartX + 50) {
            plusSlides(-1);
        }
    }


// Load recipes data
function loadRecipes() {
    const recipesContainer = document.getElementById('recipes-container');
    
    // Show loading animation
    recipesContainer.innerHTML = '<div class="loading"><i class="fas fa-spinner fa-spin"></i> Loading...</div>';
    
    // Simulate fetching data from server
    fetchRecipes()
        .then(recipes => {
            if (recipes.length === 0) {
                recipesContainer.innerHTML = '<div class="no-recipes">No recipes found</div>';
                return;
            }
            
            let html = '';
            recipes.forEach(recipe => {
                html += `
                    <div class="recipe-card">
                        <div class="recipe-image">
                            <img src="${recipe.image}" alt="${recipe.title}">
                        </div>
                        <div class="recipe-content">
                            <h3 class="recipe-title">${recipe.title}</h3>
                            <div class="recipe-meta">
                                <span><i class="far fa-clock"></i> ${recipe.time}</span>
                                <span><i class="fas fa-utensils"></i> ${recipe.servings}</span>
                            </div>
                            <p class="recipe-description">${recipe.description}</p>
                            <div class="recipe-tags">
                                ${recipe.tags.map(tag => `<span class="tag">${tag}</span>`).join('')}
                            </div>
                            <a href="admin_recipes.php?id=${recipe.id}" class="btn-gold-outline" style="display: inline-block; margin-top: 15px;">View Recipe</a>
                        </div>
                    </div>
                `;
            });
            
            recipesContainer.innerHTML = html;
        })
        .catch(error => {
            console.error('Failed to load recipes:', error);
            recipesContainer.innerHTML = '<div class="error">Failed to load recipes, please try again later</div>';
        });
}

// Simulate fetching recipes from server
function fetchRecipes() {
    // In a real project you would use fetch or axios to get data from server
    // Here we simulate some data
    return new Promise((resolve) => {
        setTimeout(() => {
            resolve([
                {
                    id: 1,
                    title: 'Japanese Ramen',
                    image: 'img/recipe/japaneseramen.jpg',
                    time: '4 hours',
                    servings: '4 servings',
                    description: 'Authentic Japanese ramen with rich tonkotsu broth and perfect noodles.',
                    tags: ['Japanese', 'Noodles', 'Traditional']
                },
                {
                    id: 2,
                    title: 'Italian Risotto',
                    image: 'img/recipe/italirisotto.jpg',
                    time: '45 mins',
                    servings: '2 servings',
                    description: 'Creamy Arborio rice cooked with white wine and parmesan cheese.',
                    tags: ['Italian', 'Rice', 'Creamy']
                },
                {
                    id: 3,
                    title: 'Mexican Mole',
                    image: 'img/recipe/maxicanmolepoblano.jpg',
                    time: '3 hours',
                    servings: '6 servings',
                    description: 'Complex sauce with chocolate and chilies served over tender chicken.',
                    tags: ['Mexican', 'Main', 'Traditional']
                },
                {
                    id: 4,
                    title: 'Indian Butter Chicken',
                    image: 'img/recipe/butterchicken.jpg',
                    time: '1.5 hours',
                    servings: '4 servings',
                    description: 'Creamy tomato-based curry with tender tandoori chicken pieces.',
                    tags: ['Indian', 'Curry', 'Popular']
                },
                {
                    id: 5,
                    title: 'French Coq au Vin',
                    image: 'img/recipe/French Coq au Vin.jpg',
                    time: '3.5 hours',
                    servings: '4 servings',
                    description: 'Chicken braised with wine, mushrooms, and bacon in a rich sauce.',
                    tags: ['French', 'Main', 'Classic']
                },
                {
                    id: 6,
                    title: 'Thai Green Curry',
                    image: 'img/recipe/Thai Green Curry.jpg',
                    time: '40 mins',
                    servings: '4 servings',
                    description: 'Fragrant coconut milk curry with chicken and Thai eggplant.',
                    tags: ['Thai', 'Curry', 'Spicy']
                }
            ]);
        }, 1000); // Simulate network delay
    });
}