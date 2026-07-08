
<?php 

require('../connect.php');
if(isset($_POST['reg'])){
$fname = $_POST['firstname'];
$lname = $_POST['lastname'];
$email = $_POST['email'];
$pass = $_POST['pass'];
$address = $_POST['address'];
$dob = $_POST['dob'];
$pnum = $_POST['pnum'];

$query = "INSERT INTO `users`( `firstname`, `lastname`, `email`, `phonenumber`, `password`, `date_of_birth`, `address`) VALUES ('$fname','$lname','$email','$pnum','$pass','$dob','$address')";
$res = mysqli_query($con ,$query);
if($res){
    header('location:login.php');
}
else{
    echo "<script>alert('failed')</script>";
}

}
?>
<!doctype html>
<html lang="en">
    <head>
        <title>User Registration - Rapid Rescue</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

        <!-- Bootstrap CSS v5.2.1 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
              rel="stylesheet"
              integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
              crossorigin="anonymous" />
        <style>
            * {
                box-sizing: border-box;
                margin: 0px;
                padding: 0px;
            }
            .userimg{
                object-fit: contain;
            }
            body {
                background-color: white;

            }
            .f {
                /* background-color: #FFF4EA; */
                /* border-radius: 10px; */
                padding: 20px;
                color: maroon;
                /* margin: 0px 0px 50px 50px; */
            }
            @media (max-width:768px) {
                .f {
                    margin: 18px;
                    width: auto;
                }
             
                .userimg{
                        display: none;
                }
        }
            
            .link {
                text-decoration: none;
                color: gray;
            }
        </style>
    </head>

    <body>
        <div class="container ">
<div class="row">     
    <div class="col-md-7">

    <img src="..\admin\assets\user1.jpg" alt="" class="userimg" srcset="" width="600px" height="700px">
    </div>
    <div class="col-md-5 f">
            <h2 class="text-center mb-4">Register</h2>
            <form action="admin_register.php" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="firstname" class="form-label">First Name</label>
                    <input type="text" class="form-control" name="firstname" id="firstname" placeholder="Enter your first name" required />
                </div>

                <div class="mb-3">
                    <label for="lastname" class="form-label">Last Name</label>
                    <input type="text" class="form-control" name="lastname" id="lastname" placeholder="Enter your last name" required />
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="abc@mail.com" required />
                </div>

                <div class="mb-3">
                    <label for="pass" class="form-label">Password</label>
                    <input type="password" class="form-control" name="pass" id="pass" placeholder="Enter a password" required />
                </div>

                <div class="mb-3">
                    <label for="pnum" class="form-label">Phone Number</label>
                    <input type="number" class="form-control" name="pnum" id="pnum" placeholder="Enter your phone number" required />
                </div>

                <div class="mb-3">
                    <label for="dob" class="form-label">Date of Birth</label>
                    <input type="date" class="form-control" name="dob" id="dob" required />
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control" name="address" id="address" placeholder="Enter your address" required />
                </div>

                <input type="submit" value="Register" name="reg" class="btn btn-dark" style="margin-bottom:10px;">
                <br>
                <a href="login.php" class="link">Already have an account? <span style="color:brown;">Login</span></a>
            </form>
            </div>   
            </div>
        </div>

        <!-- Bootstrap JavaScript Libraries -->
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
                integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4JQkC+hVqc2pM8ODewa9r"
                crossorigin="anonymous"></script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
                integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
                crossorigin="anonymous"></script>
    </body>
</html>
