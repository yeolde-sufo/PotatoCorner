<?php
include "db_conn.php";
$id = $_GET["id"]; // The original ID from the URL

if (isset($_POST["submit"])) {
  $new_id = mysqli_real_escape_string($conn, $_POST['new_id']);
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $dateUpdated = date('Y-m-d H:i:s');

  // Update the ID to $new_id, but find the row using the old $id
  $sql = "UPDATE `menus` SET `ID`='$new_id', `Name`='$name', `DateUpdated`='$dateUpdated' WHERE ID = $id";

  $result = mysqli_query($conn, $sql);

  if ($result) {
    header("Location: menus.php?msg=Menu updated successfully");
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
  <title>Edit Menu</title>
</head>
<body class="bg-light">

  <?php include 'navbar.php'; ?>

  <div class="container">
    <div class="text-center mb-4">
      <h3 class="fw-bold" style="color: #00703C;">Edit Menu</h3>
      <p class="text-muted">Update your menu information</p>
    </div>

    <?php
    $sql = "SELECT * FROM `menus` WHERE ID = $id LIMIT 1";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    ?>

    <div class="container d-flex justify-content-center">
      <div class="card shadow-sm p-4 w-50" style="min-width:300px;">
          <form action="" method="post">
            
            <div class="mb-3">
              <label class="form-label fw-bold text-success">Menu ID:</label>
              <input type="number" class="form-control" name="new_id" value="<?php echo htmlspecialchars($row['ID']) ?>" required>
            </div>

            <div class="mb-4">
              <label class="form-label fw-bold text-success">Menu Name:</label>
              <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($row['Name']) ?>" required>
            </div>

            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-pc hover-enlarge px-4" name="submit">Update</button>
              <a href="menus.php" class="btn btn-danger hover-enlarge px-4">Cancel</a>
            </div>
          </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>