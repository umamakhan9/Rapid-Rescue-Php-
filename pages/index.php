<!doctype html>
<html lang="en">

<head>
    <title>Rapid Rescue</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap CSS v5.3.2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/index.css" />
</head>

<body>
    <?php require('../components/header.php'); ?>

    <!-- Hero Section -->
    <div class="pp">
        <div class="container sp">
            <h2 class="search-title text-center" style="color:maroon;">"Get Emergency Medical Help Fast with Rapid Rescue"</h2>
            <p style="font-size: 19px;color:maroon; font-weight:500;" class="search-subtitle text-center">"Request an ambulance in seconds, track its location in real-time, and receive life-saving assistance when you need it most."</p>
            <button type="button" class="btn btn-danger" href="emergency.php" style="font-size: 16px; padding: 10px 20px;">
                Emergency
            </button>
        </div>
    </div>
</nav>
</header>

    <!-- Hero Section -->
    <section class="service-hero">
        <div class="container text-center">
            <h2>Our Services</h2>
            <p>Your safety is our priority. Fast, reliable, and professional emergency medical help, whenever you need it.</p>
        </div>
        <section class="service-section" id="service-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="service-card text-center">
                            <i class="fas fa-ambulance fa-3x mb-3"></i>
                            <h3>24/7 Ambulance Service</h3>
                            <p>Our team is always ready to respond to your emergency, day or night.</p>
                            <a href="contact_us.php" class="btn btn-dark">Contact Us</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="service-card text-center">
                            <i class="fas fa-map-marker-alt fa-3x mb-3"></i>
                            <h3>Real-time Tracking</h3>
                            <p>Know exactly when help will arrive with real-time tracking of our ambulances.</p>
                            <a href="#tracking" class="btn btn-dark">Track Now</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="service-card text-center">
                            <i class="fas fa-stethoscope fa-3x mb-3"></i>
                            <h3>Certified Medical Team</h3>
                            <p>Our ambulances are equipped with the latest medical equipment and certified paramedics.</p>
                            <a href="team.php" class="btn btn-dark">Meet Our Team</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </section>

    <!-- Services Overview -->
    

    <?php require('../components/footer.php') ?>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
</body>

</html>
