<?php
include "db_conn.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <title>Manage Products</title>
</head>
<body class="bg-light">

  <?php include 'navbar.php'; ?>

  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold" style="color: #00703C;">Manage Products</h3>
        <a href="add-new.php" class="btn btn-pc shadow-sm hover-enlarge">Add New Product</a>
    </div>

    <div class="card shadow-sm">
      <div class="card-body p-0">
        <table class="table table-hover text-center mb-0">
          <thead class="bg-pc-green text-pc-yellow">
            <tr>
              <th scope="col">ID</th>
              <th scope="col">Name</th>
              <th scope="col">Price</th>
              <th scope="col">Image Path</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT * FROM `products`";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
              <tr>
                <td class="align-middle"><?php echo $row["ID"] ?></td>
                <td class="align-middle fw-bold"><?php echo $row["name"] ?></td>
                <td class="align-middle">₱<?php echo $row["price"] ?></td>
                <td class="align-middle"><?php echo $row["imagePath"] ?></td>
                <td class="align-middle">
                  <a href="edit.php?id=<?php echo $row["ID"] ?>" class="link-dark hover-enlarge me-3"><i class="fa-solid fa-pen-to-square fs-5 text-primary"></i></a>
                  <a href="delete.php?id=<?php echo $row["ID"] ?>" class="link-dark hover-enlarge"><i class="fa-solid fa-trash fs-5 text-danger"></i></a>
                </td>
              </tr>
            <?php
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>