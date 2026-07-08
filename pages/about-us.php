<!doctype html>
<html lang="en">

<head>
    <title>Rapid Rescue</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap CSS v5.3.2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />

    <!-- Custom CSS -->
    <!-- <link rel="stylesheet" href="../css/index.css" /> -->
    <style>
        .nav {
            color: maroon;
            background-image: url('../images/about3.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            background-attachment: fixed;
            height: 480px;
            display: flex;
            flex-direction: column;
            font-family: "Playfair Display", serif;
            /* justify-content: CENTER; */
            font-optical-sizing: auto;
            font-weight: weight;
            font-style: normal;
        }

        .nav-link {
            color: maroon;
            font-size: 19px;
            font-weight: 600;
        }

        .nav-link:hover {
            color: maroon;
            font-weight: 700;
            font-size: 22px;

        }

        .navbar-brand {
            color: maroon;
            margin-left: 50px;
            object-fit: contain;
            font-weight: 700;
        }

        .mission-section {
            font-family: "Playfair Display", serif;
            padding: 50px;
        }

        .mission-content {
            font-family: "Playfair Display", serif;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 90px;
        }

        .mission-text {
            flex: 1;
        }

        .mission-text h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .mission-text p {
            font-size: 18px;
        }

        .mission-image img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            object-fit: contain;
        }

        .rows {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 320px;
            width: 900px;
            text-align: center;
        }
        @media (max-width: 768px) {
            .rows{
                display: black;
                width: auto;
                height: auto;
            }
            .nav {
                background-image: none;
            }
        }
        @media (max-width: 468px) {
            .rows{
                display: black;
                width: auto;
                height: auto;
                margin-top: 30px;
            }
            .nav {
                background-image: none;
                height: auto;
                
            }
        }
    </style>
</head>

<body>

    <?php require('../components/header.php') ?>
    <div class="rows">
        <h2 style="">ABOUT US</h2>
        <h5>At Rapid Rescue, we provide fast, reliable emergency medical services 24/7 with a highly trained team and
            advanced equipment, ensuring the highest standard of care when it matters most.</h5>
    </div>
   
    </nav>
    </header>
    <div class="container">
        <section class="mission-section ">
            <div class="mission-content row">
                <div class="mission-text col-lg-7 col-md-4 col-sm-12">
                    <h2>OUR MISSION</h2>
                    <p>
                        To provide rapid, reliable emergency medical services 24/7, prioritizing patient safety and
                        well-being. We strive to deliver compassionate, high-quality care through our skilled team and
                        advanced medical equipment. Every second counts, and we are committed to being there when you
                        need us most.


                    </p>
                </div>
                <div class="mission-image col-lg-5 col-md-4 col-sm-12">
                    <img src="../images/about2.jpg" alt="Mission Image" width="400px" height="400px" />
                </div>
            </div>

        </section>
        <section class="mission-section">
            <div class="mission-content row">
            <div class="mission-text col-lg-7 col-md-4 col-sm-12">
            <h2>OUR VISION</h2>
                    <p>
                         To be the leading provider of emergency medical services, known for our speed, compassion, and excellence. We envision a future where every community has immediate access to life-saving care, ensuring the best possible outcomes in critical moments.


                    </p>
                </div>
                <div class="mission-image col-lg-5 col-md-4 col-sm-12">
                    <img src="../images/about4.png" alt="Mission Image" width="400px" height="400px" />
                </div>
            </div>

        </section>
    </div>
    <?php require('../components/footer.php') ?>


    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>

</html>