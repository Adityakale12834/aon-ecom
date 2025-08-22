<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: signin.php");
    exit();
}

try {
    require_once("./includes/db.inc.php");
    $order_id = isset($_GET['o_id']) ? $_GET['o_id'] : null;

    if ($order_id) {
        $order_query = "SELECT * FROM orders WHERE order_id = :order_id AND customer_id = (select customer_id from customers where user_id = :user_id)";
        $order_stmt = $pdo->prepare($order_query);
        $order_stmt->execute(['order_id' => $order_id, 'user_id' => $_SESSION["user_id"]]);
        $order = $order_stmt->fetch(PDO::FETCH_ASSOC);
        // echo json_encode($order);
        if ($order) {
            $items_query = "SELECT * FROM order_items oi JOIN products p ON oi.product_id = p.product_id LEFT JOIN offers o ON o.product_id = p.product_id WHERE oi.order_id = :order_id";
            $items_stmt = $pdo->prepare($items_query);
            $items_stmt->execute(['order_id' => $order_id]);
            $order_items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);
            // echo "order_items:" . json_encode($order_items);
        }
    }
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>

<?php
$user_id = $_SESSION['user_id'];
try {
    require_once("includes/db.inc.php");
    $query = "SELECT * FROM customers where user_id = :user_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['user_id' => $user_id]);

    $userInfo = $stmt->fetch(PDO::FETCH_ASSOC);
    // echo "USER INFO : " . json_encode($userInfo);
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Order Details</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50">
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

    <!-- Order Details Section -->
    <div class="container max-w-7xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Order Details</h1>
            <a href="orders.php" class="text-sm text-[#FF8F9C] hover:text-gray-800">← Back to Orders</a>
        </div>

        <?php if (isset($order) && $order): ?>
            <!-- Order Summary -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Order Information</h3>
                        <p class="text-gray-600"><span class="font-medium">Order ID:</span>
                            #<?php echo $order['order_id']; ?></p>
                        <p class="text-gray-600"><span class="font-medium">Date:</span>
                            <?php echo date('F j, Y', strtotime($order['order_date'])); ?></p>
                        <p class="text-gray-600"><span class="font-medium">Status:</span>
                            <span class="px-2 py-1 rounded-full text-xs font-medium 
                <?php echo $order['status'] === 'Delivered' ? 'bg-green-100 text-green-800' :
                    ($order['status'] === 'Shipped' ? 'bg-blue-100 text-blue-800' :
                        ($order['status'] === 'Processing' ? 'bg-yellow-100 text-yellow-800' :
                            'bg-gray-100 text-gray-800')); ?>">
                                <?php echo $order['status']; ?>
                            </span>
                        </p>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Shipping Address</h3>
                        <p class="text-gray-600"><?php echo $userInfo['first_name'] . " " . $userInfo['last_name']; ?></p>
                        <p class="text-gray-600"><?php echo $userInfo['address']; ?></p>
                        <p class="text-gray-600">
                            <?php echo $userInfo['city'] . ', ' . $userInfo['zip']; ?>
                        </p>
                        <p class="text-gray-600"><?php echo $userInfo['country']; ?></p>
                        <p class="text-gray-600"><?php echo $userInfo['phone']; ?></p>
                    </div>
                </div>

                <!-- Delivery Status Timeline -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Delivery Status</h3>
                    <div class="relative">
                        <!-- Timeline -->
                        <div class="flex items-center justify-between">
                            <!-- Step 1: Order Placed -->
                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center 
                  <?php echo $order['status'] === 'Processing' || $order['status'] === 'Shipped' || $order['status'] === 'Delivered' ?
                      'bg-[#FF8F9C] text-white' : 'bg-gray-200 text-gray-600'; ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <span class="text-xs mt-2 font-medium">Order Placed</span>
                                <span
                                    class="text-xs text-gray-500"><?php echo date('M j', strtotime($order['order_date'])); ?></span>
                            </div>

                            <!-- Step 2: Processing -->
                            <div
                                class="h-1 flex-1 mx-2 <?php echo $order['status'] === 'Processing' || $order['status'] === 'Shipped' || $order['status'] === 'Delivered' ? 'bg-[#FF8F9C]' : 'bg-gray-200'; ?>">
                            </div>

                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center 
                  <?php echo $order['status'] === 'Processing' || $order['status'] === 'Shipped' || $order['status'] === 'Delivered' ?
                      'bg-[#FF8F9C] text-white' : 'bg-gray-200 text-gray-600'; ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <span class="text-xs mt-2 font-medium">Processing</span>
                                <span class="text-xs text-gray-500">
                                    <?php echo $order['status'] === 'Processing' || $order['status'] === 'Shipped' || $order['status'] === 'Delivered' ?
                                        date('M j', strtotime($order['order_date'] . ' +1 day')) : ''; ?>
                                </span>
                            </div>

                            <!-- Step 3: Shipped -->
                            <div
                                class="h-1 flex-1 mx-2 <?php echo $order['status'] === 'Shipped' || $order['status'] === 'Delivered' ? 'bg-[#FF8F9C]' : 'bg-gray-200'; ?>">
                            </div>

                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center 
                  <?php echo $order['status'] === 'Shipped' || $order['status'] === 'Delivered' ?
                      'bg-[#FF8F9C] text-white' : 'bg-gray-200 text-gray-600'; ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <span class="text-xs mt-2 font-medium">Shipped</span>
                                <span class="text-xs text-gray-500">
                                    <?php echo $order['status'] === 'Shipped' || $order['status'] === 'Delivered' ?
                                        date('M j', strtotime($order['order_date'] . ' +3 days')) : ''; ?>
                                </span>
                            </div>

                            <!-- Step 4: Delivered -->
                            <div
                                class="h-1 flex-1 mx-2 <?php echo $order['status'] === 'Delivered' ? 'bg-[#FF8F9C]' : 'bg-gray-200'; ?>">
                            </div>

                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center 
                  <?php echo $order['status'] === 'Delivered' ?
                      'bg-[#FF8F9C] text-white' : 'bg-gray-200 text-gray-600'; ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <span class="text-xs mt-2 font-medium">Delivered</span>
                                <span class="text-xs text-gray-500">
                                    <?php echo $order['status'] === 'Delivered' ?
                                        date('M j', strtotime($order['order_date'] . ' +5 days')) : ''; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tracking Information -->
                <?php if ($order['status'] === 'Shipped' || $order['status'] === 'Delivered'): ?>
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Tracking Information</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                                <div>
                                    <p class="text-gray-600"><span class="font-medium">Carrier:</span>
                                        <?php echo $order['shipping_carrier'] ?? 'FedEx'; ?></p>
                                    <p class="text-gray-600"><span class="font-medium">Tracking Number:</span>
                                        <?php echo $order['tracking_number'] ?? '1234567890'; ?></p>
                                </div>
                                <a href="#" class="mt-2 md:mt-0 text-sm text-[#FF8F9C] hover:text-gray-800">Track Package →</a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Order Items -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Items</h3>

                <div class="divide-y divide-gray-200">
                    <?php foreach ($order_items as $item): ?>
                        <div onclick="window.location='ProductDetails.php?p_id=<?php echo $item['product_id'] ?>'"
                            class="py-4 flex flex-col md:flex-row cursor-pointer">
                            <div class="flex-shrink-0 mb-4 md:mb-0">
                                <img src="uploads/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>"
                                    class="w-20 h-20 object-cover rounded">
                            </div>
                            <div class="flex-grow md:ml-4">
                                <h4 class="text-md font-medium text-gray-800"><?php echo $item['name']; ?></h4>
                                <p class="text-sm text-gray-600">Quantity: <?php echo $item['quantity']; ?></p>
                                <p class="text-sm text-gray-600">Price: $<?php echo number_format($item['price'], 2); ?></p>
                            </div>
                            <div class="mt-4 md:mt-0 md:text-right">
                                <p class="text-md font-medium text-gray-800">
                                    $<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                                <a href="#" class="text-sm text-[#FF8F9C] hover:text-gray-800">View Product</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Order Summary -->
            <!-- <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Summary</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-medium text-gray-800 mb-2">Payment Method</h4>
                        <div class="flex items-center">
                            <div class="w-10 h-6 bg-gray-200 rounded flex items-center justify-center mr-2">
                                <?php if ($order['payment_method'] === 'Credit Card'): ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-600" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                    </svg>
                                <?php elseif ($order['payment_method'] === 'PayPal'): ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-500" viewBox="0 0 24 24"
                                        fill="currentColor">
                                        <path
                                            d="M7.5 6.5C7.5 8.981 9.519 11 12 11s4.5-2.019 4.5-4.5S14.481 2 12 2 7.5 4.019 7.5 6.5zM20 21h1v-1c0-3.859-3.141-7-7-7h-4c-3.86 0-7 3.141-7 7v1h17z" />
                                    </svg>
                                <?php else: ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-600" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                <?php endif; ?>
                            </div>
                            <span class="text-gray-600"><?php echo $order['payment_method']; ?> ending in
                                <?php echo substr($order['payment_details'], -4); ?></span>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="text-gray-800">$<?php echo number_format($order['subtotal'], 2); ?></span>
                        </div>
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Shipping</span>
                            <span class="text-gray-800">$<?php echo number_format($order['shipping_cost'], 2); ?></span>
                        </div>
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Tax</span>
                            <span class="text-gray-800">$<?php echo number_format($order['tax'], 2); ?></span>
                        </div>
                        <div class="flex justify-between font-medium text-lg mt-4 pt-4 border-t border-gray-200">
                            <span class="text-gray-800">Total</span>
                            <span class="text-gray-800">$<?php echo number_format($order['total'], 2); ?></span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex flex-col sm:flex-row gap-3">
                    <button onclick="window.print()"
                        class="bg-white border border-gray-300 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-50 transition">
                        Print Invoice
                    </button>
                    <button class="bg-[#FF8F9C] text-white px-4 py-2 rounded-md hover:bg-[#e57f8c] transition">
                        Download Invoice
                    </button>
                    <?php if ($order['status'] === 'Delivered'): ?>
                        <button
                            class="bg-white border border-gray-300 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-50 transition ml-auto">
                            Leave a Review
                        </button>
                    <?php endif; ?>
                </div>
            </div> -->
        <?php else: ?>
            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-xl font-medium text-gray-800 mt-4">Order Not Found</h3>
                <p class="text-gray-600 mt-2">We couldn't find the order you're looking for.</p>
                <a href="orders.php" class="mt-4 inline-block text-[#FF8F9C] hover:text-gray-800">View All Orders</a>
            </div>
        <?php endif; ?>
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
</body>

</html>