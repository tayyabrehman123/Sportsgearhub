<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Responsive Admin &amp; Dashboard Template based on Bootstrap 5">
	<meta name="author" content="AdminKit">
	<meta name="keywords" content="adminkit, bootstrap, bootstrap 5, admin, dashboard, template, responsive, css, sass, html, theme, front-end, ui kit, web">

	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="img/icons/icon-48x48.png" />

	<link rel="canonical" href="https://demo-basic.adminkit.io/pages-blank.html" />

	<title>sportsgearhub</title>

	<link href="css/app.css" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
	<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
	<style>
		.ratings{
			margin-right:10px;
		}
		
		.ratings i{
			
			color:#cecece;
			font-size:15px;
		}
		
		.rating-color{
			color:#fbc634 !important;
		}
	</style>
</head>

<body>
	<div class="wrapper">
		<nav id="sidebar" class="sidebar js-sidebar">
			<div class="sidebar-content js-simplebar">
				<a class="sidebar-brand" href="index.php">
          <span class="align-middle">sportsgearhub</span>
        </a>

				<ul class="sidebar-nav">
					<li class="sidebar-header">
						Pages
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="index.php">
              <i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Dashboard</span>
            </a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="pages-profile.php">
              <i class="align-middle" data-feather="user"></i> <span class="align-middle">Profile</span>
            </a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="pages-productM.php">
              <i class="align-middle" data-feather="log-in"></i> <span class="align-middle">product manegment</span>
            </a>
					</li>

					

					<li class="sidebar-item">
						<a class="sidebar-link" href="pages-customerM.php">
              <i class="align-middle" data-feather="user-plus"></i> <span class="align-middle">customer manegment</span>
            </a>
					</li>

					<li class="sidebar-item active">
						<a class="sidebar-link" href="pages-review.php">
              <i class="align-middle" data-feather="book"></i> <span class="align-middle">feedback and reviews</span>
            </a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="pages-order.php">
              <i class="align-middle" data-feather="book"></i> <span class="align-middle">order manegemant</span>
            </a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="charts-analytic.php">
              <i class="align-middle" data-feather="bar-chart-2"></i> <span class="align-middle">Analytics and reportings</span>
            </a>
					</li>
				</ul>

			</div>
		</nav>

		<div class="main">
			<nav class="navbar navbar-expand navbar-light navbar-bg">
				<a class="sidebar-toggle js-sidebar-toggle">
          <i class="hamburger align-self-center"></i>
        </a>

				<div class="navbar-collapse collapse">
					<ul class="navbar-nav navbar-align">
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle" href="#" id="alertsDropdown" data-bs-toggle="dropdown">
								<div class="position-relative">
									<i class="align-middle" data-feather="bell"></i>
									<span class="indicator">4</span>
								</div>
							</a>
							<div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="alertsDropdown">
								<div class="dropdown-menu-header">
									4 New Notifications
								</div>
								<div class="list-group">
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<i class="text-danger" data-feather="alert-circle"></i>
											</div>
											<div class="col-10">
												<div class="text-dark">Update completed</div>
												<div class="text-muted small mt-1">Restart server 12 to complete the update.</div>
												<div class="text-muted small mt-1">30m ago</div>
											</div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<i class="text-warning" data-feather="bell"></i>
											</div>
											<div class="col-10">
												<div class="text-dark">Lorem ipsum</div>
												<div class="text-muted small mt-1">Aliquam ex eros, imperdiet vulputate hendrerit et.</div>
												<div class="text-muted small mt-1">2h ago</div>
											</div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<i class="text-primary" data-feather="home"></i>
											</div>
											<div class="col-10">
												<div class="text-dark">Login from 192.186.1.8</div>
												<div class="text-muted small mt-1">5h ago</div>
											</div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<i class="text-success" data-feather="user-plus"></i>
											</div>
											<div class="col-10">
												<div class="text-dark">New connection</div>
												<div class="text-muted small mt-1">Christina accepted your request.</div>
												<div class="text-muted small mt-1">14h ago</div>
											</div>
										</div>
									</a>
								</div>
								<div class="dropdown-menu-footer">
									<a href="#" class="text-muted">Show all notifications</a>
								</div>
							</div>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle" href="#" id="messagesDropdown" data-bs-toggle="dropdown">
								<div class="position-relative">
									<i class="align-middle" data-feather="message-square"></i>
								</div>
							</a>
							<div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="messagesDropdown">
								<div class="dropdown-menu-header">
									<div class="position-relative">
										4 New Messages
									</div>
								</div>
								<div class="list-group">
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<img src="img/avatars/avatar-5.jpg" class="avatar img-fluid rounded-circle" alt="Vanessa Tucker">
											</div>
											<div class="col-10 ps-2">
												<div class="text-dark">Vanessa Tucker</div>
												<div class="text-muted small mt-1">Nam pretium turpis et arcu. Duis arcu tortor.</div>
												<div class="text-muted small mt-1">15m ago</div>
											</div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<img src="img/avatars/avatar-2.jpg" class="avatar img-fluid rounded-circle" alt="William Harris">
											</div>
											<div class="col-10 ps-2">
												<div class="text-dark">William Harris</div>
												<div class="text-muted small mt-1">Curabitur ligula sapien euismod vitae.</div>
												<div class="text-muted small mt-1">2h ago</div>
											</div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<img src="img/avatars/avatar-4.jpg" class="avatar img-fluid rounded-circle" alt="Christina Mason">
											</div>
											<div class="col-10 ps-2">
												<div class="text-dark">Christina Mason</div>
												<div class="text-muted small mt-1">Pellentesque auctor neque nec urna.</div>
												<div class="text-muted small mt-1">4h ago</div>
											</div>
										</div>
									</a>
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<img src="img/avatars/avatar-3.jpg" class="avatar img-fluid rounded-circle" alt="Sharon Lessman">
											</div>
											<div class="col-10 ps-2">
												<div class="text-dark">Sharon Lessman</div>
												<div class="text-muted small mt-1">Aenean tellus metus, bibendum sed, posuere ac, mattis non.</div>
												<div class="text-muted small mt-1">5h ago</div>
											</div>
										</div>
									</a>
								</div>
								<div class="dropdown-menu-footer">
									<a href="#" class="text-muted">Show all messages</a>
								</div>
							</div>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
                <i class="align-middle" data-feather="settings"></i>
              </a>

							<a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
                <img src="img/avatars/avatar.jpg" class="avatar img-fluid rounded me-1" alt="Charles Hall" /> <span class="text-dark">Charles Hall</span>
              </a>
							<div class="dropdown-menu dropdown-menu-end">
								<a class="dropdown-item" href="pages-profile.php"><i class="align-middle me-1" data-feather="user"></i> Profile</a>
								<a class="dropdown-item" href="#"><i class="align-middle me-1" data-feather="pie-chart"></i> Analytics</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="index.php"><i class="align-middle me-1" data-feather="settings"></i> Settings & Privacy</a>
								<a class="dropdown-item" href="#"><i class="align-middle me-1" data-feather="help-circle"></i> Help Center</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="../logout.php">Log out</a>
							</div>
						</li>
					</ul>
				</div>
			</nav>


			<main class="content">
				<div class="container-fluid p-0">

					<h1 class="h3 mb-3"><strong>feedback</strong> reviews</h1>
                    <section>
                        <div class="row d-flex justify-content-center">
                          <div class="col-md-10 col-xl-8 text-center">
                            <h3 class="mb-4">Testimonials</h3>
                            <p class="mb-4 pb-2 mb-md-5 pb-md-0">
                              Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit, error amet
                              numquam iure provident voluptate esse quasi, veritatis totam voluptas nostrum
                              quisquam eum porro a pariatur veniam.
                            </p>
                          </div>
                        </div>
                      
                        <div class="row text-center">
                          <div class="col-md-4 mb-5 mb-md-0">
                            <div class="d-flex justify-content-center mb-4">
                              <img src="https://mdbcdn.b-cdn.net/img/Photos/Avatars/img%20(1).webp"
                                class="rounded-circle shadow-1-strong" width="150" height="150" />
                            </div>
                            <h5 class="mb-3">Maria Smantha</h5>
                            <h6 class="text-primary mb-3">Web Developer</h6>
                            <p class="px-xl-3">
                              <i class="fas fa-quote-left pe-2"></i>Lorem ipsum dolor sit amet, consectetur
                              adipisicing elit. Quod eos id officiis hic tenetur quae quaerat ad velit ab hic
                              tenetur.
                            </p>
                            <ul class="list-unstyled d-flex justify-content-center mb-0">
                              <li>
                                <i class="fas fa-star fa-sm text-warning"></i>
                              </li>
                              <li>
                                <i class="fas fa-star fa-sm text-warning"></i>
                              </li>
                              <li>
                                <i class="fas fa-star fa-sm text-warning"></i>
                              </li>
                              <li>
                                <i class="fas fa-star fa-sm text-warning"></i>
                              </li>
                              <li>
                                <i class="fas fa-star-half-alt fa-sm text-warning"></i>
                              </li>
                            </ul>
                          </div>
                          <div class="col-md-4 mb-5 mb-md-0">
                            <div class="d-flex justify-content-center mb-4">
                              <img src="https://mdbcdn.b-cdn.net/img/Photos/Avatars/img%20(2).webp"
                                class="rounded-circle shadow-1-strong" width="150" height="150" />
                            </div>
                            <h5 class="mb-3">Lisa Cudrow</h5>
                            <h6 class="text-primary mb-3">Graphic Designer</h6>
                            <p class="px-xl-3">
                              <i class="fas fa-quote-left pe-2"></i>Ut enim ad minima veniam, quis nostrum
                              exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid commodi.
                            </p>
                            <ul class="list-unstyled d-flex justify-content-center mb-0">
                              <li>
                                <i class="fas fa-star fa-sm text-warning"></i>
                              </li>
                              <li>
                                <i class="fas fa-star fa-sm text-warning"></i>
                              </li>
                              <li>
                                <i class="fas fa-star fa-sm text-warning"></i>
                              </li>
                              <li>
                                <i class="fas fa-star fa-sm text-warning"></i>
                              </li>
                              <li>
                                <i class="fas fa-star fa-sm text-warning"></i>
                              </li>
                            </ul>
                          </div>
                          <div class="col-md-4 mb-0">
                            <div class="d-flex justify-content-center mb-4">
                              <img src="https://mdbcdn.b-cdn.net/img/Photos/Avatars/img%20(9).webp"
                                class="rounded-circle shadow-1-strong" width="150" height="150" />
                            </div>
                            <h5 class="mb-3">John Smith</h5>
                            <h6 class="text-primary mb-3">Marketing Specialist</h6>
                            <p class="px-xl-3">
                              <i class="fas fa-quote-left pe-2"></i>At vero eos et accusamus et iusto odio
                              dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti.
                            </p>
                            <ul class="list-unstyled d-flex justify-content-center mb-0">
                              <li>
                                <i class="fas fa-star fa-sm text-warning"></i>
                              </li>
                              <li>
                                <i class="fas fa-star fa-sm text-warning"></i>
                              </li>
                              <li>
                                <i class="fas fa-star fa-sm text-warning"></i>
                              </li>
                              <li>
                                <i class="fas fa-star fa-sm text-warning"></i>
                              </li>
                              <li>
                                <i class="far fa-star fa-sm text-warning"></i>
                              </li>
                            </ul>
                          </div>
                        </div>
                      </section>
					
				</div>
			</main>

			<main class="content">
				<div class="container-fluid p-0">

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<br>
									<h5 class="card-title mb-0">jack halow</h5>
									<p>This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
									<div class="d-flex justify-content-between align-items-center">
										<div class="ratings">
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star"></i>
										</div>
									</div>	 
								</div>
								<div class="card-body">
								</div>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<br>
									<h5 class="card-title mb-0">jack halow</h5>
									<p>This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
									<div class="d-flex justify-content-between align-items-center">
										<div class="ratings">
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star"></i>
										</div>
									</div>	 
								</div>
								<div class="card-body">
								</div>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<br>
									<h5 class="card-title mb-0">jack halow</h5>
									<p>This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
									<div class="d-flex justify-content-between align-items-center">
										<div class="ratings">
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star"></i>
										</div>
									</div>	 
								</div>
								<div class="card-body">
								</div>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<br>
									<h5 class="card-title mb-0">jack halow</h5>
									<p>This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
									<div class="d-flex justify-content-between align-items-center">
										<div class="ratings">
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star"></i>
										</div>
									</div>	 
								</div>
								<div class="card-body">
								</div>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<br>
									<h5 class="card-title mb-0">jack halow</h5>
									<p>This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
									<div class="d-flex justify-content-between align-items-center">
										<div class="ratings">
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star rating-color"></i>
											<i class="fa fa-star"></i>
										</div>
									</div>	 
								</div>
								<div class="card-body">
								</div>
							</div>
						</div>
					</div>
						

				</div>
			</main>

			<footer class="footer">
				<div class="container-fluid">
					<div class="row text-muted">
						<div class="col-6 text-start">
							<p class="mb-0">
								<a class="text-muted" href="https://adminkit.io/" target="_blank"><strong>AdminKit</strong></a> - <a class="text-muted" href="https://adminkit.io/" target="_blank"><strong>Bootstrap Admin Template</strong></a>								&copy;
							</p>
						</div>
						<div class="col-6 text-end">
							<ul class="list-inline">
								<li class="list-inline-item">
									<a class="text-muted" href="https://adminkit.io/" target="_blank">Support</a>
								</li>
								<li class="list-inline-item">
									<a class="text-muted" href="https://adminkit.io/" target="_blank">Help Center</a>
								</li>
								<li class="list-inline-item">
									<a class="text-muted" href="https://adminkit.io/" target="_blank">Privacy</a>
								</li>
								<li class="list-inline-item">
									<a class="text-muted" href="https://adminkit.io/" target="_blank">Terms</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</footer>
		</div>
	</div>

	<script src="js/app.js"></script>

</body>

</html>