<?php
session_start();
if (!isset($_SESSION["user_id"])) {
  header("Location: signin.php"); // Redirect to the login page
  exit();
}
?>
<?php
try {
  require_once("./includes/db.inc.php");
  $query = "SELECT * FROM products LEFT JOIN offers ON offers.product_id = Products.product_id";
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
  require_once("./includes/db.inc.php");
  $query = "SELECT * FROM products";
  $stmt = $pdo->prepare($query);
  $stmt->execute();
  $search = $stmt->fetchAll(PDO::FETCH_ASSOC);
  // echo json_encode($products);
} catch (PDOException $e) {
  echo 'Error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <title>Title</title>
  <!-- Required meta tags -->
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

  <!-- Bootstrap CSS v5.2.1 -->
  <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" /> -->
  <!-- Slick CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
    rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }

    :root {
      /* colors */
      --spanish-gray: hsl(0, 0%, 60%);
      --sonic-silver: hsl(0, 0%, 47%);
      --eerie-black: hsl(0, 0%, 13%);
      --salmon-pink: hsl(353, 100%, 78%);
      --sandy-brown: hsl(29, 90%, 65%);
      --bittersweet: hsl(0, 100%, 70%);
      --ocean-green: hsl(152, 51%, 52%);
      --davys-gray: hsl(0, 0%, 33%);
      --cultured: hsl(0, 0%, 93%);
      --white: hsl(0, 100%, 100%);
      --onyx: hsl(0, 0%, 27%);

      /* typography */
      --fs-1: 2.519rem;
      --fs-2: 1.575rem;
      --fs-3: 1.25rem;
      --fs-4: 1.125rem;
      --fs-5: 1rem;
      --fs-6: 0.938rem;
      --fs-7: 0.875rem;
      --fs-8: 0.813rem;
      --fs-9: 0.75rem;
      --fs-10: 0.688rem;
      --fs-11: 0.625rem;

      /* border-radius */
      --border-radius-md: 10px;
      --border-radius-sm: 5px;

      /* transition */
      --transition-timing: 0.2s ease;
    }

    .banner {
      margin: 30px 0;
    }

    .slider-container {
      border-radius: var(--border-radius-md);
    }

    .slider-item {
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
      max-height: 450px;
      aspect-ratio: 1 / 1;
      border-radius: var(--border-radius-md);
      overflow: hidden;
    }

    .banner-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: right;
    }

    .banner-content {
      background: hsla(0, 0%, 100%, 0);
      position: absolute;
      height: 100%;
      top: 25px;
      width: 400px;
      left: 25px;
      /* right: 25px; */
      padding: 20px 25px;
      border-radius: var(--border-radius-md);
    }

    .banner-subtitle {
      color: var(--salmon-pink);
      font-size: var(--fs-2);
      font-weight: 500;
      text-transform: capitalize;
      letter-spacing: 2px;
      margin-bottom: 10px;
    }

    .banner-title {
      color: var(--eerie-black);
      font-size: var(--fs-1);
      text-transform: uppercase;
      line-height: 1;
      margin-bottom: 10px;
    }

    .banner-text {
      display: none;
    }

    .banner-btn {
      background: var(--salmon-pink);
      color: var(--white);
      width: max-content;
      font-size: var(--fs-11);
      font-weight: 600;
      text-transform: uppercase;
      padding: 10px 20px;
      border-radius: var(--border-radius-sm);
      transition: var(--transition-timing);
      display: inline-block;
      text-decoration: none;
    }

    .banner-btn:hover {
      background: var(--eerie-black);
      color: var(--white);
    }

    /* Slick slider custom styles */
    .slick-dots {
      bottom: 20px;
    }

    .slick-dots li button:before {
      font-size: 12px;
      color: var(--white);
    }

    .slick-dots li.slick-active button:before {
      color: var(--salmon-pink);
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
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
          <div class="text-4xl font-bold">Anon</div>
        </div>

        <!-- Center - Search bar -->
        <div class="md:flex flex-1 max-w-xl mx-4 relative">
          <div class="relative w-full">
            <input id="productSearch" type="text" placeholder="Enter your product name..."
              class="w-full py-3 px-4 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <button class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-blue-600">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </button>
          </div>

          <!-- Search Results Dropdown -->
          <div id="searchResults"
            class="absolute z-50 top-full left-0 right-0 mt-1 bg-white rounded-lg shadow-lg border border-gray-200 hidden overflow-hidden">
            <ul class="divide-y divide-gray-100 max-h-80 overflow-y-auto">
              <!-- Results will be populated here by JavaScript -->
            </ul>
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
      <!-- <div class="mt-3 md:hidden">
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
      </div> -->
    </div>
  </nav>


  <!-- Corousel Slider -->
  <div class="banner max-w-7xl mx-auto">
    <div class="container">
      <div id="containerSlider" class="slider-container">
        <div class="slider-item">
          <img src="images/Banner/Banner-1.jpg" alt="women's latest fashion sale" class="banner-img" />
          <div class="banner-content">
            <p class="banner-subtitle">Trending item</p>
            <h2 class="banner-title">Women's latest fashion sale</h2>
            <p class="banner-text">starting at &dollar; <b>20</b>.00</p>
            <a href="#" class="banner-btn">Shop now</a>
          </div>
        </div>

        <div class="slider-item">
          <img src="images/Banner/Banner-2.jpg" alt="modern sunglasses" class="banner-img" />
          <div class="banner-content ">
            <p class="banner-subtitle">Trending accessories</p>
            <h2 class="banner-title">Modern sunglasses</h2>
            <p class="banner-text">starting at &dollar; <b>15</b>.00</p>
            <a href="#" class="banner-btn">Shop now</a>
          </div>
        </div>

        <div class="slider-item">
          <img src="images/Banner/Banner-3.jpg" alt="new fashion summer sale" class="banner-img" />
          <div class="banner-content">
            <p class="banner-subtitle">Sale Offer</p>
            <h2 class="banner-title">New fashion summer sale</h2>
            <p class="banner-text">starting at &dollar; <b>29</b>.99</p>
            <a href="#" class="banner-btn">Shop now</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="max-w-7xl mx-auto my-10">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold mb-8 text-gray-800">Featured Products</h1>
      <a href="products.php" class="text-blue-600">See all products</a>
    </div>
    <div class="swiper grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 p-4">
      <!-- Product 1 -->
      <?php foreach ($products as $product) { ?>
        <div onclick="window.location='ProductDetails.php?p_id=<?php echo $product['product_id'] ?>'"
          class="swiper-slide group bg-white rounded-lg shadow-md overflow-hidden hover:shadow-2xl hover:scale-105 transition ease-in-out duration-300">
          <div class="h-64 overflow-hidden relative">
            <img class="object-cover w-full h-full" src="uploads/<?php echo $product['image'] ?>"
              alt="<?php echo $product["name"] ?>">
            <div
              class="absolute top-2 right-2 flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-30">
              <button class="p-2 bg-white rounded-full shadow hover:bg-gray-100 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 h-5 text-gray-700"
                  viewBox="0 0 576 512">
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
              <?php if (!empty($offer["badge_text"])): ?>
                <span class="badge-chip bg-red-500 text-white">
                  <?php echo $offer["badge_text"]; ?>
                </span>
              <?php endif; ?>
            </div>
            <div class="flex items-center gap-2">
              <?php if (!empty($product['offer_type']) && $product['offer_type'] === 'percentage' && !empty($product['discount_value'])): ?>
                <!-- Original price with strikethrough -->
                <span class="text-gray-500 line-through">$<?php echo number_format($product['price'], 2) ?></span>

                <!-- Discounted price -->
                <?php
                $discountedPrice = $product['price'] - ($product['price'] * ($product['discount_value'] / 100));
                ?>
                <span class="text-lg font-bold text-gray-900">$<?php echo number_format($discountedPrice, 2) ?></span>

                <!-- Discount badge -->
                <span class="bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded">
                  <?php echo htmlspecialchars($product['badge_text'] ?? $product['discount_value'] . '% OFF') ?>
                </span>
              <?php else: ?>
                <!-- Regular price (no discount) -->
                <span class="text-lg font-bold text-gray-900">$<?php echo number_format($product['price'], 2) ?></span>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php } ?>

      <div class="swiper-pagination"></div>

      <!-- If we need navigation buttons -->
      <div class="swiper-button-prev"></div>
      <div class="swiper-button-next"></div>

      <!-- If we need scrollbar -->
      <div class="swiper-scrollbar"></div>
    </div>
  </div>
  <div
    class="mt-10 mx-auto max-w-7xl bg-[#F7F4EF] px-2 py-6 md:p-20 flex flex-col items-center justify-center my-10 rounded-lg inset-shadow-lg">
    <p class="text-xl md:text-3xl font-semibold">
      Customer Testimonial
    </p>
    <p class="text-lg md:text-2xl font-normal md:px-[25%] text-center mt-3 md:mt-10 mb-6">
      Everybody is different, which is why we offer styles for every body.
      Laborum fuga incidunt laboriosam voluptas iure, delectus dignissimos
      facilis neque nulla earum.
    </p>
    <div class="flex items-center">
      <img src="images/laptop.jpeg" alt=" customer image"
        class="mr-6 overflow-hidden w-20 h-20 bg-cover rounded-full" />
      <div>
        <p class="text-base">Petey Cruiser</p>
        <p class="text-lg">Designer at Colorlib</p>
      </div>
    </div>
  </div>
  <!-- <div class="grid grid-cols-2 md:grid-cols-4 px-2 md:px-20 py-32 bg-[#f6f6f6] ">
    <div class="grid-cols-1 flex flex-col items-center">
      <img src={Delivery} alt="" />
      <p class="text-base md:text-xl font-medium mt-6">
        Fast & Free Delivery
      </p>
      <p class="text-sm md:text-base font-normal text-[#57667e] mt-2">
        Free delivery on all orders
      </p>
    </div>
    <div class="grid-cols-1 flex flex-col items-center">
      <img src={Secure} alt="" />
      <p class="text-base md:text-xl font-medium mt-6">
        Secure Payment
      </p>
      <p class="text-sm md:text-base font-normal text-[#57667e] mt-2">
        Free delivery on all orders
      </p>
    </div>
    <div class="grid-cols-1 flex flex-col items-center">
      <img src={Money} alt="" />
      <p class="text-base md:text-xl font-medium mt-6">Money Back</p>
      <p class="text-sm md:text-base font-normal text-[#57667e] mt-2">
        Free delivery on all orders
      </p>
    </div>
    <div class="grid-cols-1 flex flex-col items-center">
      <img src={Support} alt="" />
      <p class="text-base md:text-xl font-medium mt-6">
        Online Support
      </p>
      <p class="text-sm md:text-base font-normal text-[#57667e] mt-2">
        Free delivery on all orders
      </p>
    </div>
  </div> -->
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



  <!-- jQuery and Slick JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>

  <script>
    $(document).ready(function () {
      $('#containerSlider').slick({
        dots: true,
        infinite: true,
        speed: 500,
        fade: true,
        cssEase: 'linear',
        autoplay: true,
        autoplaySpeed: 3000,
        arrows: false,
        adaptiveHeight: true
      });
    });


    const swiper = new Swiper('.swiper', {
      direction: 'vertical',
      loop: true,

      pagination: {
        el: '.swiper-pagination',
      },

      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },

      scrollbar: {
        el: '.swiper-scrollbar',
      },
    });

    document.addEventListener('DOMContentLoaded', function () {
      const productSearch = document.getElementById('productSearch');
      const searchResults = document.getElementById('searchResults');

      console.log("hello");
      function getProducts() {
        try {
          const data = <?php echo json_encode($search); ?>;
          return Array.isArray(data) ? data : [];
        } catch (e) {
          console.error('Error parsing products:', e);
          return [];
        }
      }

      productSearch.addEventListener('input', function () {
        const searchTerm = this.value.toLowerCase().trim();
        console.log(searchTerm);
        if (searchTerm.length < 2) {
          searchResults.classList.add('hidden');
          return;
        }
        console.log("hello");
        const products = getProducts();
        const filteredProducts = products.filter(product => {
          if (!product || !product.name || !product.product_id) return false;

          return product.name.toLowerCase().includes(searchTerm) ||
            product.product_id.toString().includes(searchTerm) ||
            (product.category && product.category.toLowerCase().includes(searchTerm));
        });

        displaySearchResults(filteredProducts);
      });

      function displaySearchResults(products) {
        const resultsList = searchResults.querySelector('ul');
        resultsList.innerHTML = '';

        if (products.length === 0) {
          resultsList.innerHTML = `
                <li class="p-4 text-center text-gray-500">
                    <i class="fas fa-search mr-2"></i> No products found
                </li>
            `;
          searchResults.classList.remove('hidden');
          return;
        }

        products.slice(0, 10).forEach(product => {
          const li = document.createElement('li');
          li.className = 'p-3 hover:bg-blue-50 cursor-pointer transition-colors';
          li.innerHTML = `
                <a href="ProductDetails.php?p_id=${product.product_id}" class="flex items-center">
                    <img src="uploads/${product.image || 'default-product.jpg'}" alt="${product.name}" 
                        class="w-12 h-12 object-cover rounded-md mr-3 border border-gray-200">
                    <div class="flex-1 min-w-0">
                        <h4 class="font-medium text-gray-800 truncate">${product.name}</h4>
                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-600 truncate">
                                ${product.category || 'Uncategorized'}
                            </p>
                            <span class="text-sm font-semibold text-blue-600 ml-2">
                                $${product.price ? product.price.toFixed(2) : '0.00'}
                            </span>
                        </div>
                    </div>
                </a>
            `;
          resultsList.appendChild(li);
        });

        searchResults.classList.remove('hidden');
      }

      document.addEventListener('click', function (e) {
        if (!productSearch.contains(e.target) && !searchResults.contains(e.target)) {
          searchResults.classList.add('hidden');
        }
      });

      productSearch.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          searchResults.classList.add('hidden');
          productSearch.blur();
        }
      });
    });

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