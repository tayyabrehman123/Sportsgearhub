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

    <br>
    <br>
    <br>
    <div class="text-center">
      <h1>products</h1>
    </div>

    <br>
    <br>
    <br>

    <div id="carouselExample" class="carousel slide">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="overlay"></div>
          <img  class="overley" src="webphoto\nikehh.jpeg" class="d-block w-100" alt="...">
          <div class="contents">
              <h1>nike shoes</h1>
          </div>
        </div>
      </div>
    </div>

    <br>
    <br>
    <br>


    <div class="container">
      <div class="row row-cols-1 row-cols-md-3 g-4">
      <?php
        // SQL query to fetch products from the database
        $sql = "SELECT * FROM nike_shoes";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            // Output data of each row
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='col'>";
                echo "<div class='card h-100'>";
                echo "<a href='" . $row['product_url'] . "'><img src='" . $row['image_url'] . "' class='card-img-top' alt='...'></a>";
                echo "<div class='card-body'>";
                echo "<h5 class='card-title'>" . $row['product_name'] . "</h5>";
                echo "<p class='card-text'>" . $row['description'] . "</p>";
                echo "<p class='card-text'> price:" . $row['price'] . "</p>";
                // Add to Cart button
                echo "<form action='add_to_cart.php' method='post'>";
                echo "<input type='hidden' name='product_id' value='" . $row['id'] . "'>";
                echo "<input type='hidden' name='product_name' value='" . $row['product_name'] . "'>";
                echo "<input type='hidden' name='price' value='" . $row['price'] . "'>";
                echo "<input type='number' name='quantity' value='1' min='1'>";
                echo "<button type='submit' class='btn btn-primary'>Add to Cart</button>";
                echo "</form>";
                echo "</div>";
                echo "</div>";
                echo "</div>";
            }
        } else {
            echo "0 results";
        }

        // Close connection
        //mysqli_close($conn);
        ?>
    </div>
  </div>
  <br>
  <br>
  <br>

    <div id="carouselExample" class="carousel slide">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="overlay"></div>
          <img  class="overley" src="webphoto\Cricket1-resized-banner.png"class="d-block w-100" alt="...">
          <div class="contents">
            <h1>Cricket bats</h1>
          </div>
        </div>
      </div>
    </div>
    <br>
    <br>
    <br>
    <div class="container">
      <div class="row row-cols-1 row-cols-md-3 g-4">
      <?php
        // SQL query to fetch products from the database
        $sql = "SELECT * FROM cricket_bats";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            // Output data of each row
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='col'>";
                echo "<div class='card h-100'>";
                echo "<a href='" . $row['product_url'] . "'><img src='" . $row['image_url'] . "' class='card-img-top' alt='...'></a>";
                echo "<div class='card-body'>";
                echo "<h5 class='card-title'>" . $row['product_name'] . "</h5>";
                echo "<p class='card-text'>" . $row['description'] . "</p>";
                echo "<p class='card-text'> price:" . $row['price'] . "</p>";
                // Add to Cart button
                echo "<form action='add_to_cart.php' method='post'>";
                echo "<input type='hidden' name='product_id' value='" . $row['id'] . "'>";
                echo "<input type='hidden' name='product_name' value='" . $row['product_name'] . "'>";
                echo "<input type='hidden' name='price' value='" . $row['price'] . "'>";
                echo "<input type='number' name='quantity' value='1' min='1'>";
                echo "<button type='submit' class='btn btn-primary'>Add to Cart</button>";
                echo "</form>";
                echo "</div>";
                echo "</div>";
                echo "</div>";
            }
        } else {
            echo "0 results";
        }

        // Close connection
        //mysqli_close($conn);
        ?>
    </div>
  </div>
  <br>
  <br>
  <br>

  <div id="carouselExample" class="carousel slide">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="overlay"></div>
        <img  class="overley" src="webphoto\hockey.jpeg" class="d-block w-100" alt="...">
        <div class="contents">
          <h1>Hockey accessories</h1>
        </div>
      </div>
    </div>
  </div>

  <br>
  <br>
  <br>

  <div class="container">
    <div class="row row-cols-1 row-cols-md-3 g-4">
    <?php
        // SQL query to fetch products from the database
        $sql = "SELECT * FROM hockey_accessories";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            // Output data of each row
            while ($row = mysqli_fetch_assoc($result))
            {
                echo "<div class='col'>";
                echo "<div class='card h-100'>";
                echo "<a href='" . $row['product_url'] . "'><img src='" . $row['image_url'] . "' class='card-img-top' alt='...'></a>";
                echo "<div class='card-body'>";
                echo "<h5 class='card-title'>" . $row['product_name'] . "</h5>";
                echo "<p class='card-text'>" . $row['description'] . "</p>";
                echo "<p class='card-text'> price:" . $row['price'] . "</p>";
                // Add to Cart button
                echo "<form action='add_to_cart.php' method='post'>";
                echo "<input type='hidden' name='product_id' value='" . $row['id'] . "'>";
                echo "<input type='hidden' name='product_name' value='" . $row['product_name'] . "'>";
                echo "<input type='hidden' name='price' value='" . $row['price'] . "'>";
                echo "<input type='number' name='quantity' value='1' min='1'>";
                echo "<button type='submit' class='btn btn-primary'>Add to Cart</button>";
                echo "</form>";
                echo "</div>";
                echo "</div>";
                echo "</div>";
            }
        } else {
            echo "0 results";
        }

        // Close connection
        mysqli_close($conn);
        ?>
  </div>
</div>


  <br>
  <br>
  <br>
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