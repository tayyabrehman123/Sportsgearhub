<?php
require 'connectionss.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>sports gear hub</title>
  <link rel="stylesheet" href="stylehub.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>    

  </style>
</head>

<body>


    <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="sportsgearhub.php" >Sportsgearhub</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0" style="font-size: 20px;">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="sportsgearhub.php">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="aboutus.php">About us</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="product.php" >Products</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="contactus.php" >Contact Us</a>
            </li>
            <li class="nav-item">
              <a class="nav-link position-relative" href="cart.php">
                <i class="bi bi-cart"></i>
                <span class="position-absolute top-1 start-100 translate-middle badge rounded-pill bg-danger">
                  1
                  <span class="visually-hidden">unread messages</span>
                </span>
              </a>
            </li>
            
          </ul>
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-but">
              <a class="btn btn-outline-light" href="signup.php">SignUp</a>
            </li>
            <li class="nav-but">
              <a class="btn btn-outline-light" href="login.php">login</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>



    <section class="vh-100" style="background-color: #bab8b7; background-image: url('https://mdbcdn.b-cdn.net/img/Photos/new-templates/search-box/img4.webp');">
      <div class="container h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
          <div class="col">
            <p><span class="h2">Shopping Cart </span><span class="h4">(1 item in your cart)</span></p>
    
            <?php
        // Fetch items from cart
        $sql = "SELECT * FROM cart";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
        ?>

            <div class="card mb-4">
              <div class="card-body p-4">

                <div class="row align-items-center">
                  <div class="col-md-2">
                    <img src="<?php echo $row['photo']; ?>"
                      class="img-fluid" alt="Product Image">
                  </div>
                  <div class="col-md-2 d-flex justify-content-center">
                    <div>
                      <p class="small text-muted mb-4 pb-2">Name</p>
                      <p class="lead fw-normal mb-0"><?php echo $row['product_name']; ?></p>
                    </div>
                  </div>
                  <div class="col-md-2 d-flex justify-content-center">
                    <div>
                      <p class="small text-muted mb-4 pb-2">Quantity</p>
                      <p class="lead fw-normal mb-0"><?php echo $row['quantity']; ?></p>
                    </div>
                  </div>
                  <div class="col-md-2 d-flex justify-content-center">
                    <div>
                      <p class="small text-muted mb-4 pb-2">Price</p>
                      <p class="lead fw-normal mb-0">$<?php echo $row['price']; ?></p>
                    </div>
                  </div>
                </div>

              </div>
            </div>

        <?php
          }
        } else {
          echo "<p>No items in the cart</p>";
        }
        ?>
    
            <div class="card mb-5">
              <div class="card-body p-4">
    
                <div class="float-end">
                  <p class="mb-0 me-5 d-flex align-items-center">
                    <span class="small text-muted me-2">Order total:</span> <span
                      class="lead fw-normal">$180</span>
                  </p>
                </div>
    
              </div>
            </div>
    
            <div class="d-flex justify-content-end">
              <button type="button" class="btn btn-light btn-lg me-2">Continue shopping</button>
              <button type="button" class="btn btn-primary btn-lg">Add to cart</button>
            </div>
    
          </div>
        </div>
      </div>
    </section>



  <footer>

    <div class="contact-info">
      <h3>Contact Us</h3>
      <p>Email: info@sportsstore.com</p>
      <p>Phone: (123) 456-7890</p>
      <p>Address: 123 Sports Street, Cityville</p>
    </div>

    <div class="quick-links">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">About Us</a></li>
        <li><a href="#">Products</a></li>
        <li><a href="#">Contact Us</a></li>
        <!-- Add more quick links as needed -->
      </ul>
    </div>

    <div class="social-media">
      <h3>Connect With Us</h3>
      <a href="#" target="_blank" style="font-size: xx-large; padding:left 30px"><i class="bi bi-instagram  "></i></a>
      <a href="#" target="_blank" style="font-size: xx-large; padding: 30px"><i class="bi bi-facebook  "></i></a>
      <a href="#" target="_blank" style="font-size: xx-large; padding:left 30px"><i class="bi bi-twitter "></i></a>
      <!-- Add more social media links as needed -->
    </div>

  </footer>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
</body>

</html>