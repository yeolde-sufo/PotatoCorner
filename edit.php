<?php
include "db_conn.php";
$id = $_GET["id"]; // The original ID from the URL

if (isset($_POST["submit"])) {
  // Use mysqli_real_escape_string to protect against special characters
  $new_id = mysqli_real_escape_string($conn, $_POST['new_id']);
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $price = mysqli_real_escape_string($conn, $_POST['price']);
  $imagePath = mysqli_real_escape_string($conn, $_POST['imagePath']);

  // Update the ID to $new_id, but find the row using the old $id
  $sql = "UPDATE `products` SET `ID`='$new_id', `name`='$name', `price`='$price', `imagePath`='$imagePath' WHERE ID = $id";

  $result = mysqli_query($conn, $sql);

  if ($result) {
    header("Location: index.php?msg=Product updated successfully");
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
  <title>Edit Product</title>
</head>
<body class="bg-light">

  <?php include 'navbar.php'; ?>

  <div class="container">
    <div class="text-center mb-4">
      <h3 class="fw-bold" style="color: #00703C;">Edit Product</h3>
      <p class="text-muted">Update your product information</p>
    </div>

    <?php
    $sql = "SELECT * FROM `products` WHERE ID = $id LIMIT 1";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    ?>

    <div class="container d-flex justify-content-center">
      <div class="card shadow-sm p-4 w-50" style="min-width:300px;">
          <form action="" method="post">
            
            <div class="mb-3">
              <label class="form-label fw-bold text-success">Product ID:</label>
              <input type="number" class="form-control" name="new_id" value="<?php echo htmlspecialchars($row['ID']) ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold text-success">Product Name:</label>
              <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($row['name']) ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold text-success">Price:</label>
              <input type="number" step="0.01" class="form-control" name="price" value="<?php echo htmlspecialchars($row['price']) ?>" required>
            </div>

            <div class="mb-4">
              <label class="form-label fw-bold text-success">Image Path:</label>
              <input type="text" class="form-control" name="imagePath" value="<?php echo htmlspecialchars($row['imagePath']) ?>">
            </div>

            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-pc hover-enlarge px-4" name="submit">Update</button>
              <a href="index.php" class="btn btn-danger hover-enlarge px-4">Cancel</a>
            </div>
          </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>