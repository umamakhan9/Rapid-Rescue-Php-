<?php 

require('../users_dashboard/connect.php');
if (isset($_POST['msg'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $query = "INSERT INTO `reviews`( `name`, `email`, `subject`, `message`) VALUES ('$name','$email','$subject','$message')";
    $res =mysqli_query($con,$query);
    if($res){
        echo '<script>alert("Your message submitted . Thankyou!!")</script>';
    }



}

?>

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
    <style>
        * {
           

            font-family: "Playfair Display", serif;
            font-optical-sizing: auto;
            font-weight: weight;
            font-style: normal;
        }

        .nav {
            color: maroon;

            font-family: "Playfair Display", serif;
            font-optical-sizing: auto;
            font-weight: weight;
            font-style: normal;
        }

        /* 
        .rows {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 320px;
            width: 900px;
            text-align: center;
        } */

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

        .contact-section {
            padding: 50px 0;
            color: maroon;
        }

        .form-control,
        .btn {
            border-radius: 5px;
            color: maroon;
        }

  

        @media (max-width: 768px) {
        
        }

        .imgcon {
            object-fit: contain;

        }
        @media (max-width:768px) {
            .imgcon{
                width:contain;
            }
        }
    </style>
</head>

<body>
    <?php require('../components/header.php') ?>

    </nav>
    </header>
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-4 col-sm-12 pt-5 mt-5">
                <h2 style="">CONTACT US</h2>
                <h5>At Rapid Rescue, we provide fast, reliable emergency medical services 24/7 with a highly trained
                    team and
                    advanced equipment, ensuring the highest standard of care when it matters most.</h5>
            </div>

            <div class="col-lg-6 col-md-4 col-sm-12">

                <img src="../images/contact.jpg" class="imgcon" alt="Contact us Image" width="450px" height="370px" />
            </div>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <div class="col-lg-6 col-md-4 col-sm-12">
                <img src="../images/contact2.jpeg" class="imgcon" alt=" Image" width="450px" height="470px" />
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="" class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" id="" aria-describedby="helpId"
                            placeholder="" />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="" aria-describedby="emailHelpId"
                            placeholder="abc@mail.com" />

                    </div>
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required />
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="4" placeholder="Your Message"
                            required></textarea>
                    </div>
                    <input type="submit" name="msg" class="btn btn-dark text-light" value="Send Message">


                </form>
            </div>

        </div>
    </div>
    <?php require('../components/footer.php') ?>
    <!-- Bootstrap JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>

</html>