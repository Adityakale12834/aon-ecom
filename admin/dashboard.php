<?php
try {
    require_once("../includes/db.inc.php");
    $query = "SELECT * FROM order_items INNER JOIN orders ON orders.order_id = order_items.order_id LEFT JOIN customers ON customers.customer_id = orders.customer_id INNER JOIN products ON products.product_id = order_items.product_id;";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // echo json_encode($orders);
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>

<?php
try {
    require_once("../includes/db.inc.php");
    $query = "SELECT * FROM products";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // echo json_encode($products);
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>

<?php
try {
    require_once("../includes/db.inc.php");
    $query = "SELECT * FROM customers";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // echo json_encode($customers);
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>

<?php
$totalOrderSum = 0;
foreach ($orders as $order) {
    $totalOrderSum += $order['price'];
}
// echo "Total Order Sum: $totalOrderSum";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- Vertical Navbar -->
        <div class="hidden md:flex md:flex-shrink-0">
            <div class="flex flex-col w-64 bg-gradient-to-b from-slate-900 to-slate-800 text-white shadow-xl">
                <!-- Brand/Logo Section -->
                <div class="flex items-center justify-center h-20 px-4 border-b border-slate-700">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-cube text-2xl text-cyan-400"></i>
                        <h1
                            class="text-xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent">
                            AdminHub</h1>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="flex flex-col flex-grow px-4 py-6 overflow-y-auto space-y-2">
                    <!-- Dashboard (Active) -->
                    <a href="Dashboard.php"
                        class="flex items-center px-4 py-3 text-sm font-medium rounded-lg bg-gradient-to-r from-cyan-600/20 to-blue-600/20 border-l-4 border-cyan-400 shadow-md">
                        <i class="fas fa-tachometer-alt mr-3 text-cyan-400"></i>
                        <span class="font-semibold">Dashboard</span>
                    </a>

                    <!-- Products -->
                    <a href="Products.php"
                        class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 hover:bg-slate-700/50 hover:shadow-md group">
                        <i class="fas fa-boxes mr-3 text-slate-400 group-hover:text-cyan-400"></i>
                        <span class="group-hover:text-white">Products</span>
                        <span class="ml-auto px-2 py-1 text-xs rounded-full bg-cyan-600/30 text-cyan-200">3</span>
                    </a>

                    <!-- Orders -->
                    <a href="Orders.php"
                        class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 hover:bg-slate-700/50 hover:shadow-md group">
                        <i class="fas fa-shopping-cart mr-3 text-slate-400 group-hover:text-amber-400"></i>
                        <span class="group-hover:text-white">Orders</span>
                        <span class="ml-auto px-2 py-1 text-xs rounded-full bg-amber-600/30 text-amber-200">5+</span>
                    </a>

                    <!-- Offers -->
                    <a href="Offers.php"
                        class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 hover:bg-slate-700/50 hover:shadow-md group">
                        <i class="fas fa-tag mr-3 text-slate-400 group-hover:text-purple-400"></i>
                        <span class="group-hover:text-white">Offers</span>
                    </a>

                    <!-- Divider -->
                    <div class="border-t border-slate-700/50 my-2"></div>

                    <!-- Settings -->
                    <a href="#"
                        class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 hover:bg-slate-700/50 hover:shadow-md group mt-auto">
                        <i class="fas fa-cog mr-3 text-slate-400 group-hover:text-slate-300"></i>
                        <span class="group-hover:text-white">Settings</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex flex-col flex-1 overflow-hidden">
            <!-- Top Navigation -->
            <div class="flex items-center justify-between h-16 px-4 bg-white border-b border-gray-200">
                <div class="flex items-center">
                    <!-- Mobile menu button -->
                    <button class="md:hidden text-gray-500 focus:outline-none">
                        <i class="fas fa-bars"></i>
                    </button>
                    <!-- Search bar -->
                    <div class="relative ml-4">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="fas fa-search text-gray-400"></i>
                        </span>
                        <input type="text"
                            class="w-full py-2 pl-10 pr-4 text-gray-700 bg-gray-100 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="Search...">
                    </div>
                </div>
                <div class="flex items-center">
                    <!-- Notifications -->
                    <button
                        class="p-1 text-gray-500 rounded-full hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <i class="fas fa-bell"></i>
                    </button>
                    <!-- Profile dropdown -->
                    <div class="ml-4 relative">
                        <button class="flex items-center text-gray-500 hover:text-gray-700 focus:outline-none">
                            <img class="w-8 h-8 rounded-full"
                                src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                                alt="Admin">
                            <span class="ml-2">Admin</span>
                            <i class="fas fa-chevron-down ml-1"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="flex-1 overflow-auto p-4">
                <div class="mb-6">
                    <h2 class="text-2xl font-semibold text-gray-800">Dashboard Overview</h2>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <!-- Total Sales -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Total Sales</p>
                                <p class="text-2xl font-semibold text-gray-800">$<?php echo $totalOrderSum ?></p>
                                <!-- <p class="text-sm text-green-500 mt-1">
                                    <i class="fas fa-arrow-up mr-1"></i> 12.5% from last month
                                </p> -->
                            </div>
                            <div class="p-3 rounded-full bg-indigo-100 text-indigo-600">
                                <i class="fas fa-dollar-sign text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Total Orders -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Total Orders</p>
                                <p class="text-2xl font-semibold text-gray-800"><?php echo sizeof($orders) ?></p>
                                <!-- <p class="text-sm text-green-500 mt-1">
                                    <i class="fas fa-arrow-up mr-1"></i> 8.3% from last month
                                </p> -->
                            </div>
                            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                                <i class="fas fa-shopping-cart text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Total Products -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Total Products</p>
                                <p class="text-2xl font-semibold text-gray-800"><?php echo sizeof($products) ?></p>
                                <!-- <p class="text-sm text-green-500 mt-1">
                                    <i class="fas fa-arrow-up mr-1"></i> 5.2% from last month
                                </p> -->
                            </div>
                            <div class="p-3 rounded-full bg-green-100 text-green-600">
                                <i class="fas fa-boxes text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Total Customers -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Total Customers</p>
                                <p class="text-2xl font-semibold text-gray-800"><?php echo sizeof($customers) ?></p>
                                <!-- <p class="text-sm text-green-500 mt-1">
                                    <i class="fas fa-arrow-up mr-1"></i> 10.1% from last month
                                </p> -->
                            </div>
                            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                                <i class="fas fa-users text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders and Top Products -->
                <!-- Recent Orders and Top Products -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    <!-- Recent Orders -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-800">Recent Orders</h3>
                        </div>
                        <div class="divide-y divide-gray-200">
                            <?php foreach (array_slice($orders, 0, 5) as $order) { ?>
                                <div class="px-6 py-4 hover:bg-gray-50">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-medium text-indigo-600"><?php echo $order['order_id'] ?>
                                            </p>
                                            <p class="text-sm text-gray-500">
                                                <?php echo $order['first_name'] . " " . $order['last_name'] ?> -
                                                $<?php echo $order['price'] ?>
                                            </p>
                                        </div>
                                        <span
                                            class="px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">Delivered</span>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="px-6 py-4 bg-gray-50 text-right">
                            <a href="Orders.php" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">View
                                all orders</a>
                        </div>
                    </div>

                    <!-- Top Products -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-800">Top Selling Products</h3>
                        </div>
                        <div class="divide-y divide-gray-200">
                            <?php foreach (array_slice($products, 0, 5) as $product) { ?>
                                <div class="px-6 py-4 hover:bg-gray-50">
                                    <div class="flex items-center">
                                        <img class="w-10 h-10 rounded-md object-cover"
                                            src="../uploads/<?php echo !empty($product['image']) ? $product['image'] : 'default-product.jpg' ?>"
                                            alt="<?php echo $product['name'] ?>">
                                        <div class="ml-4">
                                            <p class="text-sm font-medium text-gray-800"><?php echo $product['name'] ?></p>
                                            <p class="text-sm text-gray-500">$<?php echo $product['price'] ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="px-6 py-4 bg-gray-50 text-right">
                            <a href="Products.php"
                                class="text-sm font-medium text-indigo-600 hover:text-indigo-500">View all products</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.min.js"
        integrity="sha384-RuyvpeZCxMJCqVUGFI0Do1mQrods/hhxYlcVfGPOfQtPJh0JCw12tUAZ/Mv10S7D"
        crossorigin="anonymous"></script>
</body>

</html>