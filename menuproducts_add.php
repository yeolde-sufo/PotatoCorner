<?php
include "db_conn.php";

if (isset($_POST["submit"])) {
   $menuID = intval($_POST['menuID']);
   $productID = intval($_POST['productID']);

   $sql = "INSERT INTO `menuproducts`(`menuID`, `productID`) VALUES ('$menuID','$productID')";
   $result = mysqli_query($conn, $sql);

   if ($result) {
      header("Location: menuproducts.php?msg=Product assigned to menu successfully");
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
   <title>Assign Product</title>
</head>
<body class="bg-light">

   <?php include 'navbar.php'; ?>

   <div class="container">
      <div class="text-center mb-4">
         <h3 class="fw-bold" style="color: #00703C;">Assign Product to Menu</h3>
         <p class="text-muted">Select a menu and the product you want to add to it.</p>
      </div>

      <div class="container d-flex justify-content-center">
         <div class="card shadow-sm p-4 w-50" style="min-width:300px;">
             <form action="" method="post">
                
                <div class="mb-4">
                   <label class="form-label fw-bold text-success">Select Menu:</label>
                   <select class="form-select" name="menuID" required>
                       <option value="" disabled selected>Choose a menu...</option>
                       <?php
                       $menus = mysqli_query($conn, "SELECT ID, Name FROM menus");
                       while ($m = mysqli_fetch_assoc($menus)) {
                           echo "<option value='" . $m['ID'] . "'>" . htmlspecialchars($m['Name']) . "</option>";
                       }
                       ?>
                   </select>
                </div>

                <div class="mb-4">
                   <label class="form-label fw-bold text-success">Select Product:</label>
                   <select class="form-select" name="productID" required>
                       <option value="" disabled selected>Choose a product...</option>
                       <?php
                       $products = mysqli_query($conn, "SELECT ID, name FROM products");
                       while ($p = mysqli_fetch_assoc($products)) {
                           echo "<option value='" . $p['ID'] . "'>" . htmlspecialchars($p['name']) . "</option>";
                       }
                       ?>
                   </select>
                </div>

                <div class="d-flex justify-content-between">
                   <button type="submit" class="btn btn-pc hover-enlarge px-4" name="submit">Link Them</button>
                   <a href="menuproducts.php" class="btn btn-danger hover-enlarge px-4">Cancel</a>
                </div>
             </form>
         </div>
      </div>
   </div>
</body>
</html>