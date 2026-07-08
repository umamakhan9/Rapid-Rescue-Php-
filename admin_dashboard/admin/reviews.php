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
      <center><h1 style="font-family:Ariel;margin:20px">REVIEWS</h1></center>


  <div class="container">
  <div class="table-responsive">
  <div class="table-responsive">
   <table class="table table-striped table-hover table-bordered align-middle ">
     <thead class="">
       <tr>
         <th  style="color:black;">NAME</th>
         <th  style="color:black;">EMAIL</th>
         <th  style="color:black;">SUBJECT</th>
         <th  style="color:black;">MESSAGE</th>

       </tr>
     </thead>
     <tbody class="table-group-divider"  style="color:black;">
       <?php 
        $con = mysqli_connect('localhost','root','','techwiz');
         $query = "SELECT * FROM `reviews`";
         $res = mysqli_query($con, $query);
         while ($data = mysqli_fetch_assoc($res)) {
       ?>
       <tr>
       <th style="color: black;"><?php echo $data['name']; ?></th>
         <th style="color: black;"><?php echo $data['email']; ?></th>
         <th style="color: black;"><?php echo $data['subject']; ?></th>
         <th style="color: black;"><?php echo $data['message']; ?></th>

         <td>
         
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

  <!-- JS Scripts -->
  <script src="assets/js/core/jquery.min.js"></script>
  <script src="assets/js/core/popper.min.js"></script>
  <script src="assets/js/core/bootstrap.min.js"></script>
  <script src="assets/js/plugins/perfect-scrollbar.jquery.min.js"></script>
  <script src="assets/js/plugins/chartjs.min.js"></script>
  <script src="assets/js/black-dashboard.min.js?v=1.0.0"></script>
</body>
</html>
<?php } else { header('location:login.php'); } ?>
