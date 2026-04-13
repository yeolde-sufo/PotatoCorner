<?php
include "db_conn.php";

if (isset($_POST["submit"])) {
   $name = $_POST['name'];
   $price = $_POST['price'];
   $imagePath = $_POST['imagePath'];

   $sql = "INSERT INTO `products`(`name`, `price`, `imagePath`) VALUES ('$name','$price','$imagePath')";

   $result = mysqli_query($conn, $sql);

   if ($result) {
      header("Location: index.php?msg=New product created successfully");
   } else {
      echo "Failed: " . mysqli_error($conn);
   }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
   <title>PHP CRUD Application</title>
</head>

<body>
   <nav class="navbar navbar-light fs-3 mb-5 px-4" style="background-color: #00ff5573;">
    <a href="homepage.php" class="btn btn-dark">Home</a>
    <span class="mx-auto" style="padding-right: 70px;">Restaurant Products</span>
  </nav>
   </nav>

   <div class="container">
      <div class="text-center mb-4">
         <h3>Add New Product</h3>
         <p class="text-muted">Complete the form below to add a new product</p>
      </div>

      <div class="container d-flex justify-content-center">
         <form action="" method="post" style="width:50vw; min-width:300px;">
            
            <div class="mb-3">
               <label class="form-label">Product Name:</label>
               <input type="text" class="form-control" name="name" placeholder="Burger">
            </div>

            <div class="mb-3">
               <label class="form-label">Price:</label>
               <input type="number" step="0.01" class="form-control" name="price" placeholder="9.99">
            </div>

            <div class="mb-3">
               <label class="form-label">Image Path:</label>
               <input type="text" class="form-control" name="imagePath" placeholder="images/burger.jpg">
            </div>

            <div>
               <button type="submit" class="btn btn-success" name="submit">Save</button>
               <a href="index.php" class="btn btn-danger">Cancel</a>
            </div>
         </form>
      </div>
   </div>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>