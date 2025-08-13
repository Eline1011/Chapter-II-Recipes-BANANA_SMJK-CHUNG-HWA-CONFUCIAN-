<?php
// Set headers
header('Content-Type: text/html; charset=UTF-8');

// Database of country recipes
$countryRecipes = [
    'italy' => [
        'name' => 'Italy',
        'description' => 'Italian cuisine is known for its regional diversity, abundance of difference in taste, and is one of the most popular and copied in the world.',
        'recipes' => [
            [
                'id' => 2,
                'title' => 'Italian Risotto alla Milanese',
                'image' => 'img/recipe/italirisotto.jpg',
                'time' => '45 mins',
                'servings' => '4 servings',
                'description' => 'Creamy Italian risotto flavored with saffron and parmesan cheese.',
                'tags' => ['Italian', 'Rice', 'Traditional']
            ],
            [
                'id' => 9,
                'title' => 'Authentic Spaghetti Carbonara',
                'image' => 'img/recipe/Authentic Spaghetti Carbonara.jpg',
                'time' => '30 mins',
                'servings' => '2 servings',
                'description' => 'Classic Roman pasta dish with eggs, cheese, pancetta, and pepper.',
                'tags' => ['Pasta', 'Italian', 'Traditional']
            ],
            [
                'id' => 10,
                'title' => 'Traditional Tiramisu',
                'image' => 'img/recipe/Traditional Tiramisu.jpg',
                'time' => '6 hours',
                'servings' => '8 servings',
                'description' => 'Classic Italian dessert with layers of coffee-soaked ladyfingers.',
                'tags' => ['Dessert', 'Italian', 'Coffee']
            ]
        ]
    ],
    'japan' => [
        'name' => 'Japan',
        'description' => 'Japanese cuisine encompasses the regional and traditional foods of Japan, which have developed through centuries of political, economic, and social changes.',
        'recipes' => [
            [
                'id' => 1,
                'title' => 'Japanese Ramen',
                'image' => 'img/recipe/japaneseramen.jpg',
                'time' => '4 hours',
                'servings' => '4 servings',
                'description' => 'Authentic Japanese ramen with rich tonkotsu broth and perfect noodles.',
                'tags' => ['Japanese', 'Noodles', 'Traditional']
            ],
            [
                'id' => 11,
                'title' => 'Authentic Sushi Rolls',
                'image' => 'img/recipe/Authentic Sushi Rolls.jpg',
                'time' => '1.5 hours',
                'servings' => '6 servings',
                'description' => 'Vinegared rice with fresh fish and vegetables, rolled in nori seaweed.',
                'tags' => ['Seafood', 'Japanese', 'Traditional']
            ],
            [
                'id' => 12,
                'title' => 'Chicken Teriyaki',
                'image' => 'img/recipe/Chicken Teriyaki.jpg',
                'time' => '40 mins',
                'servings' => '4 servings',
                'description' => 'Grilled chicken glazed with sweet and savory teriyaki sauce.',
                'tags' => ['Japanese', 'Chicken', 'Grilled']
            ]
        ]
    ],
    // Add more countries...
    'mexico' => [
        'name' => 'Mexico',
        'description' => 'Mexican cuisine is a complex and ancient cuisine, with techniques and skills developed over thousands of years of history.',
        'recipes' => [
            [
                'id' => 7,
                'title' => 'Mexican Mole Poblano',
                'image' => 'img/recipe/maxicanmolepoblano.jpg',
                'time' => '3 hours',
                'servings' => '6 servings',
                'description' => 'Complex sauce with chocolate and chilies served over tender chicken.',
                'tags' => ['Mexican', 'Main', 'Traditional']
            ],
            [
                'id' => 13,
                'title' => 'Authentic Tacos al Pastor',
                'image' => 'img/recipe/Authentic Tacos al Pastor.jpg',
                'time' => '2.5 hours',
                'servings' => '6 servings',
                'description' => 'Marinated pork cooked on a vertical spit, served with pineapple.',
                'tags' => ['Mexican', 'Street Food', 'Pork']
            ]
        ]
    ],
    'india' => [
        'name' => 'India',
        'description' => 'Indian cuisine consists of a variety of regional and traditional cuisines native to the Indian subcontinent.',
        'recipes' => [
            [
                'id' => 14,
                'title' => 'Chicken Tikka Masala',
                'image' => 'img/recipe/Chicken Tikka Masala.jpg',
                'time' => '1.5 hours',
                'servings' => '4 servings',
                'description' => 'Grilled chicken chunks in spiced curry sauce.',
                'tags' => ['Indian', 'Chicken', 'Curry']
            ],
            [
                'id' => 15,
                'title' => 'Vegetable Biryani',
                'image' => 'img/recipe/Vegetable Biryani.jpg',
                'time' => '1 hour',
                'servings' => '6 servings',
                'description' => 'Fragrant rice dish with mixed vegetables and spices.',
                'tags' => ['Indian', 'Vegetarian', 'Rice']
            ]
        ]
    ],
    'thailand' => [
        'name' => 'Thailand',
        'description' => 'Thai cuisine is the national cuisine of Thailand, known for its balance of five fundamental flavors in each dish.',
        'recipes' => [
            [
                'id' => 16,
                'title' => 'Pad Thai',
                'image' => 'img/recipe/Pad Thai.jpg',
                'time' => '30 mins',
                'servings' => '2 servings',
                'description' => 'Stir-fried rice noodles with eggs, tofu, and tamarind sauce.',
                'tags' => ['Thai', 'Noodles', 'Street Food']
            ],
            [
                'id' => 17,
                'title' => 'Green Curry',
                'image' => 'img/recipe/Thai Green Curry.jpg',
                'time' => '40 mins',
                'servings' => '4 servings',
                'description' => 'Fragrant coconut milk curry with chicken and Thai eggplant.',
                'tags' => ['Thai', 'Curry', 'Spicy']
            ]
        ]
    ],
    'france' => [
        'name' => 'France',
        'description' => 'French cuisine consists of the cooking traditions and practices from France, known for its techniques and presentation.',
        'recipes' => [
            [
                'id' => 8,
                'title' => 'French Bouillabaisse',
                'image' => 'img/recipe/frenchbouillabaisse.jpg',
                'time' => '2 hours',
                'servings' => '6 servings',
                'description' => 'Traditional Provençal fish stew from Marseille.',
                'tags' => ['French', 'Seafood', 'Traditional']
            ],
            [
                'id' => 18,
                'title' => 'Coq au Vin',
                'image' => 'img/recipe/French Coq au Vin.jpg',
                'time' => '3.5 hours',
                'servings' => '4 servings',
                'description' => 'Chicken braised with wine, mushrooms, and bacon in a rich sauce.',
                'tags' => ['French', 'Chicken', 'Classic']
            ]
        ]
    ],
    'vietnam' => [
        'name' => 'Vietnam',
        'description' => ' A Vietnamese cuisine and can be found in households, street stalls, and restaurants.',
        'recipes' => [
            [
                'id' => 19,
                'title' => 'Pho Vietnam',
                'image' => 'img/recipe/pho.jpg',
                'time' => '6 hours',
                'servings' => '4 servings',
                'description' => 'Traditional authentic bone soup noodle from Vietnam ',
                'tags' => ['Vietnam', 'Noodle', 'Traditional']
            ],
            [
                'id' => 20,
                'title' => 'Banh Mi',
                'image' => 'img/recipe/banhmi.jpg',
                'time' => '1 hours',
                'servings' => '1 servings',
                'description' => 'A sandwich consists of one or more meats, accompanying vegetables, and condiments.',
                'tags' => ['Vietnam', 'Sandwich', 'Classic']
            ]
        ]
    ],
    'malaysia' => [
        'name' => 'Malaysia',
        'description' => ' A Malaysian cuisine have vibrant fusion of flavors influenced by Malay, Chinese, Indian, and other Southeast Asian culinary traditions',
        'recipes' => [
            [
                'id' => 25,
                'title' => 'Nasi Lemak',
                'image' => 'img/recipe/ns.jpg',
                'time' => '30 mins',
                'servings' => '2 servings',
                'description' => 'A popular Malay influenced dish',
                'tags' => ['Malaysia', 'Rice', 'Classic']
            ],
            [
                'id' => 26,
                'title' => 'Roti Canai',
                'image' => 'img/recipe/rc.jpg',
                'time' => '20 mins',
                'servings' => '1 servings',
                'description' => 'Flaky flatbread served with savory curry, a Malaysian breakfast favorite.',
                'tags' => ['Malaysia', 'Bread', 'Classic']
            ],
            [
                'id' => 27,
                'title' => 'Penang Hokkien Prawn Noodle',
                'image' => 'img/recipe/hpn.jpg',
                'time' => ' 3 hours',
                'servings' => '5 servings',
                'description' => 'Chinese influenced noodle dish with prawns and rich broth.',
                'tags' => ['Malaysia', 'Noodle', 'Classic']
            ]
        ]
    ],
    'united kingdom' => [
        'name' => 'United Kingdom',
        'description' => ' British cuisine included the regional cuisines of England, Scotland, Wales, and Northern Ireland. ',
        'recipes' => [
            [
                'id' => 32,
                'title' => 'Fish & Chips',
                'image' => 'img/recipe/fc.jpg',
                'time' => '40 mins',
                'servings' => '1 servings',
                'description' => 'Fish & Chips often considered the national dish of the United Kingdom, this dish originated in England in the 19th century.',
                'tags' => ['United Kingdom', 'Fish', 'Tradisional']
            ],
            [
                'id' => 33,
                'title' => 'Cottage Pie',
                'image' => 'img/recipe/pie.jpg',
                'time' => '1 hour 30 mins',
                'servings' => '1 servings',
                'description' => 'Cottage pie is a savoury dish of cooked minced meat topped with mashed potato and baked, formerly also called Sanders or Saunders.',
                'tags' => ['United Kingdom', 'Pastry', 'Classic']
            ],
            [
                'id' => 34,
                'title' => 'Beef Wellington',
                'image' => 'img/recipe/bw.jpg',
                'time' => ' 2 hours',
                'servings' => '1 servings',
                'description' => 'Beef Wellington is a baked steak dish of English origin, made out of fillet steak and duxelles wrapped in shortcrust pastry.',
                'tags' => ['United Kingdom', 'Beef', 'Classic']
            ]
        ]
    ],
    'Portugal' => [
        'name' => 'Portugal',
        'description' => 'Portuguese cuisine is known for its rich flavors, fresh ingredients, and diverse influences from various cultures.',
        'recipes' => [
            [
                'id' => 21,
                'title' => 'Portuguese Egg Tart',
                'image' => 'img/recipe/portugaleggtart.jpg',
                'time' => '20 mins',
                'servings' => '1 serving',
                'description' => 'Creamy custard tart with a flaky pastry crust, a popular Portuguese dessert.',
                'tags' => ['Portuguese', 'Dessert', 'Traditional']
            ],
            [
                'id' => 22,
                'title' => 'Pork Bifana',
                'image' => 'img/recipe/portugalporkbifana.jpg',
                'time' => '50 mins',
                'servings' => '2 servings',
                'description' => 'Marinated pork steak sandwich, a popular Portuguese street food.',
                'tags' => ['Portuguese', 'Pork', 'Street Food']
            ],
            [
                'id' => 23,
                'title' => 'Carne de porco à alentejana ',
                'image' => 'img/recipe/porkwithclams.jpg',
                'time' => '4 hours',
                'servings' => '3 servings',
                'description' => 'Traditional Portuguese dish of marinated pork with clams.',
                'tags' => ['Portuguese', 'Pork', 'Seafood']
            ],
            [
                'id' => 24,
                'title' => 'Arroz de Marisco',
                'image' => 'img/recipe/arrozdemarisco.jpg',
                'time' => '4 hours',
                'servings' => '3 servings',
                'description' => 'Traditional Portuguese seafood rice dish with clams and shrimp.',
                'tags' => ['Portuguese', 'Seafood', 'Rice']
            ]
        ]
    ],
    'southkorea' => [
        'name' => 'South Korea',
        'description' => 'Korean cuisine is known for its bold flavors, vibrant colors, and emphasis on fresh ingredients.',
        'recipes' => [
            [
                'id' => 28,
                'title' => 'Bulgogi',
                'image' => 'img/recipe/bulgogi.jpg',
                'time' => '10 mins',
                'servings' => '3 serving',
                'description' => 'Marinated beef grilled to perfection, a popular Korean dish.',
                'tags' => ['Korean', 'Beef', 'Grilled']
            ],
            [
                'id' => 29,
                'title' => 'Tteokbokki',
                'image' => 'img/recipe/tteokbokki.jpg',
                'time' => '20 mins',
                'servings' => '4 servings',
                'description' => 'Spicy rice cakes in a sweet and spicy sauce, a popular Korean street food.',
                'tags' => ['Korean', 'Street Food', 'Spicy']
            ],
            [
                'id' => 30,
                'title' => 'Samgyetang',
                'image' => 'img/recipe/samgyetang.jpg',
                'time' => '3 hours',
                'servings' => '4 servings',
                'description' => 'Traditional Korean dish of ginseng chicken soup.',
                'tags' => ['Korean', 'Chicken', 'Soup']
            ],
            [
                'id' => 31,
                'title' => 'Korean Fried Chicken',
                'image' => 'img/recipe/koreanfriedchicken.jpg',
                'time' => '15 mins',
                'servings' => '2 servings',
                'description' => 'Crispy double-fried chicken tossed in a sweet and spicy Korean sauce.',
                'tags' => ['Korean', 'Chicken', 'Fried']
            ]
        ]
    ],
    'vietnam' => [
        'name' => 'Vietnam',
        'description' => ' A Vietnamese cuisine and can be found in households, street stalls, and restaurants.',
        'recipes' => [
            [
                'id' => 19,
                'title' => 'Pho Vietnam',
                'image' => 'img/recipe/pho.jpg',
                'time' => '6 hours',
                'servings' => '4 servings',
                'description' => 'Traditional authentic bone soup noodle from Vietnam ',
                'tags' => ['Vietnam', 'Noodle', 'Traditional']
            ],
            [
                'id' => 20,
                'title' => 'Banh Mi',
                'image' => 'img/recipe/banhmi.jpg',
                'time' => '1 hours',
                'servings' => '1 servings',
                'description' => 'A sandwich consists of one or more meats, accompanying vegetables, and condiments.',
                'tags' => ['Vietnam', 'Sandwich', 'Classic']
            ]
        ]
    ],
    'malaysia' => [
        'name' => 'Malaysia',
        'description' => ' A Malaysian cuisine have vibrant fusion of flavors influenced by Malay, Chinese, Indian, and other Southeast Asian culinary traditions',
        'recipes' => [
            [
                'id' => 25,
                'title' => 'Nasi Lemak',
                'image' => 'img/recipe/ns.jpg',
                'time' => '30 mins',
                'servings' => '2 servings',
                'description' => 'A popular Malay influenced dish',
                'tags' => ['Malaysia', 'Rice', 'Classic']
            ],
            [
                'id' => 26,
                'title' => 'Roti Canai',
                'image' => 'img/recipe/rc.jpg',
                'time' => '20 mins',
                'servings' => '1 servings',
                'description' => 'Flaky flatbread served with savory curry, a Malaysian breakfast favorite.',
                'tags' => ['Malaysia', 'Bread', 'Classic']
            ],
            [
                'id' => 27,
                'title' => 'Penang Hokkien Prawn Noodle',
                'image' => 'img/recipe/hpn.jpg',
                'time' => ' 3 hours',
                'servings' => '5 servings',
                'description' => 'Chinese influenced noodle dish with prawns and rich broth.',
                'tags' => ['Malaysia', 'Noodle', 'Classic']
            ]
        ]
    ],
    'united kingdom' => [
        'name' => 'United Kingdom',
        'description' => ' British cuisine included the regional cuisines of England, Scotland, Wales, and Northern Ireland. ',
        'recipes' => [
            [
                'id' => 32,
                'title' => 'Fish & Chips',
                'image' => 'img/recipe/fc.jpg',
                'time' => '40 mins',
                'servings' => '1 servings',
                'description' => 'Fish & Chips often considered the national dish of the United Kingdom, this dish originated in England in the 19th century.',
                'tags' => ['United Kingdom', 'Fish', 'Tradisional']
            ],
            [
                'id' => 33,
                'title' => 'Cottage Pie',
                'image' => 'img/recipe/pie.jpg',
                'time' => '1 hour 30 mins',
                'servings' => '1 servings',
                'description' => 'Cottage pie is a savoury dish of cooked minced meat topped with mashed potato and baked, formerly also called Sanders or Saunders.',
                'tags' => ['United Kingdom', 'Pastry', 'Classic']
            ],
            [
                'id' => 34,
                'title' => 'Beef Wellington',
                'image' => 'img/recipe/bw.jpg',
                'time' => ' 2 hours',
                'servings' => '1 servings',
                'description' => 'Beef Wellington is a baked steak dish of English origin, made out of fillet steak and duxelles wrapped in shortcrust pastry.',
                'tags' => ['United Kingdom', 'Beef', 'Classic']
            ]
        ]
    ],
];

// Get requested country
$country = isset($_GET['country']) ? $_GET['country'] : '';

// Validate country
if (!array_key_exists($country, $countryRecipes)) {
    header("Location: recipes.php");
    exit();
}

// Get country data
$countryData = $countryRecipes[$country];
$countryName = $countryData['name'];
$recipes = $countryData['recipes'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $countryName; ?> Cuisine - Chapter II Recipes</title>
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="index1.html" class="logo">
                <img src="img/Chapter_11.jpeg" alt="Chapter II Recipes">
                <span>Chapter II Recipes</span>
            </a>
            <ul class="nav-links">
                <li><a href="index1.html#home">Home</a></li>
                <li><a href="recipes.php">Recipes</a></li>
                <li><a href="index1.html#countries">Countries</a></li>
                <li><a href="index1.html#about">About</a></li>
                <li><a href="index1.html#contact">Contact</a></li>
                <li><a href="login.html">LogOut</a></li>
            </ul>
            <div class="search-box">
                <input type="text" placeholder="Search recipes...">
                <button><i class="fas fa-search"></i></button>
            </div>
            <div class="mobile-menu">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>

    <!-- Country Header -->
    <section class="country-header">
        <div class="container">
            <h1><?php echo $countryName; ?> Traditional Cuisine</h1>
            <p><?php echo $countryData['description']; ?></p>
        </div>
    </section>

    <!-- Recipes Grid -->
    <section class="country-recipes">
        <div class="container">
            <h2 class="section-title"><?php echo $countryName; ?> Recipes</h2>
            <p class="section-subtitle">Authentic dishes from <?php echo $countryName; ?></p>
            
            <div class="recipes-grid">
                <?php foreach ($recipes as $recipe): ?>
                <div class="recipe-card">
                    <div class="recipe-image">
                        <img src="<?php echo htmlspecialchars($recipe['image']); ?>" alt="<?php echo htmlspecialchars($recipe['title']); ?>">
                    </div>
                    <div class="recipe-content">
                        <h3 class="recipe-title"><?php echo htmlspecialchars($recipe['title']); ?></h3>
                        <div class="recipe-meta">
                            <span><i class="far fa-clock"></i> <?php echo htmlspecialchars($recipe['time']); ?></span>
                            <span><i class="fas fa-utensils"></i> <?php echo htmlspecialchars($recipe['servings']); ?></span>
                        </div>
                        <p class="recipe-description"><?php echo htmlspecialchars($recipe['description']); ?></p>
                        <div class="recipe-tags">
                            <?php foreach ($recipe['tags'] as $tag): ?>
                                <span class="tag"><?php echo htmlspecialchars($tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <a href="recipes.php?id=<?php echo $recipe['id']; ?>" class="btn-gold-outline" style="display: inline-block; margin-top: 15px;">View Recipe</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="back-to-countries">
                <a href="index1.html#countries" class="btn-gold-outline"><i class="fas fa-arrow-left"></i> Back to Countries</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Chapter II</h3>
                    <p>Preserving world culinary heritage</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index1.html#home">Home</a></li>
                        <li><a href="recipes.php">Recipes</a></li>
                        <li><a href="index1.html#countries">Countries</a></li>
                        <li><a href="index1.html#about">About</a></li>
                        <li><a href="index1.html#contact">Contact</a></li>
                        <li><a href="login.html">LogOut</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Help</h3>
                    <ul>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Use</a></li>
                        <li><a href="#">Cookie Policy</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Newsletter</h3>
                    <p>Subscribe for traditional recipes</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your Email Address">
                        <button type="submit"><i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Chapter II Recipes. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="script1.js"></script>
</body>
</html>
