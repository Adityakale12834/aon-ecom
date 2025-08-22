<?php
try {
    require_once("includes/db.inc.php");
    $query = "SELECT * FROM products LEFT JOIN offers ON offers.product_id = products.product_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Listing | Kommerce</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        :root {
            /* colors */
            --spanish-gray: hsl(0, 0%, 60%);
            --sonic-silver: hsl(0, 0%, 47%);
            --eerie-black: hsl(0, 0%, 13%);
            --salmon-pink: hsl(353, 100%, 78%);
            --sandy-brown: hsl(29, 90%, 65%);
            --bittersweet: hsl(0, 100%, 70%);
            --ocean-green: hsl(152, 51%, 52%);
            --davys-gray: hsl(0, 0%, 33%);
            --cultured: hsl(0, 0%, 93%);
            --white: hsl(0, 100%, 100%);
            --onyx: hsl(0, 0%, 27%);

            /* typography */
            --fs-1: 2.519rem;
            --fs-2: 1.575rem;
            --fs-3: 1.25rem;
            --fs-4: 1.125rem;
            --fs-5: 1rem;
            --fs-6: 0.938rem;
            --fs-7: 0.875rem;
            --fs-8: 0.813rem;
            --fs-9: 0.75rem;
            --fs-10: 0.688rem;
            --fs-11: 0.625rem;

            /* border-radius */
            --border-radius-md: 10px;
            --border-radius-sm: 5px;

            /* transition */
            --transition-timing: 0.2s ease;
        }

        .banner {
            margin: 30px 0;
        }

        .slider-container {
            border-radius: var(--border-radius-md);
        }

        .slider-item {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            max-height: 450px;
            aspect-ratio: 1 / 1;
            border-radius: var(--border-radius-md);
            overflow: hidden;
        }

        .banner-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: right;
        }

        .banner-content {
            background: hsla(0, 0%, 100%, 0);
            position: absolute;
            height: 100%;
            top: 25px;
            width: 400px;
            left: 25px;
            /* right: 25px; */
            padding: 20px 25px;
            border-radius: var(--border-radius-md);
        }

        .banner-subtitle {
            color: var(--salmon-pink);
            font-size: var(--fs-2);
            font-weight: 500;
            text-transform: capitalize;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .banner-title {
            color: var(--eerie-black);
            font-size: var(--fs-1);
            text-transform: uppercase;
            line-height: 1;
            margin-bottom: 10px;
        }

        .banner-text {
            display: none;
        }

        .banner-btn {
            background: var(--salmon-pink);
            color: var(--white);
            width: max-content;
            font-size: var(--fs-11);
            font-weight: 600;
            text-transform: uppercase;
            padding: 10px 20px;
            border-radius: var(--border-radius-sm);
            transition: var(--transition-timing);
            display: inline-block;
            text-decoration: none;
        }

        .banner-btn:hover {
            background: var(--eerie-black);
            color: var(--white);
        }

        .slick-dots {
            bottom: 20px;
        }

        .slick-dots li button:before {
            font-size: 12px;
            color: var(--white);
        }

        .slick-dots li.slick-active button:before {
            color: var(--salmon-pink);
        }
    </style>
</head>

<body class="bg-gray-50 font-sans">
    <!-- Free Shipping Banner -->
    <div class="bg-white text-gray-600 font-semibold text-center py-3 text-sm">
        FREE SHIPPING THIS WEEK ORDER OVER - $55 <span class="ml-4">USD $</span> <span class="ml-4">ENGLISH</span>
    </div>

    <!-- Main Navbar -->
    <nav class="bg-white border border-y-1 border-gray-300">
        <div class="container max-w-7xl mx-auto py-3">
            <div class="flex items-center justify-between">
                <!-- Left side - Logo/Menu -->
                <div class="flex items-center space-x-4">
                    <button class="md:hidden text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div class="text-4xl font-bold">Kommerce</div>
                </div>

                <!-- Center - Search bar -->
                <div class="hidden md:flex flex-1 max-w-xl mx-4">
                    <div class="relative w-full">
                        <input type="text" placeholder="Enter your product name..."
                            class="w-full py-3 px-4 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-200">
                        <button class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Right side - Icons -->
                <div class="flex items-center space-x-4">
                    <button onclick="window.location='Cart.php'" class="text-gray-600 relative">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <span
                            class="text-xs absolute -top-2 -right-2 bg-red-500 text-white rounded-full h-5 w-5 flex items-center justify-center">0</span>
                    </button>
                    <button class="hidden md:block text-gray-600 hover:text-red-500 transition-colors duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </button>
                    <button onclick="window.location='Profile.php'" class="hidden md:block">
                        <img src="./images/Banner/profile-image.jpg" alt="Profile"
                            class="w-8 h-8 rounded-full object-cover border-2 border-gray-200">
                    </button>
                </div>
            </div>

            <!-- Mobile search -->
            <div class="mt-3 md:hidden">
                <div class="relative">
                    <input type="text" placeholder="Enter your product name..."
                        class="w-full py-2 px-4 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-200">
                    <button class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Breadcrumbs -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 mt-2">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="Homepage.php"
                        class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-[#FF8F9C]">
                        <i class="fas fa-home mr-2"></i>
                        Home
                    </a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Products</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col md:flex-row">
            <!-- Filters -->
            <div class="md:w-1/4 lg:w-1/5 pr-8 mb-8 md:mb-0">
                <div class="bg-white p-4 rounded-lg shadow-sm sticky top-4">
                    <h3 class="font-medium text-lg mb-4">Filters</h3>

                    <!-- Categories -->
                    <div class="mb-6">
                        <h4 class="font-medium mb-2">Categories</h4>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-600 hover:text-[#FF8F9C]">All Products</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-[#FF8F9C]">Electronics</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-[#FF8F9C]">Clothing</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-[#FF8F9C]">Home & Kitchen</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-[#FF8F9C]">Beauty</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-[#FF8F9C]">Sports</a></li>
                        </ul>
                    </div>

                    <!-- Price Range -->
                    <div class="mb-6">
                        <h4 class="font-medium mb-2 text-gray-700">Price Range</h4>
                        <div class="flex items-center justify-between mb-2">
                            <input type="range" min="0" max="1000" value="500"
                                class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:h-4 [&::-webkit-slider-thumb]:w-4 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-[#FF8F9C]">
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>$0</span>
                            <span>$1000</span>
                        </div>
                    </div>

                    <!-- Rating -->
                    <div class="mb-6">
                        <h4 class="font-medium mb-2">Rating</h4>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <input id="rating-5" name="rating" type="radio"
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                <label for="rating-5" class="ml-2 text-gray-600">
                                    <div class="flex">
                                        <i class="fas fa-star text-yellow-400"></i>
                                        <i class="fas fa-star text-yellow-400"></i>
                                        <i class="fas fa-star text-yellow-400"></i>
                                        <i class="fas fa-star text-yellow-400"></i>
                                        <i class="fas fa-star text-yellow-400"></i>
                                    </div>
                                </label>
                            </div>
                            <div class="flex items-center">
                                <input id="rating-4" name="rating" type="radio"
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                <label for="rating-4" class="ml-2 text-gray-600">
                                    <div class="flex">
                                        <i class="fas fa-star text-yellow-400"></i>
                                        <i class="fas fa-star text-yellow-400"></i>
                                        <i class="fas fa-star text-yellow-400"></i>
                                        <i class="fas fa-star text-yellow-400"></i>
                                        <i class="far fa-star text-yellow-400"></i>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <button
                        class="w-full bg-[#FF8F9C] text-white py-2 px-4 rounded-md hover:bg-blue-600 transition duration-200">
                        Apply Filters
                    </button>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="md:w-3/4 lg:w-4/5">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">All Products</h2>
                    <div class="flex items-center">
                        <span class="mr-2 text-gray-600">Sort by:</span>
                        <select
                            class="border border-gray-300 rounded-md py-1 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option>Featured</option>
                            <option>Price: Low to High</option>
                            <option>Price: High to Low</option>
                            <option>Newest</option>
                            <option>Highest Rated</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($products as $product) { ?>
                        <div onclick="window.location='ProductDetails.php?p_id=<?php echo $product['product_id'] ?>'"
                            class="swiper-slide group bg-white rounded-lg shadow-md overflow-hidden hover:shadow-2xl hover:scale-105 transition ease-in-out duration-300">
                            <div class="h-64 overflow-hidden relative">
                                <img class="object-cover w-full h-full" src="uploads/<?php echo $product['image'] ?>"
                                    alt="<?php echo $product["name"] ?>">
                                <div
                                    class="absolute top-2 right-2 flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-30">
                                    <button class="p-2 bg-white rounded-full shadow hover:bg-gray-100 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                            class="w-5 h-5 text-gray-700" viewBox="0 0 576 512">
                                            <path
                                                d="M528.12 301.319l47.273-208A16 16 0 0 0 560 64H128l-5.743-32.42A32 32 0 0 0 90.667 0H16A16 16 0 0 0 0 16v16a16 16 0 0 0 16 16h58.667L141.2 422.456A80 80 0 1 0 221.091 480h199.819a80 80 0 1 0 78.315-99.262l7.547-33.419a16 16 0 0 0-15.65-19.999zM216 432a32 32 0 1 1-32-32 32 32 0 0 1 32 32zm288 0a32 32 0 1 1-32-32 32 32 0 0 1 32 32z" />
                                        </svg>
                                    </button>

                                    <button class="p-2 bg-white rounded-full shadow hover:bg-gray-100 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                            class="w-5 h-5 text-red-500" viewBox="0 0 512 512">
                                            <path
                                                d="M462.3 62.7C407 7.4 324.8 24 272 76.5 219.2 24 137 7.4 81.7 62.7-23.1 167.5 256 457.4 256 457.4s279.1-289.9 206.3-394.7z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="p-4">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="font-medium text-gray-800"><?php echo $product["name"] ?></h3>
                                        <p class="text-sm text-gray-500"><?php echo $product["category"] ?></p>
                                    </div>
                                    <span
                                        class="text-xs bg-gray-100 px-2 py-1 rounded"><?php echo $product["badge_text"] ?></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <?php if (!empty($product['offer_type']) && $product['offer_type'] === 'percentage' && !empty($product['discount_value'])): ?>
                                        <!-- Original price with strikethrough -->
                                        <span
                                            class="text-gray-500 line-through">$<?php echo number_format($product['price'], 2) ?></span>

                                        <!-- Discounted price -->
                                        <?php
                                        $discountedPrice = $product['price'] - ($product['price'] * ($product['discount_value'] / 100));
                                        ?>
                                        <span
                                            class="text-lg font-bold text-gray-900">$<?php echo number_format($discountedPrice, 2) ?></span>

                                        <!-- Discount badge -->
                                        <span class="bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded">
                                            <?php echo htmlspecialchars($product['badge_text'] ?? $product['discount_value'] . '% OFF') ?>
                                        </span>
                                    <?php else: ?>
                                        <!-- Regular price (no discount) -->
                                        <span
                                            class="text-lg font-bold text-gray-900">$<?php echo number_format($product['price'], 2) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <!-- Pagination -->
                <div class="mt-8 flex justify-center">
                    <nav class="inline-flex rounded-md shadow">
                        <a href="#"
                            class="px-3 py-2 rounded-l-md border border-gray-300 bg-white text-gray-500 hover:bg-gray-50">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                        <a href="#"
                            class="px-3 py-2 border-t border-b border-gray-300 bg-white text-blue-600 font-medium">1</a>
                        <a href="#"
                            class="px-3 py-2 border-t border-b border-gray-300 bg-white text-gray-500 hover:bg-gray-50">2</a>
                        <a href="#"
                            class="px-3 py-2 border-t border-b border-gray-300 bg-white text-gray-500 hover:bg-gray-50">3</a>
                        <a href="#"
                            class="px-3 py-2 rounded-r-md border border-gray-300 bg-white text-gray-500 hover:bg-gray-50">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#212121] text-gray-700 border-t border-gray-200">
        <div class="container max-w-7xl mx-auto px-4 py-8">
            <h2 class="text-xl font-bold mb-6 text-white">POPULAR CATEGORIES</h2>

            <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-5 gap-8 mb-8">
                <div>
                    <h3 class="font-semibold mb-4 text-white">Position</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="hover:text-[#FF8F9C]">Electronic</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Cosmetic</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Health</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Watches</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-semibold mb-4 text-white">Prices Drop</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="hover:text-[#FF8F9C]">New Products</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Best Sales</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Contact Us</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Sitemap</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-semibold mb-4 text-white">Delivery</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="hover:text-[#FF8F9C]">Legal Notice</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Terms And Conditions</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">About Us</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Secure Payment</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-semibold mb-4 text-white">Prices Drop</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="hover:text-[#FF8F9C]">New Products</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Best Sales</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Contact Us</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Sitemap</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-semibold mb-4 text-white">CONTACT</h3>
                    <ul class="space-y-3 text-gray-300">
                        <li class="flex items-start">
                            <span class="mr-2">💬</span>
                            <span>419 Store 414 Rte Becver Dams, New York(NY), 14912, USA</span>
                        </li>
                        <li class="flex items-center">
                            <span class="mr-2">💬</span>
                            <span>(607) 936-9058</span>
                        </li>
                        <li class="flex items-center">
                            <span class="mr-2">💬</span>
                            <span>Example@Gmail.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="my-8 border-gray-300">

            <div class="flex flex-col md:flex-row justify-between items-center text-white">
                <div class="flex space-x-4 mb-4 md:mb-0">
                    <span class="font-semibold">W&A</span>
                    <span class="font-semibold">Award</span>
                    <span class="font-semibold">Skull</span>
                    <span class="font-semibold">Rules</span>
                </div>

                <div class="text-sm">
                    Copyright © Kommerce All Rights Reserved.
                </div>
            </div>
        </div>
    </footer>
</body>

</html>