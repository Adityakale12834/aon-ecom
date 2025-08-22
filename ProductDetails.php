<?php
session_start();
$user_id = $_SESSION['user_id'];
try {
    require_once("./includes/db.inc.php");
    $query = "SELECT * FROM customers INNER JOIN users ON customers.user_id = users.user_id where customers.user_id = '$user_id'";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $customers = $stmt->fetch(PDO::FETCH_ASSOC);
    // echo json_encode($customers);
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>

<?php
$product_id = $_GET["p_id"];
try {
    require_once("./includes/db.inc.php");
    $query = "SELECT * FROM products INNER JOIN offers ON offers.product_id = Products.product_id where products.product_id = '$product_id'";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $products = $stmt->fetch(PDO::FETCH_ASSOC);
    // echo json_encode($products);
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>

<?php
$category = $products['category'];
try {
    require_once("./includes/db.inc.php");
    $query = "SELECT * FROM products INNER JOIN offers ON offers.product_id = products.product_id WHERE products.category = '$category'";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $suggestion = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // echo json_encode($suggestion);
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
<?php
$breadcrumbs = [
    ['name' => 'Electronics', 'url' => 'HomePage.php'],
    ['name' => 'Laptops', 'url' => 'HomePage.php'],
    ['name' => $products['name']]
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" /> -->
    <!-- Slick CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body>
    <!-- Top announcement bar -->
    <div class="bg-white text-gray-600 font-semibold text-center py-3 text-sm">
        FREE SHIPPING THIS WEEK ORDER OVER - $55 <span class="ml-4">USD $</span> <span class="ml-4">ENGLISH</span>
    </div>

    <!-- Main navbar -->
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
                    <div class="text-4xl font-bold">Anon</div>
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
                    <button onclick="window.location='/kommerce/Cart.php'" class="text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <span
                            class="text-xs absolute -mt-2 -mr-2 bg-red-500 text-white rounded-full h-5 w-5 flex items-center justify-center">0</span>
                    </button>
                    <button class="hidden md:block text-gray-600 hover:text-red-500 transition-colors duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </button>

                    <button onclick="window.location='/kommerce/Profile.php'" class="hidden md:block">
                        <img src="./images/Banner/profile-image.jpg" alt="Profile"
                            class="w-8 h-8 rounded-full object-cover border-2 border-gray-200">
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Product Detail Section -->
    <div class="max-w-7xl mx-auto my-10 px-4">
        <!-- Breadcrumbs -->
        <!-- Dynamic Breadcrumb Navigation -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2">
                <li class="inline-flex items-center">
                    <a href="/kommerce/HomePage.php"
                        class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-[#FF8F9C]">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z">
                            </path>
                        </svg>
                        Home
                    </a>
                </li>

                <?php foreach ($breadcrumbs as $index => $crumb): ?>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <?php if ($index < count($breadcrumbs) - 1): ?>
                                <a href="<?= htmlspecialchars($crumb['url']) ?>"
                                    class="ml-1 text-sm font-medium text-gray-600 hover:text-[#FF8F9C] md:ml-2"><?= htmlspecialchars($crumb['name']) ?></a>
                            <?php else: ?>
                                <span
                                    class="ml-1 text-sm font-medium text-gray-900 md:ml-2"><?= htmlspecialchars($crumb['name']) ?></span>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>

        <!-- Product Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Product Images -->
            <div>
                <!-- Main Image -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden mb-4">
                    <img src="uploads/<?php echo $products["image"] ?>" alt="<?php echo $products["name"] ?>"
                        class="w-full h-[60vh] object-cover">
                </div>

                <!-- Thumbnail Gallery -->
                <div class="grid grid-cols-4 gap-2">
                    <div class="border-2 border-transparent hover:border-gray-300 rounded cursor-pointer">
                        <img src="uploads/<?php echo $products["image"] ?>" alt="Thumbnail 1"
                            class="w-full h-24 object-cover">
                    </div>
                    <!-- <div class="border-2 border-transparent hover:border-gray-300 rounded cursor-pointer">
                        <img src="https://via.placeholder.com/300x300?text=Side+View" alt="Thumbnail 2"
                            class="w-full h-24 object-cover">
                    </div>
                    <div class="border-2 border-transparent hover:border-gray-300 rounded cursor-pointer">
                        <img src="https://via.placeholder.com/300x300?text=Detail+View" alt="Thumbnail 3"
                            class="w-full h-24 object-cover">
                    </div>
                    <div class="border-2 border-transparent hover:border-gray-300 rounded cursor-pointer">
                        <img src="https://via.placeholder.com/300x300?text=Wearing" alt="Thumbnail 4"
                            class="w-full h-24 object-cover">
                    </div> -->
                </div>
            </div>

            <!-- Product Info -->
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2"><?php echo $products["name"] ?></h1>
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <!-- Star ratings -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <span class="text-gray-600 ml-2">(42 reviews)</span>
                    <span class="text-green-600 ml-4 font-medium"><?php echo $products["stock_quantity"] ?> In
                        Stock</span>
                </div>

                <div class="flex items-center gap-2 my-5">
                    <?php if (!empty($products['offer_type']) && $products['offer_type'] === 'percentage' && !empty($products['discount_value'])): ?>
                        <!-- Original price with strikethrough -->
                        <span
                            class="text-2xl text-gray-500 line-through">$<?php echo number_format($products['price'], 2) ?></span>

                        <!-- Discounted price -->
                        <?php
                        $discountedPrice = $products['price'] - ($products['price'] * ($products['discount_value'] / 100));
                        ?>
                        <span
                            class="text-2xl font-bold text-gray-900">$<?php echo number_format($discountedPrice, 2) ?></span>

                        <!-- Discount badge -->
                        <span class="bg-red-500 text-white text-xl font-semibold px-2 py-1 rounded">
                            <?php echo htmlspecialchars($products['badge_text'] ?? $products['discount_value'] . '% OFF') ?>
                        </span>
                    <?php else: ?>
                        <!-- Regular price (no discount) -->
                        <span
                            class="text-2xl font-bold text-gray-900">$<?php echo number_format($products['price'], 2) ?></span>
                    <?php endif; ?>
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-2">Description</h3>
                    <p class="text-gray-700"><?php echo $products["description"] ?>
                    </p>
                </div>

                <!-- <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-2">Features</h3>
                    <ul class="list-disc pl-5 text-gray-700">
                        <li>Premium leather upper for durability</li>
                        <li>Cushioned insole for all-day comfort</li>
                        <li>Durable rubber outsole with excellent traction</li>
                        <li>Classic lace-up design</li>
                        <li>Padded collar for ankle support</li>
                    </ul>
                </div> -->

                <!-- Size Selection -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-3">Size</h3>
                    <div class="flex flex-wrap gap-2">
                        <button
                            class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-100 focus:bg-gray-200 focus:border-gray-400">6</button>
                        <button
                            class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-100 focus:bg-gray-200 focus:border-gray-400">7</button>
                        <button
                            class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-100 focus:bg-gray-200 focus:border-gray-400">8</button>
                        <button
                            class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-100 focus:bg-gray-200 focus:border-gray-400">9</button>
                        <button
                            class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-100 focus:bg-gray-200 focus:border-gray-400">10</button>
                        <button
                            class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-100 focus:bg-gray-200 focus:border-gray-400">11</button>
                    </div>
                </div>

                <!-- Quantity and Add to Cart -->
                <div class="mb-8">
                    <div class="flex items-center mb-4">
                        <span class="text-lg font-semibold mr-4">Quantity:</span>
                        <div class="flex items-center border border-gray-300 rounded">
                            <button id="minus" class="px-3 py-1 text-lg">-</button>
                            <span id="quantity" class="px-4 py-1 border-x border-gray-300">1</span>
                            <button id="plus" class="px-3 py-1 text-lg">+</button>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <button id="addToCart"
                            class="bg-[#FF8F9C] text-white px-6 py-3 rounded-md font-medium hover:bg-[#e07f8b] transition">
                            Add to Cart
                        </button>
                        <button
                            class="bg-gray-900 text-white px-6 py-3 rounded-md font-medium hover:bg-gray-700 transition">
                            Buy Now
                        </button>
                    </div>
                </div>

                <!-- Product Meta -->
                <div class="text-sm text-gray-600">
                    <div class="flex items-center mb-2">
                        <span class="w-24">SKU:</span>
                        <span>HP-MBAP-001</span>
                    </div>
                    <div class="flex items-center mb-2">
                        <span class="w-24">Category:</span>
                        <span>Men's Shoes, Lifestyle</span>
                    </div>
                    <div class="flex items-center">
                        <span class="w-24">Tags:</span>
                        <span>Casual, Leather, Comfort</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Tabs -->
        <div class="mt-12 mb-16">
            <div class="border-b border-gray-200">
                <nav class="flex -mb-px">
                    <button class="py-4 px-6 border-b-2 font-medium text-sm border-[#FF8F9C] text-[#FF8F9C]">
                        Description
                    </button>
                    <button
                        class="py-4 px-6 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                        Additional Information
                    </button>
                    <button
                        class="py-4 px-6 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                        Reviews (42)
                    </button>
                </nav>
            </div>
            <div class="py-6">
                <h3 class="text-lg font-semibold mb-4">Product Details</h3>
                <p class="text-gray-700 mb-4">
                    The Hush Puppies Men Black Action Parkview shoes are designed for those who value both style and
                    comfort. The premium leather upper provides durability while maintaining a sleek appearance. The
                    cushioned insole ensures all-day comfort, making these shoes ideal for both work and casual outings.
                </p>
                <h3 class="text-lg font-semibold mb-2">Care Instructions</h3>
                <ul class="list-disc pl-5 text-gray-700">
                    <li>Wipe clean with a damp cloth</li>
                    <li>Use leather conditioner periodically</li>
                    <li>Avoid exposure to water and extreme heat</li>
                    <li>Store in a cool, dry place</li>
                </ul>
            </div>
        </div>

        <!-- Related Products -->
        <div class="mb-16">
            <h2 class="text-2xl font-bold mb-8 text-gray-800">You May Also Like</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Related Product 1 -->
                <?php foreach ($suggestion as $product) { ?>
                    <div onclick="window.location='ProductDetails.php?p_id=<?php echo $product['product_id'] ?>'"
                        class="group bg-white rounded-lg shadow-md overflow-hidden hover:shadow-2xl hover:scale-105 transition ease-in-out duration-300">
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
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 h-5 text-red-500"
                                        viewBox="0 0 512 512">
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
        </div>
    </div>

    <!-- Footer Section -->
    <footer class="bg-[#212121] text-gray-700 border-t border-gray-200">
        <div class="container max-w-7xl mx-auto px-4 py-8">
            <!-- Popular Categories Heading -->
            <h2 class="text-xl font-bold mb-6 text-white">POPULAR CATEGORIES</h2>

            <!-- Main Footer Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-5 gap-8 mb-8">
                <!-- Column 1 - Position -->
                <div>
                    <h3 class="font-semibold mb-4 text-white">Position</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="hover:text-[#FF8F9C]">Electronic</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Cosmetic</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Health</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Watches</a></li>
                    </ul>
                </div>

                <!-- Column 2 - Prices Drop -->
                <div>
                    <h3 class="font-semibold mb-4 text-white">Prices Drop</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="hover:text-[#FF8F9C]">New Products</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Best Sales</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Contact Us</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Sitemap</a></li>
                    </ul>
                </div>

                <!-- Column 3 - Delivery -->
                <div>
                    <h3 class="font-semibold mb-4 text-white">Delivery</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="hover:text-[#FF8F9C]">Legal Notice</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Terms And Conditions</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">About Us</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Secure Payment</a></li>
                    </ul>
                </div>

                <!-- Column 4 - Prices Drop (duplicate) -->
                <div>
                    <h3 class="font-semibold mb-4 text-white">Prices Drop</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="hover:text-[#FF8F9C]">New Products</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Best Sales</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Contact Us</a></li>
                        <li><a href="#" class="hover:text-[#FF8F9C]">Sitemap</a></li>
                    </ul>
                </div>

                <!-- Column 5 - Contact -->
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

            <!-- Divider -->

            <!-- Divider -->
            <hr class="my-8 border-gray-300">

            <!-- Bottom Footer -->
            <div class="flex flex-col md:flex-row justify-between items-center text-white">
                <!-- Icons -->
                <div class="flex space-x-4 mb-4 md:mb-0">
                    <span class="font-semibold">W&A</span>
                    <span class="font-semibold">Award</span>
                    <span class="font-semibold">Skull</span>
                    <span class="font-semibold">Rules</span>
                </div>

                <!-- Copyright -->
                <div class="text-sm">
                    Copyright © Anon All Rights Reserved.
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('plus').addEventListener('click', () => {
            const quantityElement = document.getElementById("quantity");
            let quantity = Number(quantityElement.textContent);
            quantityElement.textContent = quantity + 1;
        });

        document.getElementById('minus').addEventListener('click', () => {
            const quantityElement = document.getElementById("quantity");
            let quantity = Number(quantityElement.textContent);
            if (quantity > 1) {
                quantityElement.textContent = quantity - 1;
            }
        });

        document.getElementById("addToCart").addEventListener("click", (e) => {
            console.log("hello");
            const quantity = parseInt(document.getElementById("quantity").textContent, 10);

            const price = <?php echo json_encode($products['price'] - ($products['price'] * ($products['discount_value'] / 100))); ?>;
            const customer_id = <?php echo json_encode($customers['customer_id']); ?>;
            const product_id = <?php echo json_encode($products['product_id']); ?>;

            console.log({ price, quantity, customer_id, product_id });
            $.ajax({
                url: "includes/formAddToCart.php",
                type: "post",
                dataType: 'json',
                data: { quantity: quantity, price: price, customer_id: customer_id, product_id: product_id },
                success: function (result) {
                    console.log("Response:", result);
                    alert("Item Added to Cart");
                },
                error: function (xhr, status, error) {
                    console.log("AJAX Error:", error);
                    alert("Cannot Add item to the Cart", error);
                }
            });
        })
    </script>
    <!-- Bootstrap JavaScript Libraries -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script> -->
</body>

</html>