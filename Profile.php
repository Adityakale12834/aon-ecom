<?php
session_start();
// echo $_SESSION['user_id'];
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>
<?php
try {
    require_once("includes/db.inc.php");
    $user_id = $_SESSION["user_id"];
    $query = "SELECT * FROM customers where user_id = $user_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);
    // echo json_encode($customer);
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>My Profile | Anon</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }



        .profile-header {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .profile-card {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .profile-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .edit-btn {
            background-color: var(--salmon-pink);
            transition: all 0.3s ease;
        }

        .edit-btn:hover {
            background-color: var(--eerie-black);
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

    <!-- Profile Header -->
    <div class="profile-header py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center">
                <div
                    class="w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-lg mb-4 md:mb-0 md:mr-8">
                    <img src="./uploads/profile/<?php echo isset($customer) ? $customer["profile_image"] : "img_68456eac930c65.62954603.jpg" ?>"
                        alt="<?php echo $customer["first_name"] ?>" class="w-full h-full object-cover">
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        <?php echo $customer['first_name'] . " " . $customer['last_name'] ?>
                    </h1>
                    <p class="text-gray-600">Member since May 2025</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Personal Information Card -->
            <div class="profile-card bg-white rounded-lg p-6 col-span-2">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Personal Information</h2>
                    <button class="edit-btn text-white px-4 py-2 rounded-md text-sm font-medium">
                        Edit Profile
                    </button>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">First Name</p>
                            <p class="text-gray-900">
                                <?php echo $customer['first_name'] ?>
                            </p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Last Name</p>
                            <p class="text-gray-900"> <?php echo $customer['last_name'] ?></p>
                        </div>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">Email</p>
                        <p class="text-gray-900"> <?php echo $customer['email'] ?></p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">Phone</p>
                        <p class="text-gray-900"><?php echo $customer['phone'] ?></p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">Address</p>
                        <p class="text-gray-900"> <?php echo $customer['address'] ?></p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">City</p>
                            <p class="text-gray-900"> <?php echo $customer['city'] ?></p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">ZIP Code</p>
                            <p class="text-gray-900"> <?php echo $customer['zip'] ?></p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Country</p>
                            <p class="text-gray-900"> <?php echo $customer['country'] ?></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Account Created</p>
                            <p class="text-gray-900"> <?php echo $customer['created_at'] ?></p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Last Updated</p>
                            <p class="text-gray-900"> <?php echo $customer['updated_at'] ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Actions Card -->
            <div class="profile-card bg-white rounded-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Account Actions</h2>

                <div class="space-y-4">
                    <button
                        class="w-full flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                        <span>Change Password</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>

                    <button onclick="window.location='/kommerce/OrderHistory.php'"
                        class="w-full flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                        <span>Order History</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>

                    <button
                        class="w-full flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                        <span>Wishlist</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>

                    <button
                        class="w-full flex items-center justify-between p-4 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition">
                        <span>Delete Account</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-400" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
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



    <!-- Add this just before the closing </body> tag -->

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-hidden="true">
        <form action="includes/formProfile.php" method="POST" enctype="multipart/form-data">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title text-xl font-bold text-gray-900">Edit Profile</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <!-- Modal Body -->
                    <div class="modal-body py-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Left Column -->
                            <div>
                                <!-- Profile Picture Upload -->
                                <div class="mb-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Profile
                                        Picture</label>
                                    <div class="flex items-center space-x-4">
                                        <div
                                            class="w-20 h-20 rounded-full overflow-hidden border-4 border-white shadow">
                                            <img id="profilePreview" src="./images/Banner/profile-image.jpg"
                                                alt="Profile" class="w-full h-full object-cover">
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <label for="profileUpload" name="image"
                                                class="cursor-pointer bg-gray-300 text-black px-4 py-2 rounded-md hover:bg-gray-400 transition">
                                                Upload Image
                                            </label>
                                            <input name="image" type="file" id="profileUpload" accept="image/*"
                                                class="hidden" />
                                            <span id="fileStatus" class="text-green-600 text-sm italic"></span>
                                        </div>

                                    </div>
                                </div>

                                <!-- First Name -->
                                <div class="mb-4">
                                    <label for="firstName" class="block text-sm font-medium text-gray-700 mb-1">First
                                        Name</label>
                                    <input name="firstName" type="text" id="firstName"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-200"
                                        value="John">
                                </div>

                                <!-- Last Name -->
                                <div class="mb-4">
                                    <label for="lastName" class="block text-sm font-medium text-gray-700 mb-1">Last
                                        Name</label>
                                    <input name="lastName" type="text" id="lastName"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-200"
                                        value="Doe">
                                </div>

                                <!-- Email -->
                                <div class="mb-4">
                                    <label for="email"
                                        class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <input name="email" type="email" id="email"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-200"
                                        value="john.doe@example.com">
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div>
                                <!-- Phone -->
                                <div class="mb-4">
                                    <label for="phone"
                                        class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                                    <input name="phone" type="tel" id="phone"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-200"
                                        value="+1-555-1234">
                                </div>

                                <!-- Address -->
                                <div class="mb-4">
                                    <label for="address"
                                        class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                                    <input name="address" type="text" id="address"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-200"
                                        value="123 Main St">
                                </div>

                                <!-- City -->
                                <div class="mb-4">
                                    <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City</label>
                                    <input name="city" type="text" id="city"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-200"
                                        value="New York">
                                </div>

                                <!-- ZIP Code and Country -->
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="zip" class="block text-sm font-medium text-gray-700 mb-1">ZIP
                                            Code</label>
                                        <input name="zip" type="text" id="zip"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-200"
                                            value="10001">
                                    </div>
                                    <div>
                                        <label for="country"
                                            class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                                        <select name="country" id="country"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-200">
                                            <option value="USA" selected>USA</option>
                                            <option value="Canada">Canada</option>
                                            <option value="UK">UK</option>
                                            <option value="Australia">Australia</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer border-0 pt-0">
                        <button type="button"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200 transition"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-[hsl(353,100%,78%)] rounded-md hover:bg-[hsl(0,0%,13%)] transition">
                            Save Changes
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Add these scripts before the closing </body> tag -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>

        var editProfileModal = new bootstrap.Modal(document.getElementById('editProfileModal'));

        document.querySelector('.edit-btn').addEventListener('click', function () {
            editProfileModal.show();
        });

        document.getElementById('profileUpload').addEventListener('change', function (e) {
            if (e.target.files && e.target.files[0]) {
                var reader = new FileReader();
                reader.onload = function (event) {
                    document.getElementById('profilePreview').setAttribute('src', event.target.result);
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        const input = document.getElementById('profileUpload');
        const status = document.getElementById('fileStatus');

        input.addEventListener('change', function () {
            if (input.files.length > 0) {
                status.textContent = "File selected";
            } else {
                status.textContent = "";
            }
        });
    </script>
</body>

</html>