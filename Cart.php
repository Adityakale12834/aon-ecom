<?php
session_start();
$user_id = $_SESSION["user_id"];

try {
    require_once("includes/db.inc.php");
    $query = "SELECT * FROM cart_items INNER JOIN products ON cart_items.product_id = products.product_id LEFT JOIN offers ON offers.product_id = products.product_id WHERE cart_items.customer_id = (SELECT customer_id FROM customers WHERE customers.user_id = $user_id)";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // echo json_encode($products);
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
<?php
$subTotal = 0;
$totalDiscount = 0;
foreach ($products as $product) {
    $subTotal += $product["price"] * $product["quantity"];
    $totalDiscount += ($product['price'] * ($product['discount_value'] / 100)) * $product["quantity"];
}
?>

<?php
try {
    require_once("includes/db.inc.php");
    $query = "SELECT * FROM customers WHERE customers.user_id = $user_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $address = $stmt->fetch(PDO::FETCH_ASSOC);
    // echo json_encode($address);
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>

<?php

// Include PHPMailer manually (assuming `src/` is in the same directory)
require_once 'src/PHPMailer-master/src/PHPMailer.php';
require_once 'src/PHPMailer-master/src/SMTP.php';
require_once 'src/PHPMailer-master/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Send an email using PHPMailer without Composer
 *
 * @param string $toEmail Recipient email address
 * @param string $toName  Recipient name (optional)
 * @param string $subject Email subject
 * @param string $htmlBody HTML body of the email
 * @param string $altBody  Plain text alternative body
 * @return bool True if sent, false if error
 */
function sendEmail($toEmail, $toName = '', $subject, $htmlBody, $altBody = '')
{
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';        // your SMTP host
        $mail->SMTPAuth = true;
        $mail->Username = 'co.2021.askale@bitwardha.ac.in';   // your email
        $mail->Password = 'tbjlyakzkucvmgov';     // your app password (Gmail)
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Sender and recipient
        $mail->setFrom('co.2021.askale@bitwardha.ac.in', 'Aditya Kale');
        $mail->addAddress($toEmail, $toName);

        // Email content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        $mail->AltBody = $altBody ?: strip_tags($htmlBody);

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email sending failed: " . $mail->ErrorInfo);
        return false;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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

    <!-- Breadcrumb -->
    <div class="max-w-7xl mx-auto px-4 py-6">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2">
                <li class="inline-flex items-center">
                    <a href="/" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-[#FF8F9C]">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z">
                            </path>
                        </svg>
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-sm font-medium text-gray-900 md:ml-2">Shopping Cart</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Cart Content -->
    <?php if ($products === []) { ?>
        <div class="max-w-7xl mx-auto px-4 pb-20 flex flex-col items-center justify-center">
            <h1 class="text-2xl font-bold mb-8 text-gray-800 text-center my-5">Your Shopping Cart is Empty</h1>
            <div class="mt-6">
                <a href="/Kommerce/HomePage.php" class="text-[#FF8F9C] hover:text-[#e07f8b] flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                            clip-rule="evenodd" />
                    </svg>
                    Continue Shopping
                </a>
            </div>
        </div>
    <?php } else { ?>
        <div class="max-w-7xl mx-auto px-4 pb-20">
            <h1 class="text-2xl font-bold mb-8 text-gray-800">Your Shopping Cart</h1>

            <!-- Cart with Items -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <!-- Cart Header -->
                        <div class="hidden md:grid grid-cols-12 bg-gray-100 p-4 border-b border-gray-200">
                            <div class="col-span-5 font-medium text-gray-700">Product</div>
                            <div class="col-span-2 font-medium text-gray-700 text-center">Price</div>
                            <div class="col-span-3 font-medium text-gray-700 text-center">Quantity</div>
                            <div class="col-span-2 font-medium text-gray-700 text-right">Total</div>
                        </div>

                        <!-- Cart Items List -->
                        <div class="divide-y divide-gray-200">
                            <!-- Item 1 -->
                            <?php foreach ($products as $product) { ?>
                                <div class="grid grid-cols-1 md:grid-cols-12 p-4 items-center">
                                    <div class="col-span-5 flex items-center space-x-4">
                                        <img src="uploads/<?php echo $product['image'] ?>" alt="<?php echo $product['name'] ?>"
                                            class="w-20 h-20 object-cover rounded">
                                        <div>
                                            <h3 class="font-medium text-gray-800"><?php echo $product['name'] ?></h3>
                                            <p class="text-sm text-gray-500"><?php echo $product['category'] ?></p>
                                            <p class="text-sm text-zinc-700"><?php echo $product['product_id'] ?></p>
                                            <button class="mt-1 text-sm text-red-500 hover:text-red-700"
                                                onclick="handleDelete('<?php echo $product['cart_item_id'] ?>')">
                                                Remove
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Price -->
                                    <div class="col-span-2 mt-4 md:mt-0 text-center">
                                        <?php if (!empty($product['offer_type']) && $product['offer_type'] === 'percentage' && !empty($product['discount_value'])): ?>
                                            <!-- Original price with strikethrough -->
                                            <span
                                                class="text-md text-gray-500 line-through">$<?php echo number_format($product['price'], 2) ?></span>

                                            <!-- Discounted price -->
                                            <?php
                                            $discountedPrice = $product['price'] - ($product['price'] * ($product['discount_value'] / 100));
                                            ?>
                                            <br />
                                            <span
                                                class="text-md font-bold text-gray-900">$<?php echo number_format($discountedPrice, 2) ?></span>
                                        <?php else: ?>
                                            <!-- Regular price (no discount) -->
                                            <span
                                                class="text-md font-bold text-gray-900">$<?php echo number_format($product['price'], 2) ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Quantity -->
                                    <div class="col-span-3 mt-4 md:mt-0 flex justify-center">
                                        <div class="flex items-center border border-gray-300 rounded">
                                            <button class="px-3 py-1 text-lg">-</button>
                                            <span class="px-4 py-1 border-x border-gray-300">1</span>
                                            <button class="px-3 py-1 text-lg">+</button>
                                        </div>
                                    </div>

                                    <!-- Total -->
                                    <div class="col-span-2 mt-4 md:mt-0 text-right font-medium">
                                        $<?php echo $product['price'] - ($product['price'] * ($product['discount_value'] / 100)); ?>.00
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>

                    <!-- Continue Shopping -->
                    <div class="mt-6">
                        <a href="/Kommerce/HomePage.php" class="text-[#FF8F9C] hover:text-[#e07f8b] flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Continue Shopping
                        </a>
                    </div>
                </div>

                <!-- Order Summary -->
                <div>
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-lg font-bold mb-4 text-gray-800">Order Summary</h2>

                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-medium">$<?php echo number_format($subTotal, 2) ?></span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-600">Shipping</span>
                                <span class="font-medium">$10.00</span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-600">Discount</span>
                                <span
                                    class="font-medium text-green-600">-$<?php echo number_format($totalDiscount, 2); ?></span>
                            </div>

                            <div class="border-t border-gray-200 pt-3 mt-3">
                                <div class="flex justify-between font-bold text-lg">
                                    <span>Total</span>
                                    <span>$<?php echo number_format(($subTotal - $totalDiscount) + 10, 2) ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Checkout Button -->
                        <button onclick="validate()" id="checkout"
                            class="mt-6 w-full bg-[#FF8F9C] text-white px-6 py-3 rounded-md font-medium hover:bg-[#e07f8b] transition">
                            Proceed to Checkout
                        </button>

                        <!-- Payment Methods -->
                        <div class="mt-6">
                            <h3 class="text-sm font-medium text-gray-600 mb-2">We accept</h3>
                            <div class="flex space-x-2">
                                <img src="images/visa.png" class="h-8" alt="Visa">
                                <img src="images/mastercard.png" class="h-8" alt="Mastercard">
                                <img src="images/paypal.png" class="h-8" alt="PayPal">
                            </div>
                        </div>
                    </div>

                    <!-- Promo Code -->
                    <div class="bg-white rounded-lg shadow-md p-6 mt-4">
                        <h2 class="text-lg font-bold mb-4 text-gray-800">Promo Code</h2>
                        <div class="flex">
                            <input type="text" placeholder="Enter promo code"
                                class="flex-1 py-2 px-4 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-[#FF8F9C]">
                            <button class="bg-gray-800 text-white px-4 py-2 rounded-r-md hover:bg-gray-700 transition">
                                Apply
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>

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
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>

        function validate() {
            var fullName = '<?php echo $address['first_name'] . " " . $address['last_name'] ?>';
            var email = '<?php echo $address['email'] ?>';
            var mobileNumber = '<?php echo $address['phone'] ?>';
            var address = '<?php echo $address['address'] ?>';

            if (fullName == "") {
                alert("Full Name required");
            } else if (email == "") {
                alert("Select your gender");
            } else if (mobileNumber == "") {
                alert("Mobile Number required");
            } else if (address == "") {
                alert("Address Required");
            } else {
                display(event);
            }
        }


        document.querySelectorAll('.quantity-btn').forEach(button => {
            button.addEventListener('click', function () {
                const action = this.getAttribute('data-action');
                const quantityElement = this.parentElement.querySelector('.quantity');
                let quantity = parseInt(quantityElement.textContent);

                if (action === 'increase') {
                    quantity++;
                } else if (action === 'decrease' && quantity > 1) {
                    quantity--;
                }

                quantityElement.textContent = quantity;
            });
        });
        function removeItem() {
            if (confirm('Are you sure you want to remove this item from your cart?')) {
                alert('Item removed from cart!');
            }
        }

        function addOrders() {
            const customer_id = <?php echo $products[0]['customer_id'] ?>;
            const total_amount = <?php echo number_format(($subTotal - $totalDiscount) + 10, 2) ?>;
            const status = "pending";
            const address = "<?php echo $address['address'] . ", " . $address['city'] . ", " . $address['country'] . ", " . $address['zip'] ?>";
            var order_id = generateCustomID();
            // console.log({ customer_id, total_amount, status, address });
            $.ajax({
                url: "includes/formAddOrders.php",
                type: "post",
                dataType: 'json',
                data: { customer_id: customer_id, order_id: order_id, total_amount: total_amount, status: status, address: address },
                success: function (result) {
                    console.log("Response:", result);
                    order_id = result.order_id;
                },
                error: function (xhr, status, error) {
                    console.log("AJAX Error:", error);
                }
            });

            const product = <?php echo json_encode($products) ?>;
            product.forEach(prod => {
                console.log(prod);
                console.log(order_id);
                $.ajax({
                    url: "includes/formAddOrderItems.php",
                    type: "post",
                    dataType: 'json',
                    data: { order_id: order_id, product_id: prod.product_id, quantity: prod.quantity, subtotal: prod.price },
                    success: function (result) {
                        console.log("Response:", result);
                        // order_id = result.order_id;
                    },
                    error: function (xhr, status, error) {
                        console.log("AJAX Error:", error);
                    }
                });

            });
            console.log("Order Added to Database");
        }

        function clearCart() {
            const customer_id = <?php echo $products[0]['customer_id'] ?>;
            $.ajax({
                url: "includes/formClearCart.php",
                type: "post",
                dataType: 'json',
                data: { customer_id: customer_id },
                success: function (result) {
                    console.log("Response:", result);
                    // window.location.replace("./HomePage.php");
                },
                error: function (xhr, status, error) {
                    console.log("AJAX Error:", error);
                }
            });
            console.log("Cart is Cleared");
        }

        function generateCustomID() {
            const prefix = 'OO';

            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            let middle = '';
            for (let i = 0; i < 4; i++) {
                middle += chars.charAt(Math.floor(Math.random() * chars.length));
            }

            const letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            let suffix = '';
            for (let i = 0; i < 2; i++) {
                suffix += letters.charAt(Math.floor(Math.random() * letters.length));
            }

            return `${prefix}-${middle}-${suffix}`;
        }


        function display(e) {
            e.preventDefault();

            var fullName = '<?php echo $address['first_name'] . " " . $address['last_name'] ?>';
            var email = '<?php echo $address['email'] ?>';
            var mobileNumber = '<?php echo $address['phone'] ?>';
            var address = '<?php echo $address['address'] ?>';

            localStorage.setItem('full_name', fullName);
            localStorage.setItem('email', email);
            localStorage.setItem('mobileNumber', mobileNumber);
            localStorage.setItem('address', address);


            var subTotal = 0;
            var totalDiscount = 0;
            <?php foreach ($products as $product): ?>
                subTotal += <?php echo $product["price"]; ?> * <?php echo $product["quantity"]; ?>;
                totalDiscount += (<?php echo $product["price"]; ?> * (<?php echo $product["discount_value"] ?? 0; ?> / 100)) * <?php echo $product["quantity"]; ?>;
            <?php endforeach; ?>
            var totalAmount = subTotal - totalDiscount;
            var options = {
                "key": "rzp_test_pABVT82uI0I1aV",
                "amount": totalAmount * 100,
                "currency": "INR",
                "name": "Your Store Name",
                "description": "Payment for your order",
                "image": "BrandLogo.png",
                "handler": function (response) {
                    localStorage.setItem('orderId', response.razorpay_payment_id);

                    var settings = {
                        "url": "http://localhost:3000/api/payment/verify",
                        "method": "POST",
                        "timeout": 0,
                        "headers": {
                            "Content-Type": "application/json"
                        },
                        "data": JSON.stringify({
                            response: response,
                            customerDetails: {
                                fullName: fullName,
                                email: email,
                                mobileNumber: mobileNumber,
                                address: address,
                                userId: <?php echo $user_id; ?>,
                                customerId: <?php echo $address['customer_id'] ?? 'null'; ?>
                            },
                            cartItems: <?php echo json_encode($products); ?>,
                            amount: totalAmount
                        }),
                    };

                    $.ajax(settings).done(function (response) {
                        alert("Payment successful! Order ID: " + response.orderId);
                        addOrders();
                        clearCart();
                        sendEmail();
                        window.location.href = "OrderHistory.php";
                    }).fail(function (error) {
                        console.error("Payment verification failed:", error);
                        alert("Payment verification failed. Please contact support.");
                    });
                },
                "theme": {
                    "color": "#4d7c0f"
                }
            };

            var rzp1 = new Razorpay(options);
            rzp1.on('payment.failed', function (response) {
                console.error("Payment failed:", response.error);
                alert("Payment failed: " + response.error.description);

                $.ajax({
                    url: "/api/payment/failed",
                    method: "POST",
                    data: {
                        error: response.error,
                        customerId: <?php echo $address['customer_id'] ?? 'null'; ?>,
                        amount: totalAmount
                    }
                });
            });
            rzp1.open();
        }



        function sendEmail() {
            const data = {
                email: '<?php echo $address['email'] ?>',
                name: '<?php echo $address['first_name'] . " " . $address['last_name'] ?>',
                subject: 'Your Have Successfully Ordered for Cart <?php echo $products[0]['cart_item_id'] ?>',
                htmlBody: `
            <h2>Hi <?php echo $address['first_name'] . " " . $address['last_name'] ?>,</h2>
            <p>Your order has been <strong>successfully delivered</strong>! Below are the details of your purchase:</p>
            <table border="1" cellpadding="10" cellspacing="0" style="border-collapse: collapse; width: 100%; max-width: 600px;">
                <thead style="background-color: #f2f2f2;">
                    <tr>
                        <th style="text-align:left;">Item</th>
                        <th style="text-align:right;">Price</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($products as $order) { ?>
                <tr><td><?php echo $order['name'] ?></td><td style="text-align:right;">$<?php echo $order['price'] ?></td></tr>
                <?php } ?>
                </tbody>
                <tfoot>
                    <tr><td style="text-align:right; font-weight: bold;">Total</td><td style="text-align:right; font-weight: bold;">$<?php echo $subTotal ?></td></tr>
                </tfoot>
            </table>
            <p>If you have any issues or questions, feel free to reply to this email.</p>
            <p>Thank you for shopping with us!</p>
            <p>– The Team</p>
        `,
                altBody: `Hi <?php echo $address['first_name'] . " " . $address['last_name'] ?>, Your order has been successfully delivered!

Thank you for shopping with us! – The Team`
            };

            $.ajax({
                url: "includes/send-mail.php",
                type: "POST",
                dataType: "json",
                data: data,
                success: function (response) {
                    console.log("Email Response:", response);
                    if (response.success) {
                        alert("Email sent successfully!");
                    } else {
                        alert("Failed to send email: " + response.error);
                    }
                },
                error: function (xhr, status, error) {
                    console.log("AJAX Error:", error);
                    console.log("Raw response:", xhr.responseText);

                    alert("AJAX request failed.");
                }
            });
        }

        function handleDelete(product_id) {
            if (confirm("Are you sure you want to delete this item?")) {
                $.ajax({
                    url: "includes/formDeleteCartItem.php",
                    type: "POST",
                    dataType: "json",
                    data: { cart_item_id: product_id },
                    success: function (response) {
                        console.log("Deleted The Product:", response);
                        if (response.status === 'success') {
                            alert("Product Deleted Successfully!");
                            window.location.href = "Cart.php";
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
</body>

</html>