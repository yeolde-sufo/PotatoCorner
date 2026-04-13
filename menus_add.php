<?php
include "db_conn.php";

if (isset($_POST["submit"])) {
   $name = $_POST['name'];
   // Automatically get the current date and time
   date_default_timezone_set('Asia/Manila');
   $dateCreated = date('Y-m-d H:i:s');

   $sql = "INSERT INTO `menus`(`Name`, `DateCreated`) VALUES ('$name','$dateCreated')";

   $result = mysqli_query($conn, $sql);

   if ($result) {
      header("Location: menus.php?msg=New menu created successfully");
   } else {
      echo "Failed: " . mysqli_error($conn);
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <title>Add New Menu</title>
</head>
<body class="bg-light">

   <?php include 'navbar.php'; ?>

   <div class="container">
      <div class="text-center mb-4">
         <h3 class="fw-bold" style="color: #00703C;">Add New Menu</h3>
         <p class="text-muted">Enter the name of your new menu</p>
      </div>

      <div class="container d-flex justify-content-center">
         <div class="card shadow-sm p-4 w-50" style="min-width:300px;">
             <form action="" method="post">
                
                <div class="mb-4">
                   <label class="form-label fw-bold text-success">Menu Name:</label>
                   <input type="text" class="form-control" name="name" placeholder="e.g., Summer Specials" required>
                </div>

                <div class="d-flex justify-content-between">
                   <button type="submit" class="btn btn-pc hover-enlarge px-4" name="submit">Save</button>
                   <a href="menus.php" class="btn btn-danger hover-enlarge px-4">Cancel</a>
                </div>
             </form>
         </div>
      </div>
   </div>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>