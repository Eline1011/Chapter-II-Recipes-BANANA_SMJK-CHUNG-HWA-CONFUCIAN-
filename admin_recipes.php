<?php
// Set headers
header('Content-Type: text/html; charset=UTF-8');

// Database of traditional recipes
$recipes = [
    [
        'id' => 1,
        'title' => 'Japanese Ramen',
        'image' => 'img/recipe/japaneseramen.jpg',
        'time' => '4 hours',
        'servings' => '4 servings',
        'difficulty' => 'Advanced',
        'description' => 'Authentic Japanese ramen with rich tonkotsu broth, chashu pork, and perfect noodles.',
        'ingredients' => [
            'Pork bones 2kg',
            'Chicken carcasses 1kg',
            'Water 5 liters',
            'Garlic 1 head',
            'Ginger 50g',
            'Green onions 1 bunch',
            'Soy sauce 200ml',
            'Ramen noodles 500g',
            'Chashu pork belly 400g',
            'Soft-boiled eggs 4',
            'Bamboo shoots 100g',
            'Nori seaweed 4 sheets'
        ],
        'instructions' => [
            'Blanch pork bones and chicken carcasses, then rinse.',
            'Simmer bones with water for 12 hours to make broth.',
            'Add aromatics (garlic, ginger, onions) last 2 hours.',
            'Season broth with soy sauce and salt to taste.',
            'Cook noodles separately according to package.',
            'Slice chashu pork and prepare other toppings.',
            'Assemble: noodles in bowl, hot broth, then toppings.'
        ],
        'tags' => ['Japanese', 'Noodles', 'Traditional'],
        'country' => 'Japan',
        'created_at' => '2023-05-15'
    ],
    [
        'id' => 2,
        'title' => 'Italian Risotto alla Milanese',
        'image' => 'img/recipe/italirisotto.jpg',
        'time' => '45 mins',
        'servings' => '4 servings',
        'difficulty' => 'Medium',
        'description' => 'Creamy Italian risotto flavored with saffron and parmesan cheese.',
        'ingredients' => [
            'Arborio rice 400g',
            'Chicken or vegetable stock 1.5 liters',
            'White wine 150ml',
            'Shallots 2 (finely chopped)',
            'Butter 50g',
            'Olive oil 2 tbsp',
            'Saffron threads 1/2 tsp',
            'Parmesan cheese 100g (grated)',
            'Salt and pepper to taste'
        ],
        'instructions' => [
            'Heat stock and keep warm. Infuse saffron in 1/2 cup hot stock.',
            'Sauté shallots in butter and oil until soft but not brown.',
            'Add rice and stir to coat grains with fat (toast for 2 mins).',
            'Add wine and stir until absorbed.',
            'Begin adding hot stock, one ladle at a time, stirring constantly.',
            'When rice is almost done (about 18 mins), add saffron infusion.',
            'Remove from heat, stir in remaining butter and parmesan.',
            'Cover and let rest 2 mins before serving.'
        ],
        'tags' => ['Italian', 'Rice', 'Traditional'],
        'country' => 'Italy',
        'created_at' => '2023-06-20'
    ],
    // More traditional recipes...
    [
        'id' => 7,
        'title' => 'Mexican Mole Poblano',
        'image' => 'img/recipe/maxicanmolepoblano.jpg',
        'time' => '3 hours',
        'servings' => '6 servings',
        'difficulty' => 'Advanced',
        'description' => 'Complex sauce with chocolate and chilies served over tender chicken.',
        'ingredients' => [
            'Chicken pieces 1.5kg',
            'Dried ancho chilies 5',
            'Dried pasilla chilies 3',
            'Dried mulato chilies 2',
            'Tomatoes 3',
            'Tomatillos 3',
            'Onion 1 (quartered)',
            'Garlic 6 cloves',
            'Raisins 1/4 cup',
            'Almonds 1/4 cup',
            'Sesame seeds 2 tbsp',
            'Mexican chocolate 100g',
            'Cinnamon stick 1',
            'Cloves 5',
            'Cumin 1 tsp',
            'Chicken stock 1 liter',
            'Tortillas 2',
            'Salt to taste'
        ],
        'instructions' => [
            'Toast chilies briefly, then soak in hot water for 30 mins.',
            'Roast tomatoes, tomatillos, onion and garlic until charred.',
            'Toast spices, nuts and seeds separately.',
            'Blend all ingredients (except chicken) with some stock until smooth.',
            'Strain sauce into pot and simmer for 1 hour, stirring frequently.',
            'Season chicken with salt and brown in oil, then add to sauce.',
            'Simmer gently for 1 hour until chicken is tender.',
            'Serve with rice and warm tortillas.'
        ],
        'tags' => ['Mexican', 'Main', 'Traditional'],
        'country' => 'Mexico',
        'created_at' => '2023-07-10'
    ],
    [
        'id' => 8,
        'title' => 'French Bouillabaisse',
        'image' => 'img/recipe/frenchbouillabaisse.jpg',
        'time' => '2 hours',
        'servings' => '6 servings',
        'difficulty' => 'Medium',
        'description' => 'Traditional Provençal fish stew from Marseille.',
        'ingredients' => [
            'Mixed fish (monkfish, sea bass, red mullet) 1.5kg',
            'Mussels 1kg',
            'Fennel bulb 1 (sliced)',
            'Onion 1 (sliced)',
            'Leek 1 (white part only, sliced)',
            'Garlic 4 cloves (minced)',
            'Tomatoes 4 (peeled and chopped)',
            'Orange peel 1 strip',
            'Saffron threads 1/2 tsp',
            'Olive oil 1/4 cup',
            'Fish stock 1.5 liters',
            'White wine 200ml',
            'Bay leaves 2',
            'Thyme 1 tsp',
            'Rouille sauce (for serving)',
            'Baguette (for serving)'
        ],
        'instructions' => [
            'Clean and cut fish into large chunks, scrub mussels.',
            'Sauté vegetables in olive oil until soft.',
            'Add tomatoes, orange peel, herbs and saffron, cook 5 mins.',
            'Add wine and reduce by half, then add stock and bring to boil.',
            'Add firm fish first, then delicate fish after 10 mins.',
            'Add mussels last and cook until they open.',
            'Discard any unopened mussels and orange peel.',
            'Serve with rouille spread on toasted baguette slices.'
        ],
        'tags' => ['French', 'Seafood', 'Traditional'],
        'country' => 'France',
        'created_at' => '2023-08-05'
    ]
    [
        'id' => 19,
        'title' => 'Vietnam Pho',
        'image' => 'img/recipe/pho.jpg',
        'time' => '6 hours',
        'servings' => '4 servings',
        'difficulty' => 'Medium',
        'description' => 'Traditional authentic bone soup noodle from Vietnam',
        'ingredients' => [
            'Brisket 1.5kg',
            'Meaty bones 1kg',
            'Marrow bones 1kg',
            'Spices (cinnamon, cardamon, coriander and star anise)',
            'Ginger 1 piece',
            'Onion 1 bulb',
            'Rock sugar 50g ',
            'Salt 40g ',
            'Fish sauce 2 tsp',
            'Green Onion (greens only) ',
            'Fresh herb (Basil leaves, cilantro and mint leaves',
            'Rice noodles (100g per serving)',
            'Siracha hot sause',
            'Sliced chilies (accord to liking)',
            'Lime wedges (1/2 per serving)',
        ],
        'instructions' => [
            'Place a large dry pot over medium heat add the onion halves and ginger pieces and cook for 4 minutes.',
            'Add the broth, water, coriander, clove, fish sauce, hoisin sauce, soy sauce, chili garlic paste, cinnamon stick and a pinch of fresh cracked salt and pepper to the pot. Bring to a slow boil, then reduce heat and simmer for 30 minutes or more.',
            'Prepare rice noodles according to package instructions. Once soft, drain, rinse and set aside.',
            'Ready the garnishes in individual small bowls for serving: cilantro, basil, green onions, bean sprouts, lime wedges and sliced chilies.',
            '1-5 minutes before the broth is done cooking, add desired meat to the broth to cook, just until done',
            'Discard the ginger, clove, cinnamon stick and onion pieces from the pot.',
            'Add cooked rice noodles to individual bowls and ladle hot broth over the top. Pile high with your favorite garnishes.',
        ],
        'tags' => ['Vietnam', 'Noodle', 'Traditional'],
        'country' => 'Vietnam',
        'created_at' => '2023-08-13'
    ],
      [
        'id' => 20,
        'title' => 'Banh Mi',
        'image' => 'img/recipe/banhmi.jpg',
        'time' => '1 hours',
        'servings' => '1 servings',
        'difficulty' => 'Easy',
        'description' => 'A sandwich consists of one or more meats, accompanying vegetables, and condiments.',
        'ingredients' => [
            'Baguette 1 (crisp, split lengthwise)',
            'Roast pork or grilled chicken 100g',
            'Pâté 2 tbsp',
            'Mayonnaise 2 tbsp',
            'Pickled carrots and daikon 1/4 cup',
            'Cucumber slices 4',
            'Fresh cilantro sprigs',
            'Sliced chilies (to taste)',
            'Soy sauce or Maggi seasoning (optional)',
        ],
        'instructions' => [
            'Split the baguette lengthwise and lightly toast if desired.',
            'Spread mayonnaise and pâté on both sides of the bread.',
            'Layer the roast pork or grilled chicken, pickled carrots and daikon, cucumber slices, and cilantro.',
            'Add sliced chilies and a splash of soy sauce or Maggi seasoning if you like.',
            'Close the sandwich, press gently, and serve immediately.',
        ],
        'tags' => ['Vietnam', 'Sandwich', 'Classic'],
        'country' => 'Vietnam',
        'created_at' => '2023-08-13'
    ],
    [
        'id' => 25,
        'title' => 'Nasi Lemak',
        'image' => 'img/recipe/ns.jpg',
        'time' => '30 mins',
        'servings' => '2 servings',
        'difficulty' => 'Easy',
        'description' => 'A popular Malay influenced dish',
        'ingredients' => [
            'Coconut milk rice 2 cups',
            'Pandan leaves 2 (knotted)',
            'Eggs 2 (hard-boiled)',
            'Sambal chili paste 1/2 cup',
            'Fried anchovies 1/2 cup',
            'Roasted peanuts 1/4 cup',
            'Cucumber slices 1/2 cup',
            'Chicken curry or rendang (optional)',
            'Salt to taste',
        ],
        'instructions' => [
            'Rinse the rice and cook with coconut milk, pandan leaves, and a pinch of salt until fragrant and fluffy.',
            'Prepare the sambal chili paste by sautéing onions, garlic, and chilies, then simmer with tamarind and anchovies.',
            'Arrange the cooked rice on a plate and top with hard-boiled eggs, fried anchovies, roasted peanuts, and cucumber slices.',
            'Serve with sambal chili paste and optional chicken curry or rendang on the side.',
        ],
        'tags' => ['Malaysia', 'Rice', 'Classic'],
        'country' => 'Malaysia',
        'created_at' => '2023-08-13'
    ],
      [
        'id' => 26,
        'title' => 'Roti Canai',
        'image' => 'img/recipe/rc.jpg',
        'time' => '20 mins',
        'servings' => '1 servings',
        'difficulty' => 'Medium',
        'description' => 'Flaky flatbread served with savory curry, a Malaysian breakfast favorite.',
        'ingredients' => [
            'Flour 2 cups',
            'Chicken or beef curry 1 bowl',
            'Potato (cubed, in curry)',
            'Onion (sliced, in curry)',
            'Curry leaves (optional)',
            'Salt to taste',
        ],
        'instructions' => [
            'To make the dough: Combine flour, water, salt, and a little condensed milk. Knead until smooth and elastic.',
            'Divide the dough into small balls, coat with oil, and let rest for at least 2 hours.',
            'Flatten and stretch each ball into a thin sheet, then fold and coil to form layers.',
            'Heat a non-stick pan over medium heat and cook the roti canai until golden and flaky on both sides.',
            'In a separate pot, simmer the curry with potatoes, onions, and meat until tender and fragrant.',
            'Serve the hot roti canai on a plate and ladle the curry over or alongside for dipping.',
        ],
        'tags' => ['Malaysia', 'Bread', 'Classic'],
        'country' => 'Malaysia',
        'created_at' => '2023-08-13'
    ],
      [
        'id' => 27,
        'title' => 'Penang Hokkien Prawn Noodle',
        'image' => 'img/recipe/hpn.jpg',
        'time' => '3 hours',
        'servings' => '5 servings',
        'difficulty' => 'Medium',
        'description' => 'Chinese influenced noodle dish with prawns and rich broth.',
        'ingredients' => [
            'Yellow noodles 300g',
            'Rice vermicelli 200g',
            'Prawns (with shells) 400g',
            'Pork ribs 300g',
            'Pork bones 300g',
            'Water 2 liters',
            'Garlic 4 cloves',
            'Shallots 4',
            'Dried anchovies 50g',
            'Chili paste 2 tbsp',
            'Soy sauce 2 tbsp',
            'Salt to taste',
            'Bean sprouts 1 cup',
            'Hard-boiled eggs 2',
            'Fried shallots 2 tbsp',
            'Sliced red chilies (to taste)',
            'Spring onions (chopped)',
            'Fried lard bits (optional)',
            'Fish cake (sliced, optional)',
            'Kangkung (water spinach, optional)',
            'Salt to taste',
        ],
        'instructions' => [
            'Prepare the ingredients: Peel and devein the prawns, reserving the shells. Rinse and soak the dried anchovies. Wash and slice the shallots and garlic. Clean and chop the spring onions, bean sprouts, and chilies. Slice the fish cake and hard-boiled eggs. Wash and cut the kangkung (water spinach) if using.',
            'Prepare the prawn broth: In a large pot, add pork ribs, pork bones, prawn shells, garlic, shallots, and dried anchovies to 2 liters of water. Bring to a boil, then simmer for 2 hours. Strain the broth and discard solids.',
            'Cook the prawns in the strained broth until just pink, then remove and set aside.',
            'Prepare the chili paste: Sauté chili paste in a pan with a little oil until fragrant, then add to the broth along with soy sauce and salt to taste.',
            'Cook the noodles: Boil yellow noodles and rice vermicelli separately according to package instructions. Drain and set aside.',
            'To serve: Place noodles in bowls, top with prawns, pork slices, bean sprouts, fish cake, hard-boiled eggs, fried shallots, spring onions, fried lard bits, kangkung, and sliced chilies as desired. Ladle hot prawn broth over and serve immediately.'
        ],
        'tags' => ['Malaysia', 'Noodle', 'Classic'],
        'country' => 'Malaysia',
        'created_at' => '2023-08-13'
    ],
    [
        'id' => 32,
        'title' => 'Fish & Chips',
        'image' => 'img/recipe/fc.jpg',
        'time' => '40 mins',
        'servings' => '1 servings',
        'difficulty' => 'Easy',
        'description' => 'Fish & Chips often considered the national dish of the United Kingdom, this dish originated in England in the 19th century.',
        'ingredients' => [
            'White fish fillets (cod, haddock, or pollock) 200g',
            'Potatoes (for chips) 2 large',
            'All-purpose flour 1 cup',
            'Cornstarch 1/4 cup',
            'Baking powder 1 tsp',
            'Salt 1/2 tsp',
            'Cold sparkling water 1 cup',
            'Vegetable oil (for frying)',
            'Malt vinegar (for serving)',
            'Tartar sauce (for serving)',
            'Lemon wedges (for serving)',
        ],
        'instructions' => [
            'Prepare the chips: Peel the potatoes and cut them into thick strips. Rinse in cold water to remove excess starch, then pat dry thoroughly with paper towels.',
            'Heat vegetable oil in a deep fryer or large pot to 160°C (320°F). Fry the chips in batches for 3-4 minutes until just tender but not browned. Remove and drain on paper towels.',
            'Increase the oil temperature to 190°C (375°F) for the final fry.',
            'Make the batter: In a bowl, whisk together flour, cornstarch, baking powder, and salt. Gradually add cold sparkling water, whisking until you have a smooth, thick batter.',
            'Pat the fish fillets dry and season lightly with salt.',
            'Dip each fillet into the batter, allowing excess to drip off.',
            'Carefully lower the battered fish into the hot oil. Fry for 5-7 minutes, turning once, until golden brown and crispy. Remove and drain on paper towels.',
            'Return the chips to the hot oil and fry for another 2-3 minutes until golden and crisp. Drain well.',
            'Serve the hot fish and chips on a plate. Add lemon wedges, tartar sauce, and malt vinegar on the side for dipping and drizzling.',
        ],
        'tags' => ['United Kingdom', 'Fish', 'Traditional'],
        'country' => 'United Kingdom',
        'created_at' => '2023-08-13'
    ],
    [
        'id' => 33,
        'title' => 'Cottage Pie',
        'image' => 'img/recipe/pie.jpg',
        'time' => '1 hour 30 mins',
        'servings' => '1 servings',
        'difficulty' => 'Medium',
        'description' => 'Cottage pie is a savoury dish of cooked minced meat topped with mashed potato and baked, formerly also called Sanders or Saunders.',
        'ingredients' => [
            'Minced beef or lamb 400g',
            'Onion 1 (chopped)',
            'Carrot 1 (diced)',
            'Celery stalk 1 (diced)',
            'Garlic 2 cloves (minced)',
            'Tomato paste 2 tbsp',
            'Beef stock 250ml',
            'Worcestershire sauce 1 tbsp',
            'Thyme 1 tsp',
            'Salt and pepper to taste',
            'Potatoes 500g (peeled and chopped)',
            'Butter 50g',
            'Milk 100ml',
            'Cheddar cheese 50g (grated, optional)',
            'Potatoes (for chips) 2 large',
            'All-purpose flour 1 cup',
            'Cornstarch 1/4 cup',
            'Baking powder 1 tsp',
            'Salt 1/2 tsp',
            'Cold sparkling water 1 cup',
            'Vegetable oil (for frying)',
            'Malt vinegar (for serving)',
            'Tartar sauce (for serving)',
            'Lemon wedges (for serving)',
        ],
        'instructions' => [
            'Cook the minced meat with chopped onion, carrot, celery, and garlic until browned. Stir in tomato paste, beef stock, Worcestershire sauce, thyme, salt, and pepper. Simmer until thickened.',
            'Boil potatoes until tender, then mash with butter and milk. Season with salt and pepper.',
            'Increase the oil temperature to 190°C (375°F) for the final fry.'
        ],
        'tags' => ['United Kingdom', 'Pastry', 'Classic'],
        'country' => 'United Kingdom',
        'created_at' => '2023-08-13'
    ],
    [
        'id' => 34,
        'title' => 'Beef Wellington',
        'image' => 'img/recipe/bw.jpg',
        'time' => '2 hours',
        'servings' => '1 servings',
        'difficulty' => 'Difficult',
        'description' => 'Beef Wellington is a baked steak dish of English origin, made out of fillet steak and duxelles wrapped in shortcrust pastry.',
        'ingredients' => [
            'Beef tenderloin 400g',
            'Mushroom duxelles 200g',
            'Parma ham 6 slices',
            'Puff pastry 1 sheet',
            'Egg yolk 1 (beaten, for glazing)',
            'English mustard 2 tbsp',
            'Salt and pepper to taste',
            'Onion 1 (chopped)',
            'Carrot 1 (diced)',
            'Celery stalk 1 (diced)',
            'Garlic 2 cloves (minced)',
            'Tomato paste 2 tbsp',
            'Beef stock 250ml',
            'Worcestershire sauce 1 tbsp',
            'Thyme 1 tsp',
            'Salt and pepper to taste',
            'Potatoes 500g (peeled and chopped)',
            'Butter 50g',
            'Milk 100ml',
            'Cheddar cheese 50g (grated, optional)',
            'Potatoes (for chips) 2 large',
            'All-purpose flour 1 cup',
            'Cornstarch 1/4 cup',
            'Baking powder 1 tsp',
            'Salt 1/2 tsp',
            'Cold sparkling water 1 cup',
            'Vegetable oil (for frying)',
            'Malt vinegar (for serving)',
            'Tartar sauce (for serving)',
            'Lemon wedges (for serving)',
        ],
        'instructions' => [
            'Season the beef tenderloin with salt and pepper, then sear in a hot pan until browned on all sides. Brush with English mustard and let cool.',
            'Prepare the mushroom duxelles by finely chopping mushrooms and sautéing with onion, garlic, and thyme until moisture evaporates. Cool completely.',
            'Lay out Parma ham slices on cling film, spread the mushroom duxelles over, and place the beef on top. Roll tightly to wrap the beef and chill for 15 minutes.',
            'Roll out puff pastry, unwrap the beef from the ham and mushroom layer, and place in the center of the pastry. Wrap and seal the edges, then chill for 15 minutes.',
            'Brush the pastry with beaten egg yolk. Score the top lightly for decoration.',
            'Bake in a preheated oven at 200°C (390°F) for 35-40 minutes until golden brown. Rest for 10 minutes before slicing and serving.',
            'Boil potatoes until tender, then mash with butter and milk. Season with salt and pepper.',
        ],
        'tags' => ['United Kingdom', 'Beef', 'Classic'],
        'country' => 'United Kingdom',
        'created_at' => '2023-08-13'
     ],
    [
        'id' => 21,
        'title' => 'Portuguese Egg Tart',
        'image' => 'img/recipe/portugaleggtart.jpg',
        'time' => '20mins',
        'servings' => '6 servings',
        'difficulty' => 'Medium',
        'description' => 'Traditional Portuguese custard tart with a flaky crust.',
        'ingredients' => [
            'Puff pastry 1 sheet',
            'Eggs 6',
            'Sugar 150g',
            'Milk 500ml',
            'Heavy cream 200ml',
            'Vanilla extract 1 tsp',
            'Cinnamon 1/2 tsp',
            'Lemon zest 1 tsp',
            'Flour 2 tbsp (for dusting)',
            'Powdered sugar (for serving)'
        ],
        'instructions' => [
            'Preheat oven to 220°C (428°F).',
            'Roll out puff pastry and line tart pan.',
            'In a bowl, whisk together eggs, sugar, milk, cream, vanilla, cinnamon, and lemon zest.',
            'Pour filling into pastry shell and bake for 15-20 mins until set.',
            'Let cool, then dust with powdered sugar before serving.'
        ],
        'tags' => ['Portuguese', 'Dessert', 'Traditional'],
        'country' => 'Portugal',
        'created_at' => '2023-08-05'
        ],
        [
        'id' => 22,
        'title' => 'Pork Bifana',
        'image' => 'img/recipe/portugalporkbifana.jpg',
        'time' => '50mins',
        'servings' => '2 servings',
        'difficulty' => 'Medium',
        'description' => 'Traditional Portuguese sandwich of marinated pork cutlet.',
        'ingredients' => [
            'Pork loin steaks 2 (about 150g each)',
            'Garlic 2 cloves (minced)',
            'Paprika 1 tsp',
            'White wine 100ml',
            'Olive oil 2 tbsp',
            'Salt and pepper (to taste)',
            'Crusty bread rolls (for serving)',
            'Mustard (for serving)'
        ],
        'instructions' => [
            'In a bowl, mix garlic, paprika, white wine, olive oil, salt, and pepper to create a marinade.',
            'Add pork loin steaks to the marinade and let sit for at least 30 mins.',
            'Grill or pan-fry the marinated pork until cooked through.',
            'Serve the pork in crusty bread rolls with mustard.'
        ],
        'tags' => ['Portuguese', 'Pork', 'Sandwich'],
        'country' => 'Portugal',
        'created_at' => '2023-08-05'
    ],
     [
        'id' => 23,
        'title' => 'Carne de porco à alentejana',
        'image' => 'img/recipe/porkwithclams.jpg',
        'time' => '4 hours',
        'servings' => '3 servings',
        'difficulty' => 'Medium',
        'description' => 'Traditional Portuguese dish of marinated pork with clams.',
        'ingredients' => [
            'Pork shoulder 500g (cut into chunks)',
            'Clams 300g (cleaned)',
            'Garlic 4 cloves (minced)',
            'Onion 1 (chopped)',
            'Paprika 1 tsp',
            'White wine 200ml',
            'Olive oil 3 tbsp',
            'Salt and pepper (to taste)',
            'Fresh coriander (for garnish)'
        ],
        'instructions' => [
            'In a large pot, heat olive oil over medium heat.',
            'Add garlic and onion, sauté until translucent.',
            'Stir in paprika, then add pork chunks and brown on all sides.',
            'Pour in white wine, scraping up any browned bits.',
            'Add clams, cover, and cook until clams open and pork is tender.',
            'Season with salt, pepper, and garnish with coriander before serving.'
        ],
        'tags' => ['Portuguese', 'Pork', 'Seafood'],
        'country' => 'Portugal',
        'created_at' => '2023-08-05'
    ],
    [
        'id' => 24,
        'title' => 'Arroz de Marisco',
        'image' => 'img/recipe/arrozdemarisco.jpg',
        'time' => '1 hour',
        'servings' => '4 servings',
        'difficulty' => 'Medium',
        'description' => 'Traditional Portuguese seafood rice dish with clams and shrimp.',
        'ingredients' => [
            'Arborio rice 300g',
            'Clams 300g (cleaned)',
            'Garlic 4 cloves (minced)',
            'Onion 1 (chopped)',
            'Paprika 1 tsp',
            'White wine 200ml',
            'Olive oil 3 tbsp',
            'Salt and pepper (to taste)',
            'Fresh coriander (for garnish)'
        ],
        'instructions' => [
            'In a large pot, heat olive oil over medium heat.',
            'Add garlic and onion, sauté until translucent.',
            'Stir in paprika, then add rice and toast for 2 minutes.',
            'Pour in white wine, scraping up any browned bits.',
            'Add clams, cover, and cook until clams open and rice is tender.',
            'Season with salt, pepper, and garnish with coriander before serving.'
        ],
        'tags' => ['Portuguese', 'Seafood', 'Rice'],
        'country' => 'Portugal',
        'created_at' => '2023-08-05'
    ],
    [
        'id' => 28,
        'title' => 'Bulgogi',
        'image' => 'img/recipe/bulgogi.jpg',
        'time' => '10 mins',
        'servings' => '2 servings',
        'difficulty' => 'Easy',
        'description' => 'Korean marinated beef stir-fried with vegetables.',
        'ingredients' => [
            'Beef sirloin 300g (thinly sliced)',
            'Soy sauce 3 tbsp',
            'Sugar 1 tbsp',
            'Sesame oil 1 tbsp',
            'Garlic 3 cloves (minced)',
            'Ginger 1 slice (minced)',
            'Onion 1 (sliced)',
            'Carrot 1/2 (julienned)',
            'Green onions 2 (sliced)',
            'Sesame seeds (for garnish)'
        ],
        'instructions' => [
           'In a bowl, mix soy sauce, sugar, sesame oil, garlic, and ginger to make the marinade.',
           'Add beef slices to the marinade and let sit for at least 30 minutes.',
           'Heat a pan over medium-high heat and stir-fry the marinated beef until browned.',
           'Add onion, carrot, and green onions, and cook until vegetables are tender.',
           'Sprinkle with sesame seeds before serving.'
        ],
        'tags' => ['Korean', 'Beef', 'Stir-fry'],
        'country' => 'South Korea',
        'created_at' => '2023-08-05'
    ],
    [
        'id' => 29,
        'title' => 'Tteokbokki',
        'image' => 'img/recipe/tteokbokki.jpg',
        'time' => '20 mins',
        'servings' => '2 servings',
        'difficulty' => 'Easy',
        'description' => 'Spicy and chewy rice cakes stir-fried with fish cakes and vegetables.',
        'ingredients' => [
            'Tteok (Korean rice cakes) 300g',
            'Fish cakes 100g (sliced)',
            'Cabbage 1 cup (chopped)',
            'Carrot 1/2 (julienned)',
            'Green onions 2 (sliced)',
            'Gochujang (Korean chili paste) 2 tbsp',
            'Soy sauce 1 tbsp',
            'Sugar 1 tbsp',
            'Sesame oil 1 tsp',
            'Water 2 cups',
            'Sesame seeds (for garnish)'
        ],
        'instructions' => [
            'Pat chicken wings dry and season with salt and pepper.',
            'Coat wings evenly with cornstarch.',
            'Heat vegetable oil in a deep pan and fry wings until golden and crispy. Remove and drain.',
            'Double-fry wings for extra crispiness, then drain again.',
            'In a saucepan, combine gochujang, soy sauce, honey, brown sugar, garlic, and rice vinegar. Simmer until slightly thickened.',
            'Toss fried wings in the sauce until well coated.',
            'Garnish with sesame seeds and sliced green onions before serving.'
        ],
        'tags' => ['Korean', 'Chicken', 'Fried', 'Spicy', 'Appetizer'],
        'country' => 'South Korea',
        'created_at' => '2023-08-05'
    ],
    [
        'id' => 30,
        'title' => 'Samgyetang',
        'image' => 'img/recipe/samgyetang.jpg',
        'time' => '3 hour',
        'servings' => '2 servings',
        'difficulty' => 'Easy',
        'description' => 'Korean ginseng chicken soup with a whole young chicken stuffed with rice and ginseng.',
        'ingredients' => [
            'Young chicken 1 (about 1kg)',
            'Glutinous rice 1/2 cup (soaked for 2 hours)',
            'Ginseng 1-2 roots (fresh or dried)',
            'Garlic 5 cloves (whole)',
            'Ginger 1 slice (about 1 inch)',
            'Water 8 cups',
            'Salt to taste',
            'Green onions (for garnish)'
        ],
        'instructions' => [
            'Rinse the glutinous rice under cold water until the water runs clear, then soak it in water for 2 hours.',
            'In a large pot, bring 8 cups of water to a boil.',
            'Stuff the young chicken with soaked glutinous rice and ginseng roots.',
            'Add the stuffed chicken, garlic, ginger, and salt to the boiling water.',
            'Reduce heat to low and simmer for 1 hour, skimming off any foam that rises to the surface.',
            'Once the chicken is cooked through, remove it from the pot and let it rest for a few minutes.',
            'Serve the soup hot, garnished with green onions.'
        ],
        'tags' => ['Korean', 'Chicken', 'Soup', 'Traditional'],
        'country' => 'South Korea',
        'created_at' => '2023-08-05'
    ],
     [
        'id' => 31,
        'title' => 'Korean Fried Chicken',
        'image' => 'img/recipe/koreanfriedchicken.jpg',
        'time' => '15 mins',
        'servings' => '2 servings',
        'difficulty' => 'Easy',
        'description' => 'Crispy and flavorful Korean fried chicken coated in a sweet and spicy sauce.',
        'ingredients' => [
            'Chicken wings 1kg',
            'Cornstarch 1 cup',
            'Salt 1 tsp',
            'Black pepper 1/2 tsp',
            'Vegetable oil (for frying)',
            'Gochujang (Korean chili paste) 3 tbsp',
            'Soy sauce 2 tbsp',
            'Honey 2 tbsp',
            'Brown sugar 2 tbsp',
            'Garlic 3 cloves (minced)',
            'Rice vinegar 1 tbsp',
            'Sesame seeds (for garnish)',
            'Green onions (sliced, for garnish)'
        ],
        'instructions' => [
            'Pat chicken wings dry and season with salt and pepper.',
            'Coat wings evenly with cornstarch.',
            'Heat vegetable oil in a deep pan and fry wings until golden and crispy. Remove and drain.',
            'Double-fry wings for extra crispiness, then drain again.',
            'In a saucepan, combine gochujang, soy sauce, honey, brown sugar, garlic, and rice vinegar. Simmer until slightly thickened.',
            'Toss fried wings in the sauce until well coated.',
            'Garnish with sesame seeds and sliced green onions before serving.'
        ],
        'tags' => ['Korean', 'Chicken', 'Fried', 'Spicy', 'Appetizer'],
        'country' => 'South Korea',
        'created_at' => '2023-08-05'
    ],
];

// Get requested recipe ID
$recipeId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Find specific recipe
$recipe = null;
if ($recipeId > 0) {
    foreach ($recipes as $item) {
        if ($item['id'] === $recipeId) {
            $recipe = $item;
            break;
        }
    }
}

// If no ID specified or recipe not found, show all recipes list
if (!$recipe) {
    displayRecipeList($recipes);
} else {
    displayRecipeDetail($recipe);
}

// Display recipe list
function displayRecipeList($recipes) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>All Traditional Recipes - Chapter II</title>
        <link rel="stylesheet" href="style1.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    </head>
    <body>
        <!-- Navigation -->
        <nav class="navbar">
            <div class="container">
                <a href="admin_index.html" class="logo">
                    <img src="img/Chapter_11.jpeg" alt="Chapter II Recipes">
                    <span>Chapter II Recipes</span>
                </a>
                <ul class="nav-links">
                    <li><a href="admin_index.html#home">Home</a></li>
                    <li><a href="admin_recipes.php">Recipes</a></li>
                    <li><a href="admin_index.html#countries">Countries</a></li>
                    <li><a href="admin_index.html#about">About</a></li>
                    <li><a href="admin_index.html#contact">Contact</a></li>
                    <li><a href="login.html">LogOut</a></li>
                    <li><a href="admin.php">Admin</a></li>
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

        <!-- Recipe List -->
        <section class="all-recipes">
            <div class="container">
                <h2 class="section-title">Traditional Recipes</h2>
                <p class="section-subtitle">Authentic dishes from around the world</p>
                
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
                                <span><i class="fas fa-globe"></i> <?php echo htmlspecialchars($recipe['country']); ?></span>
                            </div>
                            <p class="recipe-description"><?php echo htmlspecialchars($recipe['description']); ?></p>
                            <div class="recipe-tags">
                                <?php foreach ($recipe['tags'] as $tag): ?>
                                    <span class="tag"><?php echo htmlspecialchars($tag); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <a href="admin_recipes.php?id=<?php echo $recipe['id']; ?>" class="btn-gold-outline" style="display: inline-block; margin-top: 15px;">View Recipe</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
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
                            <li><a href="admin_index.html#home">Home</a></li>
                            <li><a href="admin_recipes.php">Recipes</a></li>
                            <li><a href="admin_index.html#countries">Countries</a></li>
                            <li><a href="admin_index.html#about">About</a></li>
                            <li><a href="admin_index.html#contact">Contact</a></li>
                            <li><a href="login.html">LogOut</a></li>
                            <li><a href="admin.php">Admin</a></li>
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
                    <p>&copy; 2025 Chapter II Recipes. </p>
                </div>
            </div>
        </footer>

        <script src="script1.js"></script>
    </body>
    </html>
    <?php
}

// Display recipe detail
function displayRecipeDetail($recipe) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($recipe['title']); ?> - Chapter II Recipes</title>
        <link rel="stylesheet" href="style1.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    </head>
    <body>
        <!-- Navigation -->
        <nav class="navbar">
            <div class="container">
                <a href="admin_index.html" class="logo">
                    <img src="img/Chapter_11.jpeg" alt="Chapter II Recipes">
                    <span>Chapter II Recipes</span>
                </a>
                <ul class="nav-links">
                    <li><a href="admin_index.html#home">Home</a></li>
                    <li><a href="admin_recipes.php">Recipes</a></li>
                    <li><a href="admin_index.html#countries">Countries</a></li>
                    <li><a href="admin_index.html#about">About</a></li>
                    <li><a href="admin_index.html#contact">Contact</a></li>
                    <li><a href="login.html">LogOut</a></li>
                    <li><a href="admin.php">Admin</a></li>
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

        <!-- Recipe Detail -->
        <section class="recipe-detail">
            <div class="container">
                <div class="recipe-header">
                    <h1 class="recipe-title"><?php echo htmlspecialchars($recipe['title']); ?></h1>
                    <div class="recipe-meta">
                        <span><i class="far fa-clock"></i> Prep Time: <?php echo htmlspecialchars($recipe['time']); ?></span>
                        <span><i class="fas fa-utensils"></i> Servings: <?php echo htmlspecialchars($recipe['servings']); ?></span>
                        <span><i class="fas fa-signal"></i> Difficulty: <?php echo htmlspecialchars($recipe['difficulty']); ?></span>
                        <span><i class="fas fa-globe"></i> Origin: <?php echo htmlspecialchars($recipe['country']); ?></span>
                    </div>
                    <div class="recipe-tags">
                        <?php foreach ($recipe['tags'] as $tag): ?>
                            <span class="tag"><?php echo htmlspecialchars($tag); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="recipe-content">
                    <div class="recipe-image">
                        <img src="<?php echo htmlspecialchars($recipe['image']); ?>" alt="<?php echo htmlspecialchars($recipe['title']); ?>">
                    </div>
                    
                    <div class="recipe-description">
                        <h3>About This Dish</h3>
                        <p><?php echo htmlspecialchars($recipe['description']); ?></p>
                        <p><strong>Origin:</strong> <?php echo htmlspecialchars($recipe['country']); ?></p>
                    </div>
                    
                    <div class="recipe-ingredients">
                        <h3>Ingredients</h3>
                        <ul>
                            <?php foreach ($recipe['ingredients'] as $ingredient): ?>
                                <li><?php echo htmlspecialchars($ingredient); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <div class="recipe-instructions">
                        <h3>Instructions</h3>
                        <ol>
                            <?php foreach ($recipe['instructions'] as $instruction): ?>
                                <li><?php echo htmlspecialchars($instruction); ?></li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                </div>
                
                <div class="recipe-actions">
                    <a href="country.php?country=<?php echo strtolower($recipe['country']); ?>" class="btn-gold-outline">
                        <i class="fas fa-arrow-left"></i> More <?php echo htmlspecialchars($recipe['country']); ?> Recipes
                    </a>
                    <button class="btn-gold" id="print-recipe"><i class="fas fa-print"></i> Print Recipe</button>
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
                            <li><a href="admin_index.html#home">Home</a></li>
                            <li><a href="admin_recipes.php">Recipes</a></li>
                            <li><a href="admin_index.html#countries">Countries</a></li>
                            <li><a href="admin_index.html#about">About</a></li>
                            <li><a href="admin_index.html#contact">Contact</a></li>
                            <li><a href="login.html">LogOut</a></li>
                            <li><a href="admin.php">Admin</a></li>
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
                    <p>&copy; 2025 Chapter II Recipes.</p>
                </div>
            </div>
        </footer>

        <script src="script1.js"></script>
        <script>
            // Print recipe functionality
            document.getElementById('print-recipe').addEventListener('click', function() {
                window.print();
            });
        </script>
    </body>
    </html>
    <?php
}
?>