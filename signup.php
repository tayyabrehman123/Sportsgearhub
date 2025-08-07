<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'connectionss.php';

if(isset($_POST['submit'])) {
    $username = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    

    // Formulate the SQL query
    $sql = "INSERT INTO users (`name`, `email`, `password`) VALUES ('$username', '$email', '$password')";

    // Execute the SQL query
    if (mysqli_query($conn, $sql)) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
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




  <section class="vh-100 bg-image"
  style="background-image: url('https://mdbcdn.b-cdn.net/img/Photos/new-templates/search-box/img4.webp');">
  <div class="mask d-flex align-items-center h-100 gradient-custom-3">
    <div class="container h-100">
      <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-12 col-md-9 col-lg-7 col-xl-6">
          <div class="card" style="border-radius: 15px;">
            <div class="card-body p-5">
              <h2 class="text-uppercase text-center mb-5">Create an account</h2>

              <form method="post" action="">
                <div class="form-outline mb-4">
                  <input type="text" name="name" id="form3Example1cg" class="form-control form-control-lg" />
                  <label class="form-label" for="form3Example1cg">Your Name</label>
                </div>

                <div class="form-outline mb-4">
                  <input type="email" name="email" id="form3Example3cg" class="form-control form-control-lg" />
                  <label class="form-label" for="form3Example3cg">Your Email</label>
                </div>

                <div class="form-outline mb-4">
                  <input type="password" name="password" id="form3Example4cg" class="form-control form-control-lg" />
                  <label class="form-label" for="form3Example4cg">Password</label>
                </div>
                
                <div class="form-check d-flex justify-content-center mb-5">
                  <input class="form-check-input me-2" type="checkbox" value="" id="form2Example3cg" />
                  <label class="form-check-label" for="form2Example3g">
                    I agree all statements in <a href="#!" class="text-body"><u>Terms of service</u></a>
                  </label>
                </div>

                <div class="d-flex justify-content-center">
                  <button type="submit"
                    class="btn btn-success btn-block btn-lg gradient-custom-4 text-body">Register</button>
                </div>

                <p class="text-center text-muted mt-5 mb-0">Have already an account? <a href="login.php"
                    class="fw-bold text-body"><u>Login here</u></a></p>

              </form>

            </div>
          </div>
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