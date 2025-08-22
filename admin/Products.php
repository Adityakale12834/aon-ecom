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

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management | Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">

    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- Vertical Navbar (Same as dashboard) -->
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
        <div class="flex flex-col flex-1 overflow-hidden">
            <!-- Top Navigation (Same as dashboard) -->
            <div class="flex items-center justify-between h-16 px-4 bg-white border-b border-gray-200">
                <div class="flex items-center">
                    <button class="md:hidden text-gray-500 focus:outline-none">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="relative ml-4">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="fas fa-search text-gray-400"></i>
                        </span>
                        <input type="text"
                            class="w-full py-2 pl-10 pr-4 text-gray-700 bg-gray-100 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="Search products...">
                    </div>
                </div>
                <div class="flex items-center">
                    <button
                        class="p-1 text-gray-500 rounded-full hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <i class="fas fa-bell"></i>
                    </button>
                    <div class="ml-4 relative">
                        <button class="flex items-center text-gray-500 hover:text-gray-700 focus:outline-none">
                            <img class="w-8 h-8 rounded-full"
                                src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                                alt="Admin">
                            <span class="ml-2">Admin</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="flex-1 overflow-auto p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-semibold text-gray-800">Product Management</h2>
                    <a type="button" data-bs-toggle="modal" data-bs-target="#addProductModal"
                        class="px-4 py-2 bg-gradient-primary text-white rounded-full hover:bg-indigo-700 hover:scale-105 transition ease-in-out">
                        <i class="fas fa-plus mr-2"></i> Add New Product
                    </a>
                </div>

                <!-- Product Filters -->
                <div class="bg-white rounded-lg shadow p-4 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                            <select
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option>All Categories</option>
                                <option>Electronics</option>
                                <option>Clothing</option>
                                <option>Home & Garden</option>
                                <option>Beauty</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option>All Status</option>
                                <option>Active</option>
                                <option>Inactive</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Price Range</label>
                            <select
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option>All Prices</option>
                                <option>Under $25</option>
                                <option>$25 to $50</option>
                                <option>$50 to $100</option>
                                <option>Over $100</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button
                                class="w-full px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors">
                                Filter Products
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Product</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Category</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Price</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Stock</th>

                                    <th scope="col"
                                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($products as $product) { ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <img class="h-10 w-10 rounded-md"
                                                        src="../uploads/<?php echo $product['image']; ?>"
                                                        alt="<?php echo $product['name']; ?>">
                                                </div>
                                                <div class="ml-4">
                                                    <a href="#"
                                                        class="text-sm font-medium text-indigo-600 hover:text-indigo-900"><?php echo $product["name"] ?></a>
                                                    <div class="text-sm text-gray-500"><?php echo $product["product_id"] ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo $product["category"] ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            $<?php echo number_format($product["price"], 2) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <?php echo $product["stock_quantity"] ?>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="#" class="text-indigo-600 hover:text-indigo-900 mr-3"
                                                data-bs-toggle="modal" data-bs-target="#editProductModal"
                                                data-bs-productid="<?php echo $product['product_id'] ?>"
                                                data-bs-name="<?php echo htmlspecialchars($product['name']) ?>"
                                                data-bs-category="<?php echo htmlspecialchars($product['category']) ?>"
                                                data-bs-price="<?php echo $product['price'] ?>"
                                                data-bs-stock="<?php echo $product['stock_quantity'] ?>"
                                                data-bs-description="<?php echo htmlspecialchars($product['description']) ?>"
                                                data-bs-image="<?php echo htmlspecialchars($product['image']) ?>">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="#" class="text-red-600 hover:text-red-900"><i class="fas fa-trash-alt"
                                                    onclick="handleDelete('<?php echo $product['product_id'] ?> ')"></i></a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="bg-gray-50 px-6 py-3 flex items-center justify-between border-t border-gray-200">
                        <div class="flex-1 flex justify-between sm:hidden">
                            <a href="#"
                                class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Previous</a>
                            <a href="#"
                                class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Next</a>
                        </div>
                        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm text-gray-700">
                                    Showing <span class="font-medium">1</span> to <span class="font-medium">5</span> of
                                    <span class="font-medium">24</span> results
                                </p>
                            </div>
                            <div>
                                <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px"
                                    aria-label="Pagination">
                                    <a href="#"
                                        class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                        <span class="sr-only">Previous</span>
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                    <a href="#" aria-current="page"
                                        class="z-10 bg-indigo-50 border-indigo-500 text-indigo-600 relative inline-flex items-center px-4 py-2 border text-sm font-medium">1</a>
                                    <a href="#"
                                        class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">2</a>
                                    <a href="#"
                                        class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">3</a>
                                    <a href="#"
                                        class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                        <span class="sr-only">Next</span>
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content border-0 shadow-lg">
                <form action="../includes/formAddProduct.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-header bg-gradient-primary text-white">
                        <h1 class="modal-title fs-4 fw-bold" id="addProductModalLabel">
                            <i class="fas fa-plus-circle me-2"></i> Add New Product
                        </h1>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body row g-4 p-4">
                        <!-- Left Column - Image Section -->
                        <div class="col-md-5">
                            <div class="mb-4">
                                <label for="image" class="form-label fw-semibold">Product Image*</label>
                                <input type="file" class="form-control border-2 py-2" name="image" id="image"
                                    accept="image/*" required onchange="previewImage(event, 'addPreview')">
                                <div class="small text-muted mt-1">Recommended: 800x800px, JPEG/PNG (Max 5MB)</div>
                            </div>

                            <!-- Image Preview -->
                            <div class="border rounded-3 p-3 text-center bg-light" style="min-height: 300px;">
                                <img id="addPreview" src="#" alt="Image Preview" class="img-fluid d-none"
                                    style="max-height: 280px; object-fit: contain;">
                                <div id="addNoImageText"
                                    class="text-muted d-flex flex-column justify-content-center h-100">
                                    <i class="fas fa-image fs-1"></i>
                                    <p class="mt-2 mb-0">Product image preview</p>
                                    <small class="text-muted">Image will appear here after selection</small>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column - Product Details -->
                        <div class="col-md-7">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="name" class="form-label fw-semibold">Product Name*</label>
                                    <input type="text" class="form-control border-2 py-2" name="name" id="name"
                                        placeholder="Enter product name" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="category" class="form-label fw-semibold">Category*</label>
                                    <select class="form-select border-2 py-2" name="category" id="category" required>
                                        <option value="" selected disabled>Select category</option>
                                        <option value="Electronics">Electronics</option>
                                        <option value="Clothing">Clothing</option>
                                        <option value="Home & Garden">Home & Garden</option>
                                        <option value="Beauty">Beauty</option>
                                        <option value="Sports">Sports</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="price" class="form-label fw-semibold">Price*</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">$</span>
                                        <input type="number" step="0.01" class="form-control border-2 py-2" name="price"
                                            id="price" placeholder="0.00" min="0" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label for="stock_quantity" class="form-label fw-semibold">Stock Quantity*</label>
                                    <input type="number" class="form-control border-2 py-2" name="stock_quantity"
                                        id="stock_quantity" placeholder="0" min="0" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="status" class="form-label fw-semibold">Status</label>
                                    <select class="form-select border-2 py-2" name="status" id="status">
                                        <option value="Active" selected>Active</option>
                                        <option value="Draft">Draft</option>
                                        <option value="Out of Stock">Out of Stock</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="description" class="form-label fw-semibold">Description*</label>
                                    <textarea class="form-control border-2" name="description" id="description" rows="5"
                                        placeholder="Enter detailed product description..." required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary px-4 rounded-pill"
                            data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary px-4 rounded-pill">
                            <i class="fas fa-check me-1"></i> Create Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <div class="modal fade" id="editProductModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="editProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content border-0 shadow-lg">
                <form action="../includes/formUpdateProduct.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="product_id" id="edit_product_id">
                    <div class="modal-header bg-gradient-primary text-white">
                        <h1 class="modal-title fs-4 fw-bold" id="editProductModalLabel">
                            <i class="fas fa-edit me-2"></i> Edit Product
                        </h1>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body row g-4 p-4">
                        <!-- Left Column - Image Section -->
                        <div class="col-md-5">
                            <div class="mb-4">
                                <label for="edit_image" class="form-label fw-semibold">Product Image</label>
                                <input type="file" class="form-control border-2 py-2" name="image" id="edit_image"
                                    accept="image/*" onchange="previewImage(event, 'editPreview')">
                                <div class="small text-muted mt-1">Recommended: 800x800px, JPEG/PNG (Max 5MB)</div>
                                <input type="hidden" name="existing_image" id="existing_image">
                            </div>

                            <!-- Image Preview -->
                            <div class="border rounded-3 p-3 text-center bg-light" style="min-height: 300px;">
                                <img id="editPreview" src="#" alt="Image Preview" class="img-fluid"
                                    style="max-height: 280px; object-fit: contain;">
                                <div id="editNoImageText"
                                    class="text-muted d-flex flex-column justify-content-center h-100 d-none">
                                    <i class="fas fa-image fs-1"></i>
                                    <p class="mt-2 mb-0">Product image preview</p>
                                    <small class="text-muted">Image will appear here after selection</small>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column - Product Details -->
                        <div class="col-md-7">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="edit_name" class="form-label fw-semibold">Product Name*</label>
                                    <input type="text" class="form-control border-2 py-2" name="name" id="edit_name"
                                        placeholder="Enter product name" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="edit_category" class="form-label fw-semibold">Category*</label>
                                    <select class="form-select border-2 py-2" name="category" id="edit_category"
                                        required>
                                        <option value="" disabled>Select category</option>
                                        <option value="Electronics">Electronics</option>
                                        <option value="Clothing">Clothing</option>
                                        <option value="Home & Garden">Home & Garden</option>
                                        <option value="Beauty">Beauty</option>
                                        <option value="Sports">Sports</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="edit_price" class="form-label fw-semibold">Price*</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">$</span>
                                        <input type="number" step="0.01" class="form-control border-2 py-2" name="price"
                                            id="edit_price" placeholder="0.00" min="0" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label for="edit_stock_quantity" class="form-label fw-semibold">Stock
                                        Quantity*</label>
                                    <input type="number" class="form-control border-2 py-2" name="stock_quantity"
                                        id="edit_stock_quantity" placeholder="0" min="0" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="edit_status" class="form-label fw-semibold">Status</label>
                                    <select class="form-select border-2 py-2" name="status" id="edit_status">
                                        <option value="Active">Active</option>
                                        <option value="Draft">Draft</option>
                                        <option value="Out of Stock">Out of Stock</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="edit_description" class="form-label fw-semibold">Description*</label>
                                    <textarea class="form-control border-2" name="description" id="edit_description"
                                        rows="5" placeholder="Enter detailed product description..."
                                        required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary px-4 rounded-pill"
                            data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary px-4 rounded-pill">
                            <i class="fas fa-save me-1"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Handle modal show event to populate form
        document.getElementById('editProductModal').addEventListener('show.bs.modal', function (event) {
            // Button that triggered the modal
            const button = event.relatedTarget;

            // Extract data from data-bs-* attributes
            const productId = button.getAttribute('data-bs-productid');
            const name = button.getAttribute('data-bs-name');
            const category = button.getAttribute('data-bs-category');
            const price = button.getAttribute('data-bs-price');
            const stock = button.getAttribute('data-bs-stock');
            const status = button.getAttribute('data-bs-status');
            const description = button.getAttribute('data-bs-description');
            const image = button.getAttribute('data-bs-image');

            // Update the modal's form fields
            document.getElementById('edit_product_id').value = productId;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_stock_quantity').value = stock;
            document.getElementById('edit_description').value = description;
            document.getElementById('existing_image').value = image;

            // Set category
            const categorySelect = document.getElementById('edit_category');
            categorySelect.value = category;

            // Set status
            const statusSelect = document.getElementById('edit_status');
            statusSelect.value = status;

            // Update image preview
            const preview = document.getElementById('editPreview');
            const noImageText = document.getElementById('editNoImageText');

            if (image) {
                preview.src = '../uploads/' + image;
                preview.classList.remove('d-none');
                noImageText.classList.add('d-none');
            } else {
                preview.src = '#';
                preview.classList.add('d-none');
                noImageText.classList.remove('d-none');
            }
        });

        // Image preview function (used by both modals)
        function previewImage(event, previewId) {
            const reader = new FileReader();
            const preview = document.getElementById(previewId);
            const noImageText = document.getElementById(previewId.replace('Preview', 'NoImageText'));

            reader.onload = function () {
                preview.src = reader.result;
                preview.classList.remove('d-none');
                if (noImageText) noImageText.classList.add('d-none');
            }

            if (event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            } else {
                preview.src = "#";
                preview.classList.add('d-none');
                if (noImageText) noImageText.classList.remove('d-none');
            }
        }


        function handleDelete(id) {
            console.log(id);
            if (confirm("Are you sure you want to delete this item?")) {
                $.ajax({
                    url: "../includes/formDeleteProduct.php",
                    type: "POST",
                    dataType: "json",
                    data: { product_id: id },
                    success: function (response) {
                        console.log("Deleted The Product:", response);
                        if (response.status === 'success') {
                            alert("Product Deleted Successfully!");
                            window.location.href = "products.php";
                        } else {
                            alert("Failed to Delete Product: " + response.error);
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
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #3a7bd5 0%, #00d2ff 100%);
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            transition: all 0.3s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3a7bd5;
            box-shadow: 0 0 0 0.25rem rgba(58, 123, 213, 0.25);
        }

        .btn-primary {
            background-color: #3a7bd5;
            border: none;
            border-radius: 8px;
            padding: 8px 20px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: #2c5fb3;
            transform: translateY(-2px);
        }

        .btn-outline-secondary {
            transition: all 0.3s;
        }

        .btn-outline-secondary:hover {
            transform: translateY(-2px);
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.min.js"
        integrity="sha384-RuyvpeZCxMJCqVUGFI0Do1mQrods/hhxYlcVfGPOfQtPJh0JCw12tUAZ/Mv10S7D"
        crossorigin="anonymous"></script>
</body>

</html>