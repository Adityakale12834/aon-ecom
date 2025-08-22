<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kommerce</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .cart-item:hover {
            background-color: #f9fafb;
        }
        .quantity-btn:hover {
            background-color: #e5e7eb;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-gray-900">Kommerce</h1>
                    <nav class="hidden md:ml-8 md:flex space-x-8">
                        <a href="#" class="text-gray-500 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 border-transparent hover:border-gray-300 text-sm font-medium">Shop</a>
                        <a href="#" class="text-gray-500 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 border-transparent hover:border-gray-300 text-sm font-medium">Collections</a>
                        <a href="#" class="text-gray-500 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 border-transparent hover:border-gray-300 text-sm font-medium">Deals</a>
                    </nav>
                </div>
                <div class="flex items-center">
                    <div class="relative mx-4">
                        <input type="text" placeholder="Search products..." class="border border-gray-300 rounded-md py-2 px-4 pl-10 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-64">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-user text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-500 hover:text-gray-700 relative">
                            <i class="fas fa-shopping-cart text-lg"></i>
                            <span class="absolute -top-2 -right-2 bg-blue-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Cart Items -->
            <div class="lg:w-2/3">
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">Your Shopping Cart (3 items)</h2>
                    </div>
                    
                    <!-- Cart Item 1 -->
                    <div class="cart-item px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row transition duration-150">
                        <div class="flex-shrink-0">
                            <img src="images/laptop.jpeg" alt="Product" class="w-24 h-24 rounded-md object-cover">
                        </div>
                        <div class="mt-4 sm:mt-0 sm:ml-6 flex-grow">
                            <div class="flex justify-between">
                                <div>
                                    <h3 class="text-base font-medium text-gray-900">Wireless Headphones</h3>
                                    <p class="mt-1 text-sm text-gray-500">Electronics</p>
                                    <div class="mt-2 flex items-center">
                                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                                        <span class="text-gray-600 text-sm ml-1">4.8</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-base font-medium text-gray-900">$99.99</p>
                                    <p class="text-sm text-gray-500 line-through">$129.99</p>
                                </div>
                            </div>
                            <div class="mt-4 flex justify-between items-center">
                                <div class="flex items-center border border-gray-300 rounded-md">
                                    <button class="quantity-btn px-3 py-1 text-gray-600 focus:outline-none">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <span class="px-3 py-1 border-l border-r border-gray-300">1</span>
                                    <button class="quantity-btn px-3 py-1 text-gray-600 focus:outline-none">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <button class="text-red-500 hover:text-red-700 text-sm font-medium">
                                    <i class="fas fa-trash mr-1"></i> Remove
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Cart Item 2 -->
                    <div class="cart-item px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row transition duration-150">
                        <div class="flex-shrink-0">
                            <img src="images/laptop.jpeg" alt="Product" class="w-24 h-24 rounded-md object-cover">
                        </div>
                        <div class="mt-4 sm:mt-0 sm:ml-6 flex-grow">
                            <div class="flex justify-between">
                                <div>
                                    <h3 class="text-base font-medium text-gray-900">Smart Watch</h3>
                                    <p class="mt-1 text-sm text-gray-500">Electronics</p>
                                    <div class="mt-2 flex items-center">
                                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                                        <span class="text-gray-600 text-sm ml-1">4.5</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-base font-medium text-gray-900">$199.99</p>
                                </div>
                            </div>
                            <div class="mt-4 flex justify-between items-center">
                                <div class="flex items-center border border-gray-300 rounded-md">
                                    <button class="quantity-btn px-3 py-1 text-gray-600 focus:outline-none">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <span class="px-3 py-1 border-l border-r border-gray-300">1</span>
                                    <button class="quantity-btn px-3 py-1 text-gray-600 focus:outline-none">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <button class="text-red-500 hover:text-red-700 text-sm font-medium">
                                    <i class="fas fa-trash mr-1"></i> Remove
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Cart Item 3 -->
                    <div class="cart-item px-6 py-4 flex flex-col sm:flex-row transition duration-150">
                        <div class="flex-shrink-0">
                            <img src="images/laptop.jpeg" alt="Product" class="w-24 h-24 rounded-md object-cover">
                        </div>
                        <div class="mt-4 sm:mt-0 sm:ml-6 flex-grow">
                            <div class="flex justify-between">
                                <div>
                                    <h3 class="text-base font-medium text-gray-900">Running Shoes</h3>
                                    <p class="mt-1 text-sm text-gray-500">Sports</p>
                                    <div class="mt-2 flex items-center">
                                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                                        <span class="text-gray-600 text-sm ml-1">4.9</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-base font-medium text-gray-900">$79.99</p>
                                </div>
                            </div>
                            <div class="mt-4 flex justify-between items-center">
                                <div class="flex items-center border border-gray-300 rounded-md">
                                    <button class="quantity-btn px-3 py-1 text-gray-600 focus:outline-none">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <span class="px-3 py-1 border-l border-r border-gray-300">1</span>
                                    <button class="quantity-btn px-3 py-1 text-gray-600 focus:outline-none">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <button class="text-red-500 hover:text-red-700 text-sm font-medium">
                                    <i class="fas fa-trash mr-1"></i> Remove
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="px-6 py-4 border-t border-gray-200 flex justify-between">
                        <a href="#" class="text-blue-500 hover:text-blue-700 font-medium">
                            <i class="fas fa-arrow-left mr-2"></i> Continue Shopping
                        </a>
                        <button class="text-red-500 hover:text-red-700 font-medium">
                            Clear Cart
                        </button>
                    </div>
                </div>
                
                <!-- Coupon Code -->
                <div class="mt-6 bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Apply Coupon Code</h3>
                        <div class="flex">
                            <input type="text" placeholder="Enter coupon code" class="flex-grow border border-gray-300 rounded-l-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-r-md">
                                Apply
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="lg:w-1/3">
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">Order Summary</h2>
                    </div>
                    <div class="px-6 py-4 space-y-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal (3 items)</span>
                            <span class="font-medium">$379.97</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Shipping</span>
                            <span class="font-medium text-green-600">Free</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tax</span>
                            <span class="font-medium">$30.40</span>
                        </div>
                        <div class="flex justify-between border-t border-gray-200 pt-4">
                            <span class="text-lg font-medium">Total</span>
                            <span class="text-lg font-bold">$410.37</span>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50">
                        <button class="w-full bg-blue-500 hover:bg-blue-600 text-white py-3 px-4 rounded-md font-medium transition duration-200">
                            Proceed to Checkout
                        </button>
                    </div>
                </div>
                
                <!-- Payment Methods -->
                <div class="mt-6 bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Payment Methods</h3>
                    </div>
                    <div class="px-6 py-4">
                        <div class="flex flex-wrap gap-4">
                            <div class="border border-gray-200 rounded-md p-3">
                                <i class="fab fa-cc-visa text-3xl text-blue-800"></i>
                            </div>
                            <div class="border border-gray-200 rounded-md p-3">
                                <i class="fab fa-cc-mastercard text-3xl text-red-700"></i>
                            </div>
                            <div class="border border-gray-200 rounded-md p-3">
                                <i class="fab fa-cc-amex text-3xl text-blue-500"></i>
                            </div>
                            <div class="border border-gray-200 rounded-md p-3">
                                <i class="fab fa-cc-paypal text-3xl text-blue-600"></i>
                            </div>
                            <div class="border border-gray-200 rounded-md p-3">
                                <i class="fab fa-apple-pay text-3xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Security Info -->
                <div class="mt-6 bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-4">
                        <div class="flex items-center">
                            <i class="fas fa-lock text-green-500 mr-3"></i>
                            <span class="text-sm text-gray-600">Secure checkout. Your information is protected.</span>
                        </div>
                        <div class="flex items-center mt-3">
                            <i class="fas fa-shield-alt text-blue-500 mr-3"></i>
                            <span class="text-sm text-gray-600">30-day return policy. Shop with confidence.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-medium mb-4">Shop</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white">All Products</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">New Arrivals</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Featured</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Deals</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-medium mb-4">Customer Service</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white">Contact Us</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">FAQs</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Shipping</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Returns</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-medium mb-4">About Us</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white">Our Story</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Careers</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Privacy Policy</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Terms of Service</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-medium mb-4">Connect With Us</h3>
                    <div class="flex space-x-4 mb-4">
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-gray-700 text-center text-gray-400 text-sm">
                <p>© 2023 YourStore. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Quantity adjustment functionality
        // document.querySelectorAll('.quantity-btn').forEach(button => {
        //     button.addEventListener('click', function() {
        //         const quantityElement = this.parentElement.querySelector('span');
        //         let quantity = parseInt(quantityElement.textContent);
                
        //         if (this.querySelector('.fa-minus')) {
        //             if (quantity > 1) {
        //                 quantityElement.textContent = quantity - 1;
        //             }
        //         } else if (this.querySelector('.fa-plus')) {
        //             quantityElement.textContent = quantity + 1;
        //         }
                
        //         // In a real app, you would update the cart total here
        //     });
        // });
        
        // // Remove item functionality
        // document.querySelectorAll('[class*="fa-trash"]').forEach(button => {
        //     button.addEventListener('click', function() {
        //         const cartItem = this.closest('.cart-item');
        //         cartItem.style.opacity = '0';
        //         setTimeout(() => {
        //             cartItem.remove();
        //             // In a real app, you would update the cart count and total here
        //         }, 300);
        //     });
        // });
    </script>
</body>
</html>