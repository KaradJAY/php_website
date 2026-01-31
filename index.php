<?php include('navbar.php'); ?>

<!--  -->

  <div id="demo" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
    
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
    </div>
    
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="11.jpg" class="d-block w-100" alt="Fashion 1">
      </div>
      <div class="carousel-item">
        <img src="9.jpg" class="d-block w-100" alt="Fashion 2">
      </div>
      <div class="carousel-item">
        <img src="111.jpg" class="d-block w-100" alt="Fashion 3">
      </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</section>
<section class="featured-products">
  <h2>Featured Products</h2>
  <div class="product-grid">
    <div class="product">
      <img src="backg.jpg" alt="Product 1">
      <p class="product-name">Stylish T-shirt</p>
      <p class="product-price">₹ 312.00</p>
      <a href="Buy.php" class="button" target = "blank">Buy</a>

   

      <button class="add-to-cart">Add to Cart</button>
    </div>
    <div class="product">
      <img src="7.jpg" alt="Product 1">
      <p class="product-name">Stylish Suit</p>
      <p class="product-price">₹ 3500.00</p>
      <a href="Buy2.php" class="button"  target = "blank">Buy</a>

      <button class="add-to-cart">Add to Cart</button>
     

    </div>
    
    <div class="product">
      <img src="1.jpg" alt="Product 3">
      <p class="product-name">Black  Zara T-shirt</p>
      <p class="product-price">₹ 7999</p>
      <a href="Buy.php" class="button" target = "blank">Buy</a>
      <button class="add-to-cart">Add to Cart</button>

    </div>
    
      <div class="product">
        <img src="3.jpg" alt="Product 1">
        <p class="product-name">Stylish Jacket</p>
        <p class="product-price">₹ 9999.99</p>
        <a href="Buy.php" class="button"  target = "blank">Buy</a>

        <button class="add-to-cart">Add to Cart</button>
      </div>
  </div>

  
  <footer>
    <p>&copy; 2025 ZARA | All rights reserved</p>
  </footer>

  <script>
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');

    menuToggle.addEventListener('click', () => {
      navLinks.classList.toggle('active');
    });
  </script>
</body>
</html>
