<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Commerce Home</title>
  <link rel="stylesheet" href="styles.css">
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

  
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</head>
<body>

<nav class="navbar navbar-expand-lg ">
    <div class="container-fluid">


      <div class="logo">ZARA</div>
    

          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span> 
          </button>
      
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item "><a class="nav-link" href="index.php">Home</a></li>
          
          <li class="nav-item "><a class="nav-link" href="Gallery.php">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="product.php">Product</a></li>
        </ul>
        
        <div class="d-flex">
          <input class="form-control me-2" type="search" placeholder="Search..." aria-label="Search">
          
          <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="login.php"><i class="fas fa-user-circle fa-2x" style="color:rgb(255, 255, 255);"></i></a></li>
          
          <li class="nav-item"><a class="nav-link" href="registration.php"> <i class="fas fa-cart-plus fa-2x" style="color:rgb(255, 255, 255);"></i></a></li>
          </ul>

        </div>
      </div>
    </div>
  </nav>

  <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add To Cart</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color:rgb(255, 255, 255);
            
        }
        .cart-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 60%;
            margin: auto;
        }
        .cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }
        .cart-item img {
            width: 60px;
            height: auto;
            border-radius: 5px;
        }
        .item-details {
            flex: 1;
            padding: 0 20px;
        }
        .quantity-controls {
            display: flex;
            align-items: center;
        }
        .quantity-controls button {
            padding: 5px 10px;
            margin: 0 5px;
            border: none;
            background: #ddd;
            cursor: pointer;
        }
        .price {
            font-weight: bold;
        }
        .head{
          font-family: 'Arial', sans-serif; /* Set font family */
            font-size: 34px; /* Set font size */
            color:rgb(237, 21, 21); /* Set text color */
            font-weight: bold; /* Make the text bold */
            text-align: center; 
        }
      
       .header{
        font-family: Georgia, serif;
        font-size: 34px; /* Set font size */
       }
       .total{
        font-family: Georgia, serif;
        font-size: 34px; /* Set font size */


       }
    </style>
</head>
<body>
    <div class="cart-container">
        <h2 class = "head">Add To Cart</h2>
        <div class="cart-item">
            <img src="backg.jpg" alt="Polo White Tshirt">
            <div class="item-details">
                <p><strong>Polo White T-Shirt</strong><br>Shell High - White</p>
            </div>
            <div class="quantity-controls">
                <button>-</button>
                <span>2</span>
                <button>+</button>
            </div>
            <div class="price">549</div>
        </div>
        <div class="cart-item">
            <img src="50.jpg" alt="Maison Margiela Sneakers">
            <div class="item-details">
                <p><strong>Maison Black</strong><br>Future Sneakers - Black</p>
            </div>
            <div class="quantity-controls">
                <button>-</button>
                <span>1</span>
                <button>+</button>
            </div>
            <div class="price">399</div>
        </div>
        <div class="cart-item">
            <img src="4.jpg" alt="Our Legacy Scarf">
            <div class="item-details">
                <p><strong>White England</strong><br>Brushed Scarf - Brown</p>
            </div>
            <div class="quantity-controls">
                <button>-</button>
                <span>1</span>
                <button>+</button>
            </div>
            <div class="price">599</div>

            
        </div>
        <div class="cart-item">
            <img src="7.jpg" alt="Maison Margiela Sneakers">
            <div class="item-details">
                <p><strong> Margiela</strong><br>Suit for Men  - Black</p>
            </div>
            <div class="quantity-controls">
                <button>-</button>
                <span>1</span>
                <button>+</button>
            </div>
            <div class="price">1599</div>
        </div>
        <div class="cart-item">
            <img src="2.jpg" alt="Maison Margiela Sneakers">
            <div class="item-details">
                <p><strong>Maison Margiela - Gray</strong><br>Future Suit - Gray</p>
            </div>
            <div class="quantity-controls">
                <button>-</button>
                <span>1</span>
                <button>+</button>
            </div>
            <div class="price">3500</div>
        </div>
        <div class="cart-item">
            <img src="79.jpg" alt="Maison Margiela Sneakers">
            <div class="item-details">
                <p><strong>Maison Margiela</strong><br>Lady Jecket </p>
            </div>
            <div class="quantity-controls">
                <button>-</button>
                <span>1</span>
                <button>+</button>
            </div>
            <div class="price">2500</div>
        </div>
        <div class="cart-item">
           
            <div class="header">
                <p>Total</p>
            </div>
          
            <div class="total">8547</div>
        </div>

        
    </div>
</body>
</html>
