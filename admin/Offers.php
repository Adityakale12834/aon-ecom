<?php
try {
    require_once("../includes/db.inc.php");
    $query = "SELECT * FROM Products LEFT JOIN offers ON offers.product_id = Products.product_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $offers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // echo json_encode($offers);
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}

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
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Product Offers</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
    <style>
        .offer-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .badge-chip {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
    </style>
</head>

<body class="bg-gray-50 font-sans">
    <div class="flex h-screen">
        <!-- Sidebar -->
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
                    <!-- Dashboard - Add 'active' class to make this item active -->
                    <a href="Dashboard.php"
                        class="nav-item flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 hover:bg-slate-700/50 hover:shadow-md group active">
                        <i
                            class="fas fa-tachometer-alt mr-3 text-slate-400 group-hover:text-cyan-400 active:text-cyan-400"></i>
                        <span class="group-hover:text-white">Dashboard</span>
                    </a>

                    <!-- Products - Remove 'active' class from others when one is active -->
                    <a href="Products.php"
                        class="nav-item flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 hover:bg-slate-700/50 hover:shadow-md group">
                        <i class="fas fa-boxes mr-3 text-slate-400 group-hover:text-cyan-400"></i>
                        <span class="group-hover:text-white">Products</span>
                        <span class="ml-auto px-2 py-1 text-xs rounded-full bg-cyan-600/30 text-cyan-200">3</span>
                    </a>

                    <!-- Orders -->
                    <a href="Orders.php"
                        class="nav-item flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 hover:bg-slate-700/50 hover:shadow-md group">
                        <i class="fas fa-shopping-cart mr-3 text-slate-400 group-hover:text-amber-400"></i>
                        <span class="group-hover:text-white">Orders</span>
                        <span class="ml-auto px-2 py-1 text-xs rounded-full bg-amber-600/30 text-amber-200">5+</span>
                    </a>

                    <!-- Offers -->
                    <a href="Offers.php"
                        class="nav-item flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 hover:bg-slate-700/50 hover:shadow-md group">
                        <i class="fas fa-tag mr-3 text-slate-400 group-hover:text-purple-400"></i>
                        <span class="group-hover:text-white">Offers</span>
                    </a>

                    <!-- Divider -->
                    <div class="border-t border-slate-700/50 my-2"></div>

                    <!-- Settings -->
                    <a href="#"
                        class="nav-item flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 hover:bg-slate-700/50 hover:shadow-md group mt-auto">
                        <i class="fas fa-cog mr-3 text-slate-400 group-hover:text-slate-300"></i>
                        <span class="group-hover:text-white">Settings</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-auto">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm p-4 flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">Product Offers</h2>
                    <p class="text-sm text-gray-500">Manage special offers and discounts</p>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="p-2 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600">
                        <i class="fas fa-bell"></i>
                    </button>
                    <div class="flex items-center space-x-2">
                        <img src="https://via.placeholder.com/40" alt="Admin" class="rounded-full h-8 w-8">
                        <span class="font-medium text-sm">Admin User</span>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="p-6">
                <!-- Action Bar -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Current Product Offers</h3>
                        <p class="text-sm text-gray-500">View and manage all active and upcoming offers</p>
                    </div>
                    <button type="button" class="btn btn-primary flex items-center gap-2" data-bs-toggle="modal"
                        data-bs-target="#offerModal">
                        <i class="fas fa-plus"></i>
                        <span>Create New Offer</span>
                    </button>
                </div>

                <!-- Products List -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 p-6">
                        <!-- Product Card 1 -->
                        <?php foreach ($offers as $offer) { ?>
                            <div
                                class="bg-white rounded-lg border border-gray-200 overflow-hidden offer-card transition-all duration-300">
                                <div class="relative">
                                    <img src="../uploads/<?php echo $offer['image'] ?>" alt="<?php echo $offer['name'] ?>"
                                        class="w-full h-40 object-cover">
                                    <div class="absolute top-2 right-2">
                                        <?php if (!empty($offer["badge_text"])): ?>
                                            <span class="badge-chip bg-red-500 text-white">
                                                <?php echo $offer["badge_text"]; ?>
                                            </span>
                                        <?php endif; ?>

                                    </div>
                                </div>
                                <div class="p-4">
                                    <h4 class="font-semibold text-gray-800"><?php echo $offer['name'] ?></h4>
                                    <div class="flex justify-between items-center mt-2">
                                        <span class="text-gray-600"><?php echo $offer['price'] ?></span>

                                        <button class="text-sm text-red-600 hover:text-blue-800 font-medium add-offer-btn"
                                            onclick="handleDelete('<?php echo $offer['offer_id'] ?>')">
                                            Delete Offer
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </main>
        </div>

        <!-- Create Offer Modal -->
        <div class="modal fade" id="offerModal" tabindex="-1" aria-labelledby="offerModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content overflow-hidden border-0 shadow-xl">
                    <!-- Modal Header with Gradient -->
                    <div
                        class="modal-header bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-500 text-white py-4">
                        <div class="w-full flex justify-between items-center">
                            <div>
                                <h5 class="modal-title text-xl font-bold tracking-wide" id="offerModalLabel">Create
                                    Product Offer</h5>
                                <p class="text-sm text-blue-100 mt-1">Boost your sales with attractive offers</p>
                            </div>
                            <button type="button"
                                class="btn-close btn-close-white opacity-80 hover:opacity-100 transition-opacity"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body bg-gray-50 p-6">
                        <!-- Product Search Section -->
                        <div id="productSearchSection">
                            <div class="mb-6">
                                <label for="productSearch" class="block text-sm font-medium text-gray-700 mb-2">
                                    Search Product <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" id="productSearch"
                                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        placeholder="Search by product name or ID">
                                    <div class="absolute right-3 top-1/2 -translate-y-1/2">
                                        <i class="fas fa-search text-gray-400"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Search Results -->
                            <div id="searchResults"
                                class="max-h-60 overflow-y-auto border border-gray-200 rounded-lg hidden">
                                <ul class="divide-y divide-gray-200">
                                    <!-- Results will be populated here by JavaScript -->
                                </ul>
                            </div>
                        </div>

                        <!-- Offer Form (initially hidden) -->
                        <form id="offerForm" method="post" class="hidden" action="../includes/formAddOffers.php">
                            <!-- Product Preview Card -->
                            <div class="bg-white rounded-xl shadow-sm p-5 mb-6 border border-gray-100">
                                <div class="flex flex-col md:flex-row gap-5">
                                    <div class="flex-shrink-0">
                                        <img id="productImagePreview" src="https://via.placeholder.com/200"
                                            alt="Product"
                                            class="rounded-lg w-40 h-40 object-contain border border-gray-200">
                                    </div>
                                    <div class="flex-grow">
                                        <h4 id="productNamePreview" class="font-bold text-xl text-gray-800 mb-1">Product
                                            Name</h4>
                                        <p class="text-gray-600 mb-2">Original Price:
                                            <span id="productPricePreview" class="font-medium">$0.00</span>
                                        </p>

                                        <div id="discountedPricePreview" class="hidden mt-3 p-3 bg-blue-50 rounded-lg">
                                            <div class="flex items-center gap-3">
                                                <span class="font-medium text-gray-700">Discounted Price:</span>
                                                <span id="calculatedPrice"
                                                    class="text-2xl font-bold text-green-600">$0.00</span>
                                            </div>
                                            <div class="mt-1 flex items-center gap-2">
                                                <span
                                                    class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                                                    You save <span id="savingsAmount" class="font-bold">$0.00</span>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="font-md text-gray-700 my-1">
                                            Inventory : <span id="productStockQuantityPreview"
                                                class="font-sm text-md text-gray-600 font-bold "></span>
                                        </div>
                                        <div class="text-md text-gray-700 my-1">
                                            Category : <span id="productCategoryPreview"
                                                class="text-md text-gray-600 font-bold"></span>
                                        </div>
                                        <input type="hidden" id="productId" name="productId">
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <!-- Offer Type -->
                                <div class="space-y-1">
                                    <label for="offerType" class="block text-sm font-medium text-gray-700">
                                        Offer Type <span class="text-red-500">*</span>
                                    </label>
                                    <select
                                        class="form-select w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        id="offerType" name="offerType" required>
                                        <option value="">Select offer type</option>
                                        <option value="percentage" class="py-2">Percentage Discount</option>
                                        <option value="fixed">Fixed Amount Discount</option>
                                        <option value="bundle">Bundle Offer</option>
                                        <option value="flash">Flash Sale</option>
                                        <option value="bogo">Buy One Get One</option>
                                    </select>
                                </div>

                                <!-- Discount Value (conditional) -->
                                <div class="space-y-1" id="discountValueContainer">
                                    <label for="discountValue" class="block text-sm font-medium text-gray-700">
                                        Discount Value <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="number"
                                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                            id="discountValue" name="discountValue" min="0" step="0.01"
                                            placeholder="0.00">
                                        <span
                                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 font-medium"
                                            id="discountUnit">%</span>
                                    </div>
                                </div>

                                <div class="col-span-full space-y-1 hidden" id="bundleItemsContainer">
                                    <label for="bundleItems" class="block text-sm font-medium text-gray-700">
                                        Bundle Items <span class="text-red-500">*</span>
                                    </label>
                                    <textarea
                                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        id="bundleItems" rows="2" name="bundleItems"
                                        placeholder="Describe what's included in the bundle"></textarea>
                                </div>

                                <!-- Offer Badge -->
                                <div class="space-y-1">
                                    <label for="offerBadge" class="block text-sm font-medium text-gray-700">
                                        Offer Badge
                                    </label>
                                    <div class="relative">
                                        <input type="text"
                                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                            id="offerBadge" name="offerBadge" placeholder="e.g., SALE, DEAL, LIMITED">
                                        <div class="absolute right-3 top-1/2 -translate-y-1/2">
                                            <span
                                                class="px-2 py-1 text-xs font-bold rounded bg-gradient-to-r from-pink-500 to-rose-500 text-white shadow-sm">PREVIEW</span>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">This will appear on the product card</p>
                                </div>

                                <!-- Display Priority -->
                                <div class="space-y-1">
                                    <label for="offerPriority" class="block text-sm font-medium text-gray-700">
                                        Display Priority
                                    </label>
                                    <select
                                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        id="offerPriority" name="priority">
                                        <option value="normal">Normal</option>
                                        <option value="high">High (Highlighted)</option>
                                        <option value="featured">Featured (Prominent)</option>
                                    </select>
                                </div>

                                <!-- Date Range -->
                                <div class="space-y-1">
                                    <label for="startDate" class="block text-sm font-medium text-gray-700">
                                        Start Date & Time <span class="text-red-500">*</span>
                                    </label>
                                    <input type="datetime-local"
                                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        id="startDate" name="startDate" required>
                                </div>

                                <div class="space-y-1">
                                    <label for="endDate" class="block text-sm font-medium text-gray-700">
                                        End Date & Time <span class="text-red-500">*</span>
                                    </label>
                                    <input type="datetime-local"
                                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        id="endDate" name="endDate" required>
                                </div>

                                <!-- Terms and Conditions -->
                                <div class="col-span-full space-y-1">
                                    <label for="offerTerms" class="block text-sm font-medium text-gray-700">
                                        Terms & Conditions
                                    </label>
                                    <textarea
                                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        id="offerTerms" name="terms" rows="3"
                                        placeholder="Any special terms for this offer..."></textarea>
                                </div>

                                <!-- Status Toggle -->
                                <div class="col-span-full flex justify-between">
                                    <div class="flex items-center">
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" class="sr-only peer" id="offerStatus" name="isActive"
                                                checked>
                                            <div
                                                class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                                            </div>
                                            <span class="ml-3 text-sm font-medium text-gray-700">Activate this
                                                offer</span>
                                        </label>
                                    </div>
                                    <button type="submit"
                                        class="px-6 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-blue-300 shadow-md transition-all"
                                        id="saveOfferBtn">
                                        Save Offer
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer bg-gray-100 px-6 py-4 border-t border-gray-200 flex justify-between">
                        <button type="button"
                            class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <div class="flex gap-3">
                            <button type="button" id="backToSearchBtn"
                                class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all hidden">
                                Back to Search
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!-- Update Edit Modal -->
        <div class="modal fade" id="offerModal" tabindex="-1" aria-labelledby="offerModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content overflow-hidden border-0 shadow-xl">
                    <!-- Modal Header with Gradient -->
                    <div
                        class="modal-header bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-500 text-white py-4">
                        <div class="w-full flex justify-between items-center">
                            <div>
                                <h5 class="modal-title text-xl font-bold tracking-wide" id="offerModalLabel">Create
                                    Product Offer</h5>
                                <p class="text-sm text-blue-100 mt-1">Boost your sales with attractive offers</p>
                            </div>
                            <button type="button"
                                class="btn-close btn-close-white opacity-80 hover:opacity-100 transition-opacity"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body bg-gray-50 p-6">
                        <form id="offerForm">
                            <!-- Product Preview Card -->
                            <div class="bg-white rounded-xl shadow-sm p-5 mb-6 border border-gray-100">
                                <div class="flex flex-col md:flex-row gap-5">
                                    <div class="flex-shrink-0">
                                        <img id="productImagePreview" src="https://via.placeholder.com/200"
                                            alt="Product"
                                            class="rounded-lg w-40 h-40 object-contain border border-gray-200">
                                    </div>
                                    <div class="flex-grow">
                                        <h4 id="productNamePreview" class="font-bold text-xl text-gray-800 mb-1">Product
                                            Name</h4>
                                        <p class="text-gray-600 mb-2">Original Price:
                                            <span id="productPricePreview" class="font-medium">$0.00</span>
                                        </p>

                                        <div id="discountedPricePreview" class="hidden mt-3 p-3 bg-blue-50 rounded-lg">
                                            <div class="flex items-center gap-3">
                                                <span class="font-medium text-gray-700">Discounted Price:</span>
                                                <span id="calculatedPrice"
                                                    class="text-2xl font-bold text-green-600">$0.00</span>
                                            </div>
                                            <div class="mt-1 flex items-center gap-2">
                                                <span
                                                    class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                                                    You save <span id="savingsAmount" class="font-bold">$0.00</span>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="font-md text-gray-700 my-1">
                                            Inventory : <span id="productStockQuantityPreview"
                                                class="font-sm text-md text-gray-600 font-bold "></span>
                                        </div>
                                        <div class="text-md text-gray-700 my-1">
                                            Category : <span id="productCategoryPreview"
                                                class="text-md text-gray-600 font-bold"></span>
                                        </div>
                                        <input type="hidden" id="productId">
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <!-- Offer Type -->
                                <div class="space-y-1">
                                    <label for="offerType" class="block text-sm font-medium text-gray-700">
                                        Offer Type <span class="text-red-500">*</span>
                                    </label>
                                    <select
                                        class="form-select w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        id="offerType" required>
                                        <option value="">Select offer type</option>
                                        <option value="percentage" class="py-2">Percentage Discount</option>
                                        <option value="fixed">Fixed Amount Discount</option>
                                        <option value="bundle">Bundle Offer</option>
                                        <option value="flash">Flash Sale</option>
                                        <option value="bogo">Buy One Get One</option>
                                    </select>
                                </div>

                                <!-- Discount Value (conditional) -->
                                <div class="space-y-1" id="discountValueContainer">
                                    <label for="discountValue" class="block text-sm font-medium text-gray-700">
                                        Discount Value <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="number"
                                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                            id="discountValue" min="0" step="0.01" placeholder="0.00">
                                        <span
                                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 font-medium"
                                            id="discountUnit">%</span>
                                    </div>
                                </div>

                                <!-- Bundle Items (conditional) -->
                                <div class="col-span-full space-y-1 hidden" id="bundleItemsContainer">
                                    <label for="bundleItems" class="block text-sm font-medium text-gray-700">
                                        Bundle Items <span class="text-red-500">*</span>
                                    </label>
                                    <textarea
                                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        id="bundleItems" rows="2"
                                        placeholder="Describe what's included in the bundle"></textarea>
                                </div>

                                <!-- Offer Badge -->
                                <div class="space-y-1">
                                    <label for="offerBadge" class="block text-sm font-medium text-gray-700">
                                        Offer Badge
                                    </label>
                                    <div class="relative">
                                        <input type="text"
                                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                            id="offerBadge" placeholder="e.g., SALE, DEAL, LIMITED">
                                        <div class="absolute right-3 top-1/2 -translate-y-1/2">
                                            <span
                                                class="px-2 py-1 text-xs font-bold rounded bg-gradient-to-r from-pink-500 to-rose-500 text-white shadow-sm">PREVIEW</span>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">This will appear on the product card</p>
                                </div>

                                <!-- Display Priority -->
                                <div class="space-y-1">
                                    <label for="offerPriority" class="block text-sm font-medium text-gray-700">
                                        Display Priority
                                    </label>
                                    <select
                                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        id="offerPriority">
                                        <option value="normal">Normal</option>
                                        <option value="high">High (Highlighted)</option>
                                        <option value="featured">Featured (Prominent)</option>
                                    </select>
                                </div>

                                <!-- Date Range -->
                                <div class="space-y-1">
                                    <label for="startDate" class="block text-sm font-medium text-gray-700">
                                        Start Date & Time <span class="text-red-500">*</span>
                                    </label>
                                    <input type="datetime-local"
                                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        id="startDate" required>
                                </div>

                                <div class="space-y-1">
                                    <label for="endDate" class="block text-sm font-medium text-gray-700">
                                        End Date & Time <span class="text-red-500">*</span>
                                    </label>
                                    <input type="datetime-local"
                                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        id="endDate" required>
                                </div>

                                <!-- Terms and Conditions -->
                                <div class="col-span-full space-y-1">
                                    <label for="offerTerms" class="block text-sm font-medium text-gray-700">
                                        Terms & Conditions
                                    </label>
                                    <textarea
                                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                        id="offerTerms" rows="3"
                                        placeholder="Any special terms for this offer..."></textarea>
                                </div>

                                <!-- Status Toggle -->
                                <div class="col-span-full">
                                    <div class="flex items-center">
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" class="sr-only peer" id="offerStatus" checked>
                                            <div
                                                class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                                            </div>
                                            <span class="ml-3 text-sm font-medium text-gray-700">Activate this
                                                offer</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer bg-gray-100 px-6 py-4 border-t border-gray-200 flex justify-between">
                        <button type="button"
                            class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <div class="flex gap-3">
                            <button type="button"
                                class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-red-500 to-rose-500 rounded-lg hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-red-300 shadow-sm transition-all hidden"
                                id="removeOfferBtn">
                                Remove Offer
                            </button>
                            <button type="button"
                                class="px-6 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-blue-300 shadow-md transition-all"
                                id="saveOfferBtn">
                                Save Offer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.min.js"></script>
    <script>
        // Initialize modal and form interactions
        document.addEventListener('DOMContentLoaded', function () {
            const offerModal = new bootstrap.Modal(document.getElementById('offerModal'));
            const offerForm = document.getElementById('offerForm');

            // Handle add offer button clicks
            document.querySelectorAll('.add-offer-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const productId = this.getAttribute('data-product-id');
                    const productName = this.getAttribute('data-product-name');
                    const productPrice = this.getAttribute('data-product-price');
                    const productImage = this.getAttribute('data-product-image');
                    const productStockQuantity = this.getAttribute('data-product-stock_quantity');
                    const productCategory = this.getAttribute('data-product-category');
                    // const productId = this.getAttribute('data-product-product_id');


                    // Set modal title and reset form
                    document.getElementById('offerModalLabel').textContent = 'Create Offer for ' + productName;
                    document.getElementById('productId').value = productId;
                    document.getElementById('productNamePreview').textContent = productName;
                    document.getElementById('productPricePreview').textContent = '$' + parseFloat(productPrice).toFixed(2);
                    document.getElementById('productImagePreview').src = productImage;
                    document.getElementById('productStockQuantityPreview').textContent = productStockQuantity;
                    document.getElementById('productCategoryPreview').textContent = productCategory;
                    // document.getElementById('productIdPreview').src = productId;

                    // Reset form fields
                    offerForm.reset();
                    document.getElementById('discountedPricePreview').classList.add('hidden');
                    document.getElementById('removeOfferBtn').style.display = 'none';

                    // Show modal
                    offerModal.show();
                });
            });

            // Handle edit offer button clicks
            document.querySelectorAll('.edit-offer-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const productId = this.getAttribute('data-product-id');
                    const productName = this.getAttribute('data-product-name');
                    const productPrice = this.getAttribute('data-product-price');
                    const productImage = this.getAttribute('data-product-image');
                    const offerType = this.getAttribute('data-offer-type');

                    // Set modal title and product info
                    document.getElementById('offerModalLabel').textContent = 'Edit Offer for ' + productName;
                    document.getElementById('productId').value = productId;
                    document.getElementById('productNamePreview').textContent = productName;
                    document.getElementById('productPricePreview').textContent = '$' + parseFloat(productPrice).toFixed(2);
                    document.getElementById('productImagePreview').src = productImage;

                    // Set offer details
                    document.getElementById('offerType').value = offerType;

                    if (offerType === 'percentage' || offerType === 'fixed') {
                        document.getElementById('discountValue').value = this.getAttribute('data-discount-value');
                        updatePricePreview(parseFloat(productPrice), offerType, parseFloat(this.getAttribute('data-discount-value')));
                    } else if (offerType === 'bundle') {
                        document.getElementById('bundleItems').value = this.getAttribute('data-bundle-items');
                    }

                    // Set dates
                    document.getElementById('startDate').value = this.getAttribute('data-start-date');
                    document.getElementById('endDate').value = this.getAttribute('data-end-date');

                    // Show remove button
                    document.getElementById('removeOfferBtn').style.display = 'block';

                    // Show modal
                    offerModal.show();
                });
            });

            // Handle offer type changes
            document.getElementById('offerType').addEventListener('change', function () {
                const offerType = this.value;
                const price = parseFloat(document.getElementById('productPricePreview').textContent.replace('$', ''));

                // Show/hide relevant fields
                if (offerType === 'percentage' || offerType === 'fixed') {
                    document.getElementById('discountValueContainer').style.display = 'block';
                    document.getElementById('bundleItemsContainer').style.display = 'none';

                    // Update unit display
                    document.getElementById('discountUnit').textContent = offerType === 'percentage' ? '%' : '$';

                    // Enable discount value field
                    document.getElementById('discountValue').disabled = false;

                    // Update price preview if value exists
                    const discountValue = parseFloat(document.getElementById('discountValue').value);
                    if (!isNaN(discountValue)) {
                        updatePricePreview(price, offerType, discountValue);
                    }
                } else if (offerType === 'bundle') {
                    document.getElementById('discountValueContainer').style.display = 'none';
                    document.getElementById('bundleItemsContainer').style.display = 'block';
                    document.getElementById('discountedPricePreview').classList.add('hidden');
                } else {
                    document.getElementById('discountValueContainer').style.display = 'none';
                    document.getElementById('bundleItemsContainer').style.display = 'none';
                    document.getElementById('discountedPricePreview').classList.add('hidden');
                }
            });

            // Handle discount value changes
            document.getElementById('discountValue').addEventListener('input', function () {
                const offerType = document.getElementById('offerType').value;
                const price = parseFloat(document.getElementById('productPricePreview').textContent.replace('$', ''));
                const discountValue = parseFloat(this.value);

                if (!isNaN(discountValue)) {
                    updatePricePreview(price, offerType, discountValue);
                }
            });

            // Save offer button
            document.getElementById('saveOfferBtn').addEventListener('click', function () {
                if (offerForm.checkValidity()) {
                    // Here you would typically send the data to your backend
                    alert('Offer saved successfully!');
                    offerModal.hide();

                    // In a real app, you would update the UI with the new offer data
                    // and potentially refresh the page or the specific product card
                } else {
                    offerForm.reportValidity();
                }
            });

            // Remove offer button
            document.getElementById('removeOfferBtn').addEventListener('click', function () {
                if (confirm('Are you sure you want to remove this offer?')) {
                    // Here you would typically send a request to your backend to remove the offer
                    alert('Offer removed successfully!');
                    offerModal.hide();

                    // In a real app, you would update the UI to show the product has no offer
                }
            });

            // Function to update the price preview
            function updatePricePreview(originalPrice, offerType, discountValue) {
                if (offerType === 'percentage') {
                    const discountAmount = originalPrice * (discountValue / 100);
                    const discountedPrice = originalPrice - discountAmount;

                    document.getElementById('calculatedPrice').textContent = '$' + discountedPrice.toFixed(2);
                    document.getElementById('savingsAmount').textContent = '$' + discountAmount.toFixed(2) + ' (' + discountValue + '%)';
                } else if (offerType === 'fixed') {
                    const discountedPrice = originalPrice - discountValue;

                    document.getElementById('calculatedPrice').textContent = '$' + discountedPrice.toFixed(2);
                    document.getElementById('savingsAmount').textContent = '$' + discountValue.toFixed(2);
                }

                document.getElementById('discountedPricePreview').classList.remove('hidden');
            }
        });




        // Create Modal products Function
        getProducts();
        function getProducts() {
            const data = <?php echo json_encode(json_encode($products)); ?>; // Double JSON encode
            const products = JSON.parse(data);
            return products;
        }


        document.addEventListener('DOMContentLoaded', function () {
            const offerModal = new bootstrap.Modal(document.getElementById('offerModal'));
            const productSearch = document.getElementById('productSearch');
            const searchResults = document.getElementById('searchResults');
            const offerForm = document.getElementById('offerForm');
            const backToSearchBtn = document.getElementById('backToSearchBtn');

            // Sample product data - in a real app, you would fetch this from your server
            const products = getProducts();

            productSearch.addEventListener('input', function () {
                const searchTerm = this.value.toLowerCase().trim();

                if (searchTerm.length < 2) {
                    searchResults.classList.add('hidden');
                    return;
                }

                const products = getProducts();

                const filteredProducts = products.filter(product => {
                    if (!product || product.product_id === undefined || product.name === undefined) return false;
                    return product.product_id.toString().toLowerCase().includes(searchTerm) || product.name.toString().toLowerCase().includes(searchTerm);
                });
                displaySearchResults(filteredProducts);
            });


            function displaySearchResults(products) {
                const resultsList = searchResults.querySelector('ul');
                resultsList.innerHTML = '';

                if (products.length === 0) {
                    resultsList.innerHTML = '<li class="p-3 text-gray-500">No products found</li>';
                    searchResults.classList.remove('hidden');
                    return;
                }

                products.forEach(product => {
                    const li = document.createElement('li');
                    li.className = 'p-3 hover:bg-gray-50 cursor-pointer';
                    li.innerHTML = `
                <div class="flex items-center">
                    <img src="../uploads/${product.image}" alt="${product.name}" 
                        class="w-12 h-12 object-cover rounded-md mr-3">
                    <div>
                        <h4 class="font-medium text-gray-800">${product.name}</h4>
                        <p class="text-sm text-gray-600">$${product.price} | ID: ${product.product_id}</p>
                    </div>
                </div>
            `;

                    li.addEventListener('click', function () {
                        selectProduct(product);
                    });

                    resultsList.appendChild(li);
                });

                searchResults.classList.remove('hidden');
            }

            function selectProduct(product) {
                // Hide search section and show offer form
                document.getElementById('productSearchSection').classList.add('hidden');
                offerForm.classList.remove('hidden');
                backToSearchBtn.classList.remove('hidden');

                // Update product preview
                document.getElementById('productId').value = product.product_id;
                console.log(product.product_id);
                document.getElementById('productNamePreview').textContent = product.name;
                document.getElementById('productPricePreview').textContent = '$' + product.price;
                document.getElementById('productImagePreview').src = '../uploads/' + product.image;
                document.getElementById('productStockQuantityPreview').textContent = product.stock_quantity;
                document.getElementById('productCategoryPreview').textContent = product.category;

                // Clear previous offer data
                offerForm.reset();
                document.getElementById('discountedPricePreview').classList.add('hidden');
                document.getElementById('removeOfferBtn').classList.add('hidden');
            }

            // Back to search button
            backToSearchBtn.addEventListener('click', function () {
                document.getElementById('productSearchSection').classList.remove('hidden');
                offerForm.classList.add('hidden');
                this.classList.add('hidden');
                productSearch.value = '';
                searchResults.classList.add('hidden');
            });
        });


        function handleDelete(offer_id) {
            console.log(offer_id);
            if (confirm("Are you sure you want to delete this Offer?")) {
                $.ajax({
                    url: "../includes/formDeleteOffer.php",
                    type: "POST",
                    dataType: "json",
                    data: { offer_id: offer_id },
                    success: function (response) {
                        console.log("Deleted The Offer:", response);
                        if (response.status === 'success') {
                            alert("Offer Deleted Successfully!");
                            window.location.href = "Offers.php";
                        } else {
                            alert("Failed to Delete Offers: " + response.error);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.log("AJAX Error:", error);
                        console.log("Raw response:", xhr.responseText);

                        alert("AJAX request failed.");
                    }
                });
            }
        }

    </script>
</body>

</html>