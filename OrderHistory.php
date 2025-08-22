<?php
session_start();
$user_id = $_SESSION['user_id'];
try {
    require_once("includes/db.inc.php");
    $query = "SELECT * FROM order_items oi INNER JOIN products p ON oi.product_id = p.product_id LEFT JOIN offers o ON o.product_id = p.product_id LEFT JOIN orders ord ON oi.order_id = ord.order_id WHERE ord.customer_id = (SELECT customer_id FROM customers WHERE user_id = :user_id)";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['user_id' => $user_id]);

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // echo json_encode($products);
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History - Anon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .order-card {
            transition: all 0.3s ease;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-delivered {
            background-color: #DCFCE7;
            color: #166534;
        }

        .status-shipped {
            background-color: #E0F2FE;
            color: #1E40AF;
        }

        .status-processing {
            background-color: #FEF3C7;
            color: #92400E;
        }

        .status-cancelled {
            background-color: #FEE2E2;
            color: #991B1B;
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

            <!-- Mobile search (hidden on desktop) -->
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

    <!-- Order History Content -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Sidebar -->
            <div class="w-full md:w-64 flex-shrink-0">
                <div class="bg-white rounded-lg shadow p-4 mb-6">
                    <div class="flex items-center space-x-4 mb-6">
                        <img src="./images/Banner/profile-image.jpg" alt="Profile"
                            class="w-16 h-16 rounded-full object-cover border-2 border-gray-200">
                        <div>
                            <h3 class="font-semibold text-gray-800">John Doe</h3>
                            <p class="text-sm text-gray-500">Premium Member</p>
                        </div>
                    </div>

                    <nav class="space-y-2">
                        <a href="#"
                            class="block px-3 py-2 rounded-md bg-gray-100 text-gray-800 font-medium">Dashboard</a>
                        <a href="#" class="block px-3 py-2 rounded-md hover:bg-gray-100 text-gray-700">Orders</a>
                        <a href="#" class="block px-3 py-2 rounded-md hover:bg-gray-100 text-gray-700">Wishlist</a>
                        <a href="#" class="block px-3 py-2 rounded-md hover:bg-gray-100 text-gray-700">Account
                            Details</a>
                        <a href="#" class="block px-3 py-2 rounded-md hover:bg-gray-100 text-gray-700">Addresses</a>
                        <a href="#" class="block px-3 py-2 rounded-md hover:bg-gray-100 text-gray-700">Logout</a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold text-gray-800">Order History</h1>

                        <div class="relative">
                            <select
                                class="block appearance-none bg-white border border-gray-300 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:ring-2 focus:ring-gray-200">
                                <option>All Orders</option>
                                <option>Last 30 Days</option>
                                <option>Last 6 Months</option>
                                <option>2023</option>
                                <option>2022</option>
                            </select>
                            <div
                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path
                                        d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Order Cards -->
                    <div class="space-y-6">
                        <!-- Order 1 -->
                        <?php foreach ($products as $product) { ?>
                            <div onclick="window.location='OrderDetails.php?o_id=<?php echo $product['order_id'] ?>'" 
                             class="order-card border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg">
                                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                                    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                                        <div class="mb-2 md:mb-0">
                                            <span class="text-sm text-gray-500">Order :</span>
                                            <span class="font-medium"><?php echo $product['order_item_id'] ?></span>
                                        </div>
                                        <div class="mb-2 md:mb-0">
                                            <span class="text-sm text-gray-500">Placed on</span>
                                            <span class="font-medium"><?php echo $product['order_date'] ?></span>
                                        </div>
                                        <div class="mb-2 md:mb-0">
                                            <span class="text-sm text-gray-500">Total</span>
                                            <span class="font-medium"><?php echo $product['total_amount'] ?></span>
                                        </div>
                                        <div>
                                            <span
                                                class="status-badge status-delivered"><?php echo $product['status'] ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-6">
                                    <div class="flex flex-col md:flex-row gap-6">
                                        <div class="w-full md:w-1/6 h-28">
                                            <img src="uploads/<?php echo $product['image'] ?>" alt="<?php echo $product['name'] ?>"
                                                class="w-full h-full rounded-md">
                                        </div>

                                        <div class="w-full md:w-3/4">
                                            <h3 class="font-semibold text-lg mb-2"><?php echo $product['name'] ?></h3>
                                            <p class="text-gray-600 mb-4"><?php echo $product['category'] ?></p>
                                            <div class="flex items-center justify-between">
                                                <span class="font-medium">$<?php echo number_format($product['price'] - ($product['price'] * ($product['discount_value'] / 100)), 2) ?> × <?php echo $product['quantity'] ?></span>
                                                <div class="space-x-2">
                                                    <button
                                                        class="px-4 py-2 bg-gray-100 text-gray-800 rounded-md hover:bg-gray-200">Buy
                                                        Again</button>
                                                    <button
                                                        class="px-4 py-2 border border-gray-300 text-gray-800 rounded-md hover:bg-gray-50">View
                                                        Details</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>

                    <!-- Pagination -->
                    <div class="flex justify-center mt-8">
                        <nav class="inline-flex rounded-md shadow">
                            <a href="#"
                                class="px-3 py-2 rounded-l-md border border-gray-300 bg-white text-gray-500 hover:bg-gray-50">
                                <span class="sr-only">Previous</span>
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                    fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </a>
                            <a href="#"
                                class="px-4 py-2 border-t border-b border-gray-300 bg-white text-gray-500 hover:bg-gray-50 font-medium">1</a>
                            <a href="#"
                                class="px-4 py-2 border border-gray-300 bg-white text-gray-500 hover:bg-gray-50 font-medium">2</a>
                            <a href="#"
                                class="px-4 py-2 border-t border-b border-gray-300 bg-white text-gray-500 hover:bg-gray-50 font-medium">3</a>
                            <a href="#"
                                class="px-3 py-2 rounded-r-md border border-gray-300 bg-white text-gray-500 hover:bg-gray-50">
                                <span class="sr-only">Next</span>
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                    fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </a>
                        </nav>
                    </div>
                </div>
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

    <!-- jQuery and Slick JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
</body>

</html>