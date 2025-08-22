<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Wireless Headphones | YourStore</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .thumbnail:hover {
            border-color: #3b82f6;
        }

        .thumbnail.active {
            border-color: #3b82f6;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }
    </style>
</head>

<body class="bg-gray-50 font-sans">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-gray-900">YourStore</h1>
                    <nav class="hidden md:ml-8 md:flex space-x-8">
                        <a href="#"
                            class="text-gray-500 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 border-transparent hover:border-gray-300 text-sm font-medium">Shop</a>
                        <a href="#"
                            class="text-gray-500 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 border-transparent hover:border-gray-300 text-sm font-medium">Collections</a>
                        <a href="#"
                            class="text-gray-500 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 border-transparent hover:border-gray-300 text-sm font-medium">Deals</a>
                    </nav>
                </div>
                <div class="flex items-center">
                    <div class="relative mx-4">
                        <input type="text" placeholder="Search products..."
                            class="border border-gray-300 rounded-md py-2 px-4 pl-10 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-64">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-user text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-500 hover:text-gray-700 relative">
                            <i class="fas fa-shopping-cart text-lg"></i>
                            <span
                                class="absolute -top-2 -right-2 bg-blue-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Breadcrumbs -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li>
                    <div>
                        <a href="#" class="text-gray-400 hover:text-gray-500">
                            <i class="fas fa-home"></i>
                            <span class="sr-only">Home</span>
                        </a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 text-xs mx-2"></i>
                        <a href="#" class="text-sm font-medium text-gray-500 hover:text-gray-700">Electronics</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 text-xs mx-2"></i>
                        <a href="#" class="text-sm font-medium text-gray-500 hover:text-gray-700">Audio</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 text-xs mx-2"></i>
                        <span class="text-sm font-medium text-gray-700">Premium Wireless Headphones</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="lg:grid lg:grid-cols-2 lg:gap-8">
            <!-- Product Images -->
            <div class="mb-8 lg:mb-0">
                <div class="bg-white rounded-lg overflow-hidden shadow-sm mb-4">
                    <img id="main-image" src="images/laptop.jpeg" alt="Premium Wireless Headphones"
                        class="w-full h-auto object-cover">
                </div>
                <div class="grid grid-cols-4 gap-2">
                    <div class="thumbnail active border-2 border-transparent rounded-md overflow-hidden cursor-pointer"
                        onclick="changeImage('https://via.placeholder.com/800x800?text=Premium+Wireless+Headphones')">
                        <img src="images/laptop.jpeg" alt="Front View" class="w-full h-auto">
                    </div>
                    <div class="thumbnail border-2 border-transparent rounded-md overflow-hidden cursor-pointer"
                        onclick="changeImage('https://via.placeholder.com/800x800?text=Side+View')">
                        <img src="images/laptop.jpeg" alt="Side View" class="w-full h-auto">
                    </div>
                    <div class="thumbnail border-2 border-transparent rounded-md overflow-hidden cursor-pointer"
                        onclick="changeImage('https://via.placeholder.com/800x800?text=Detail+View')">
                        <img src="images/laptop.jpeg" alt="Detail View" class="w-full h-auto">
                    </div>
                    <div class="thumbnail border-2 border-transparent rounded-md overflow-hidden cursor-pointer"
                        onclick="changeImage('https://via.placeholder.com/800x800?text=With+Case')">
                        <img src="images/laptop.jpeg" alt="With Case" class="w-full h-auto">
                    </div>
                </div>
            </div>

            <!-- Product Details -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="mb-4">
                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">BESTSELLER</span>
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded ml-2">FREE
                        SHIPPING</span>
                </div>

                <h1 class="text-2xl font-bold text-gray-900 mb-2">Premium Wireless Headphones</h1>

                <div class="flex items-center mb-4">
                    <div class="flex">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star-half-alt text-yellow-400"></i>
                    </div>
                    <span class="text-gray-600 text-sm ml-2">4.8 (1,243 reviews)</span>
                    <span class="text-blue-600 text-sm font-medium ml-4">1,234 sold</span>
                </div>

                <div class="mb-6">
                    <span class="text-3xl font-bold text-gray-900">$199.99</span>
                    <span class="text-xl text-gray-500 line-through ml-2">$249.99</span>
                    <span class="text-red-600 font-medium ml-2">20% OFF</span>
                    <p class="text-green-600 text-sm mt-1">In Stock (Only 5 left)</p>
                </div>

                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-900 mb-2">Color</h3>
                    <div class="flex space-x-2">
                        <button
                            class="w-8 h-8 rounded-full bg-black border-2 border-blue-500 focus:outline-none"></button>
                        <button
                            class="w-8 h-8 rounded-full bg-gray-400 border-2 border-transparent hover:border-gray-300 focus:outline-none"></button>
                        <button
                            class="w-8 h-8 rounded-full bg-blue-500 border-2 border-transparent hover:border-gray-300 focus:outline-none"></button>
                        <button
                            class="w-8 h-8 rounded-full bg-red-500 border-2 border-transparent hover:border-gray-300 focus:outline-none"></button>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-900 mb-2">Size</h3>
                    <div class="grid grid-cols-3 gap-2">
                        <button
                            class="py-2 px-4 border border-gray-300 rounded-md text-center hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">Standard</button>
                        <button
                            class="py-2 px-4 border border-gray-300 rounded-md text-center hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">Large</button>
                        <button
                            class="py-2 px-4 border border-gray-300 rounded-md text-center hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">Extra
                            Large</button>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-900 mb-2">Quantity</h3>
                    <div class="flex items-center">
                        <button
                            class="quantity-btn w-10 h-10 border border-gray-300 rounded-l-md flex items-center justify-center text-gray-600 hover:bg-gray-100 focus:outline-none">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" min="1" value="1"
                            class="w-16 h-10 border-t border-b border-gray-300 text-center focus:outline-none">
                        <button
                            class="quantity-btn w-10 h-10 border border-gray-300 rounded-r-md flex items-center justify-center text-gray-600 hover:bg-gray-100 focus:outline-none">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>

                <div class="flex space-x-4 mb-6">
                    <button
                        class="flex-grow bg-blue-500 hover:bg-blue-600 text-white py-3 px-4 rounded-md font-medium transition duration-200">
                        <i class="fas fa-shopping-cart mr-2"></i> Add to Cart
                    </button>
                    <button
                        class="flex-grow bg-gray-900 hover:bg-gray-800 text-white py-3 px-4 rounded-md font-medium transition duration-200">
                        Buy Now
                    </button>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <h3 class="text-sm font-medium text-gray-900 mb-2">Highlights</h3>
                    <ul class="list-disc pl-5 space-y-1 text-sm text-gray-600">
                        <li>Active Noise Cancellation</li>
                        <li>30-hour battery life</li>
                        <li>Bluetooth 5.0 with aptX HD</li>
                        <li>Built-in microphone for calls</li>
                        <li>Premium memory foam ear cushions</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Product Tabs -->
        <div class="mt-12 bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="border-b border-gray-200">
                <nav class="flex -mb-px">
                    <button onclick="openTab('description')"
                        class="tab-button py-4 px-6 text-center border-b-2 font-medium text-sm border-blue-500 text-blue-600">
                        Description
                    </button>
                    <button onclick="openTab('specifications')"
                        class="tab-button py-4 px-6 text-center border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                        Specifications
                    </button>
                    <button onclick="openTab('reviews')"
                        class="tab-button py-4 px-6 text-center border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                        Reviews
                    </button>
                    <button onclick="openTab('shipping')"
                        class="tab-button py-4 px-6 text-center border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                        Shipping & Returns
                    </button>
                </nav>
            </div>

            <div class="p-6">
                <div id="description" class="tab-content active">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Product Description</h3>
                    <p class="text-gray-600 mb-4">Experience premium sound quality with our wireless headphones.
                        Featuring active noise cancellation, these headphones create an immersive listening experience
                        by blocking out external noise. The 30-hour battery life ensures you can enjoy your music all
                        day long.</p>
                    <p class="text-gray-600 mb-4">The memory foam ear cushions provide exceptional comfort, even during
                        extended listening sessions. Bluetooth 5.0 with aptX HD support delivers high-quality audio
                        streaming, while the built-in microphone allows for clear hands-free calls.</p>
                    <p class="text-gray-600">Package includes: Wireless headphones, carrying case, USB-C charging cable,
                        3.5mm audio cable, and quick start guide.</p>
                </div>

                <div id="specifications" class="tab-content">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Technical Specifications</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h4 class="font-medium text-gray-900 mb-2">General</h4>
                            <ul class="space-y-2 text-gray-600">
                                <li><span class="font-medium">Brand:</span> AudioPro</li>
                                <li><span class="font-medium">Model:</span> AP-WH300</li>
                                <li><span class="font-medium">Color:</span> Black</li>
                                <li><span class="font-medium">Weight:</span> 265g</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900 mb-2">Audio</h4>
                            <ul class="space-y-2 text-gray-600">
                                <li><span class="font-medium">Driver Size:</span> 40mm</li>
                                <li><span class="font-medium">Frequency Response:</span> 20Hz-20kHz</li>
                                <li><span class="font-medium">Noise Cancellation:</span> Active</li>
                                <li><span class="font-medium">Microphone:</span> Built-in</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900 mb-2">Connectivity</h4>
                            <ul class="space-y-2 text-gray-600">
                                <li><span class="font-medium">Bluetooth:</span> 5.0</li>
                                <li><span class="font-medium">Wireless Range:</span> 10m</li>
                                <li><span class="font-medium">Wired Connection:</span> 3.5mm</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900 mb-2">Battery</h4>
                            <ul class="space-y-2 text-gray-600">
                                <li><span class="font-medium">Battery Life:</span> 30 hours</li>
                                <li><span class="font-medium">Charging Time:</span> 2 hours</li>
                                <li><span class="font-medium">Charging Port:</span> USB-C</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div id="reviews" class="tab-content">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Customer Reviews</h3>
                    <div class="flex items-center mb-6">
                        <div class="mr-4">
                            <span class="text-4xl font-bold">4.8</span>
                            <span class="text-gray-500">/5</span>
                        </div>
                        <div>
                            <div class="flex items-center mb-1">
                                <span class="w-16 text-sm text-gray-600">5 stars</span>
                                <div class="w-48 bg-gray-200 rounded-full h-2.5 mx-2">
                                    <div class="bg-yellow-400 h-2.5 rounded-full" style="width: 80%"></div>
                                </div>
                                <span class="text-sm text-gray-600">1,024</span>
                            </div>
                            <div class="flex items-center mb-1">
                                <span class="w-16 text-sm text-gray-600">4 stars</span>
                                <div class="w-48 bg-gray-200 rounded-full h-2.5 mx-2">
                                    <div class="bg-yellow-400 h-2.5 rounded-full" style="width: 15%"></div>
                                </div>
                                <span class="text-sm text-gray-600">192</span>
                            </div>
                            <div class="flex items-center mb-1">
                                <span class="w-16 text-sm text-gray-600">3 stars</span>
                                <div class="w-48 bg-gray-200 rounded-full h-2.5 mx-2">
                                    <div class="bg-yellow-400 h-2.5 rounded-full" style="width: 3%"></div>
                                </div>
                                <span class="text-sm text-gray-600">38</span>
                            </div>
                            <div class="flex items-center mb-1">
                                <span class="w-16 text-sm text-gray-600">2 stars</span>
                                <div class="w-48 bg-gray-200 rounded-full h-2.5 mx-2">
                                    <div class="bg-yellow-400 h-2.5 rounded-full" style="width: 1%"></div>
                                </div>
                                <span class="text-sm text-gray-600">13</span>
                            </div>
                            <div class="flex items-center">
                                <span class="w-16 text-sm text-gray-600">1 star</span>
                                <div class="w-48 bg-gray-200 rounded-full h-2.5 mx-2">
                                    <div class="bg-yellow-400 h-2.5 rounded-full" style="width: 1%"></div>
                                </div>
                                <span class="text-sm text-gray-600">9</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="border-b border-gray-200 pb-6">
                            <div class="flex items-center mb-2">
                                <div class="flex mr-2">
                                    <i class="fas fa-star text-yellow-400"></i>
                                    <i class="fas fa-star text-yellow-400"></i>
                                    <i class="fas fa-star text-yellow-400"></i>
                                    <i class="fas fa-star text-yellow-400"></i>
                                    <i class="fas fa-star text-yellow-400"></i>
                                </div>
                                <span class="font-medium">Amazing sound quality!</span>
                            </div>
                            <p class="text-gray-600 mb-2">By John D. on October 12, 2023</p>
                            <p class="text-gray-600">These headphones exceeded my expectations. The noise cancellation
                                is incredible and the sound quality is crisp and clear. Very comfortable for long
                                listening sessions.</p>
                        </div>

                        <div class="border-b border-gray-200 pb-6">
                            <div class="flex items-center mb-2">
                                <div class="flex mr-2">
                                    <i class="fas fa-star text-yellow-400"></i>
                                    <i class="fas fa-star text-yellow-400"></i>
                                    <i class="fas fa-star text-yellow-400"></i>
                                    <i class="fas fa-star text-yellow-400"></i>
                                    <i class="far fa-star text-yellow-400"></i>
                                </div>
                                <span class="font-medium">Great headphones</span>
                            </div>
                            <p class="text-gray-600 mb-2">By Sarah M. on September 28, 2023</p>
                            <p class="text-gray-600">Love these headphones! The battery life is impressive and they're
                                very comfortable. Only reason I didn't give 5 stars is because the touch controls can be
                                a bit sensitive.</p>
                        </div>

                        <button class="mt-4 text-blue-600 hover:text-blue-800 font-medium">
                            See all 1,243 reviews <i class="fas fa-chevron-right ml-1"></i>
                        </button>
                    </div>
                </div>

                <div id="shipping" class="tab-content">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Shipping & Returns</h3>
                    <div class="space-y-4">
                        <div>
                            <h4 class="font-medium text-gray-900 mb-2">Shipping Information</h4>
                            <p class="text-gray-600">We offer free standard shipping on all orders. Orders are typically
                                processed within 1-2 business days and delivered within 3-5 business days.</p>
                            <p class="text-gray-600 mt-2">Expedited shipping options are available at checkout for an
                                additional fee.</p>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900 mb-2">Return Policy</h4>
                            <p class="text-gray-600">We offer a 30-day return policy. Items must be in original
                                condition with all packaging and accessories included.</p>
                            <p class="text-gray-600 mt-2">To initiate a return, please contact our customer service team
                                or visit the Returns Center in your account.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <div class="mt-12">
            <h2 class="text-xl font-bold text-gray-900 mb-6">You may also like</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Product Card 1 -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition duration-200">
                    <div class="relative">
                        <img src="images/laptop.jpeg" alt="Wireless Earbuds" class="w-full h-48 object-cover">
                        <div
                            class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                            -15%</div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900">Wireless Earbuds</h3>
                        <div class="mt-1 flex items-center">
                            <i class="fas fa-star text-yellow-400 text-sm"></i>
                            <span class="text-gray-600 text-sm ml-1">4.7</span>
                        </div>
                        <div class="mt-2">
                            <span class="text-gray-900 font-bold">$79.99</span>
                            <span class="text-gray-400 text-sm line-through ml-2">$94.99</span>
                        </div>
                    </div>
                </div>

                <!-- Product Card 2 -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition duration-200">
                    <div class="relative">
                        <img src="images/laptop.jpeg" alt="Bluetooth Speaker" class="w-full h-48 object-cover">
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900">Bluetooth Speaker</h3>
                        <div class="mt-1 flex items-center">
                            <i class="fas fa-star text-yellow-400 text-sm"></i>
                            <span class="text-gray-600 text-sm ml-1">4.5</span>
                        </div>
                        <div class="mt-2">
                            <span class="text-gray-900 font-bold">$59.99</span>
                        </div>
                    </div>
                </div>

                <!-- Product Card 3 -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition duration-200">
                    <div class="relative">
                        <img src="images/laptop.jpeg" alt="Headphone Stand" class="w-full h-48 object-cover">
                        <div
                            class="absolute top-2 right-2 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                            NEW</div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900">Headphone Stand</h3>
                        <div class="mt-1 flex items-center">
                            <i class="fas fa-star text-yellow-400 text-sm"></i>
                            <span class="text-gray-600 text-sm ml-1">4.8</span>
                        </div>
                        <div class="mt-2">
                            <span class="text-gray-900 font-bold">$29.99</span>
                        </div>
                    </div>
                </div>

                <!-- Product Card 4 -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition duration-200">
                    <div class="relative">
                        <img src="images/laptop.jpeg" alt="Audio Cable" class="w-full h-48 object-cover">
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900">Premium Audio Cable</h3>
                        <div class="mt-1 flex items-center">
                            <i class="fas fa-star text-yellow-400 text-sm"></i>
                            <span class="text-gray-600 text-sm ml-1">4.3</span>
                        </div>
                        <div class="mt-2">
                            <span class="text-gray-900 font-bold">$19.99</span>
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
        function changeImage(src) {
            document.getElementById('main-image').src = src;

            document.querySelectorAll('.thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            event.currentTarget.classList.add('active');
        }

        function openTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });

            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('border-blue-500', 'text-blue-600');
                button.classList.add('border-transparent', 'text-gray-500');
            });

            document.getElementById(tabId).classList.add('active');

            event.currentTarget.classList.remove('border-transparent', 'text-gray-500');
            event.currentTarget.classList.add('border-blue-500', 'text-blue-600');
        }

        document.querySelectorAll('.quantity-btn').forEach(button => {
            button.addEventListener('click', function () {
                const input = this.parentElement.querySelector('input');
                let value = parseInt(input.value);

                if (this.querySelector('.fa-minus')) {
                    if (value > 1) {
                        input.value = value - 1;
                    }
                } else if (this.querySelector('.fa-plus')) {
                    input.value = value + 1;
                }
            });
        });
    </script>
</body>

</html>