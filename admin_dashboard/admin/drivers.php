<?php 
session_start();
if(isset($_SESSION['id'])) {
  $id = $_SESSION['id'];
  if(isset($_GET['logout'])) {
    session_destroy();
    header('location:login.php');
  }
  $con = mysqli_connect('localhost','root','','techwiz');
if(isset($_POST['driver_reg'])){
$fname = $_POST['fname'];
$lname = $_POST['lname'];
$pnum = $_POST['pnum'];

$query = "INSERT INTO `drivers`( `firstname`, `lastname`, `phonenumber`) VALUES ('$fname','$lname','$pnum')";
$res = mysqli_query($con ,$query);

if($res){
  header('location:drivers.php');
}
}
if (isset($_POST['del_driver'])) {
  $driversid = $_POST['driversid'];

  // Sanitize the input to avoid SQL injection risks
  $driversid = mysqli_real_escape_string($con, $driversid);

  // Delete query
  $query = "DELETE FROM `drivers` WHERE driverid = $driversid";
  $res = mysqli_query($con, $query);

  if ($res) {
      // Redirect back to the drivers page after successful deletion
      header('Location: drivers.php');
      exit(); // Ensure no further code is executed
  } else {
      echo "Error: Could not delete driver.";
  }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Dashboard</title>
  <!-- CSS Links -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,600,700,800" rel="stylesheet" />
  <link href="assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="assets/css/black-dashboard.css?v=1.0.0" rel="stylesheet" />
  <link href="assets/demo/demo.css" rel="stylesheet" />
  <style>
            *{
                box-sizing: border-box;
                margin: 0px;
                padding: 0px;
            }
          
            .f{
                background-color:white;
                border-radius:10px;
                padding:20px;

                
            }
            @media (max-width:768px) {
                .f{
               margin: 18px;
               width: auto;
            }
            }
            .link{
                text-decoration: none;
                color: gray;
            }
        </style>
</head>

<body>
  <div class="wrapper">
    <?php require('components/sidebar.php') ?>
    <div class="main-panel">
      <?php require('components/navbar.php') ?>
      <div class="content"> 
  
 <div class="container f">
 <center><h1 style="font-family:Ariel;margin:20px">DRIVER REGISTER FORM</h1></center>
    <form action="drivers.php" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="" class="form-label">First Name</label>
            <input
                type="text"
                class="form-control"
                name="fname"
                id=""
                aria-describedby="helpId"
                placeholder="Enter your Name"
            />
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Last Name</label>
            <input
                type="text"
                class="form-control"
                name="lname"
                id=""
                aria-describedby="helpId"
                placeholder="Enter your Name"
            />
        </div>
        

<div class="mb-3">
    <label for="" class="form-label">Phone Number</label>
    <input
        type="number"
        class="form-control"
        name="pnum"
        id=""
        aria-describedby="helpId"
        placeholder="Enter your Phone Number"
    />
</div>


<input type="submit" value="Register" name="driver_reg" class="" style="background-color:#6B92AC;color:white;padding:10px 20px ; border:none; border-radius:10px;">
<br>

    </form>
 </div>
 <div class="container">
 <div class="table-responsive">
 <div class="table-responsive">
  <table class="table table-striped table-hover table-bordered align-middle ">
    <thead class="">
      <tr>
        <th  style="color:black;">First Name</th>
        <th  style="color:black;">Last Name</th>
        <th  style="color:black;">Phone Number</th>
        <th  style="color:black;">Action</th>
      </tr>
    </thead>
    <tbody class="table-group-divider"  style="color:black;">
      <?php 
        $query = "SELECT * FROM `drivers`";
        $res = mysqli_query($con, $query);
        while ($data = mysqli_fetch_assoc($res)) {
      ?>
      <tr>
      <th style="color: black;"><?php echo $data['firstname']; ?></th>
        <th style="color: black;"><?php echo $data['lastname']; ?></th>
        <th style="color: black;"><?php echo $data['phonenumber']; ?></th>
        <td>
          <form action="drivers.php" method="post" style="display:inline;">
            <input type="hidden" name="driversid" value="<?php echo $data['driverid']; ?>" />
            <button type="submit" name="del_driver" class="btn btn-danger btn-sm">Delete</button>
          </form>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  
  </table>
</div>

</div>

  
 </div>
    </div>
    
      <?php require('components/footer.php') ?>
    </div>
  </div>

  <script src="assets/js/core/jquery.min.js"></script>
  <script src="assets/js/core/popper.min.js"></script>
  <script src="assets/js/core/bootstrap.min.js"></script>
  <script src="assets/js/plugins/perfect-scrollbar.jquery.min.js"></script>
  <script src="assets/js/plugins/chartjs.min.js"></script>
  <script src="assets/js/black-dashboard.min.js?v=1.0.0"></script>
</body>
</html>
<?php } else { header('location:login.php'); } ?>
