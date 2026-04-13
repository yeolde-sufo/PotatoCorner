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
  <title>Manage Menus</title>
</head>
<body class="bg-light">

  <?php include 'navbar.php'; ?>

  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold" style="color: #00703C;">Manage Menus</h3>
        <a href="menus_add.php" class="btn btn-pc shadow-sm hover-enlarge">Add New Menu</a>
    </div>

    <div class="card shadow-sm">
      <div class="card-body p-0">
        <table class="table table-hover text-center mb-0">
          <thead class="bg-pc-green text-pc-yellow">
            <tr>
              <th scope="col">ID</th>
              <th scope="col">Menu Name</th>
              <th scope="col">Date Created</th>
              <th scope="col">Date Updated</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT * FROM `menus`";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
              <tr>
                <td class="align-middle"><?php echo $row["ID"] ?></td>
                <td class="align-middle fw-bold"><?php echo $row["Name"] ?></td>
                <td class="align-middle"><?php echo $row["DateCreated"] ?></td>
                <td class="align-middle"><?php echo $row["DateUpdated"] ?></td>
                <td class="align-middle">
                  <a href="menus_edit.php?id=<?php echo $row["ID"] ?>" class="link-dark hover-enlarge me-3"><i class="fa-solid fa-pen-to-square fs-5 text-primary"></i></a>
                  <a href="menus_delete.php?id=<?php echo $row["ID"] ?>" class="link-dark hover-enlarge"><i class="fa-solid fa-trash fs-5 text-danger"></i></a>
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