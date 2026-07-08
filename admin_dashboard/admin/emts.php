<?php 
session_start();
if(isset($_SESSION['id'])) {
  $id = $_SESSION['id'];
  if(isset($_GET['logout'])) {
    session_destroy();
    header('location:login.php');
  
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
  
</head>

<body>
  <div class="wrapper">
    <?php require('components/sidebar.php') ?>
    <div class="main-panel">
      <?php require('components/navbar.php') ?>
      <div class="content">
      <center><h1 style="font-family:Ariel;margin:20px">EMERGENCY MEDICAL TECHNICIANS</h1></center>

    <div class="row">
      <!-- Card 1 -->
       <?php 
  $con = mysqli_connect('localhost','root','','techwiz');
  $query ="SELECT * FROM `emts`";
  $res =mysqli_query($con,$query);
        while($data = mysqli_fetch_assoc($res)){
       ?>
      
      <div class="col-sm-12 col-md-6 col-lg-4 mb-4">
        <div class="card" style="color:black;">
          <div class="card-body">
            <h5 class="card-title" style="color:black;"><?php echo $data['firstname'] ?></h5>
            <h5 class="card-title" style="color:black;"><?php echo $data['lastname'] ?></h5>

            <h6 class="card-title" style="color:black;"><?php echo $data['certification'] ?>
            </h6>
            <p class="card-text" style="color:black;"><?php echo $data['email'] ?></p>
            <p class="card-text" style="color:black;"><?php echo $data['phonenumber'] ?></p>          
          </div>
        </div>
      </div>
      <?php   }?>
        </div>
      </div>
     
      <?php require('components/footer.php') ?>
    </div>
  </div>

  <!-- JS Scripts -->
  <script src="assets/js/core/jquery.min.js"></script>
  <script src="assets/js/core/popper.min.js"></script>
  <script src="assets/js/core/bootstrap.min.js"></script>
  <script src="assets/js/plugins/perfect-scrollbar.jquery.min.js"></script>
  <script src="assets/js/plugins/chartjs.min.js"></script>
  <script src="assets/js/black-dashboard.min.js?v=1.0.0"></script>
</body>
</html>
<?php }else { header('location:login.php'); } ?>
