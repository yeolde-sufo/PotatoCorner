<?php
include "db_conn.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Homepage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Changed to contain so the full image always fits without zooming or cropping */
        .product-img { 
            height: 250px; 
            object-fit: contain; 
            padding: 15px;
        }
        .menu-card { cursor: pointer; border: 2px solid transparent; }
    </style>
</head>
<body class="bg-light">
    
    <?php include 'navbar.php'; ?>

    <div class="container">
        
        <?php
        if (isset($_GET['menu_id'])) {
            $menu_id = intval($_GET['menu_id']);

            $menu_query = "SELECT Name FROM menus WHERE ID = $menu_id LIMIT 1";
            $menu_result = mysqli_query($conn, $menu_query);
            $menu_name = "Menu Products";
            if ($row = mysqli_fetch_assoc($menu_result)) {
                $menu_name = $row['Name'];
            }

            echo '<div class="d-flex justify-content-between align-items-center mb-4">';
            echo '  <h3 class="fw-bold" style="color: #00703C;">' . htmlspecialchars($menu_name) . '</h3>';
            echo '  <a href="homepage.php" class="btn btn-danger hover-enlarge px-4 fw-bold">Back to Menus</a>';
            echo '</div>';

            echo '<div class="row">';
            
            $sql = "SELECT p.name, p.price, p.imagePath 
                    FROM products p
                    JOIN menuproducts mp ON p.ID = mp.productID
                    WHERE mp.menuID = $menu_id";
            
            $result = mysqli_query($conn, $sql);

            if ($result && mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $imgSrc = !empty($row["imagePath"]) ? $row["imagePath"] : "https://via.placeholder.com/300x200?text=No+Image";
                    
                    // Keeps 2 per row (col-6)
                    echo '<div class="col-6 mb-4">';
                    // Added mx-auto and max-width to stop the card from becoming a giant box
                    echo '  <div class="card h-100 shadow-sm card-hover mx-auto" style="max-width: 450px; width: 100%;">';
                    echo '    <img src="' . htmlspecialchars($imgSrc) . '" class="card-img-top product-img bg-white" alt="Product Image">';
                    echo '    <div class="card-body text-center border-top">';
                    echo '      <h5 class="card-title text-capitalize fw-bold text-success">' . htmlspecialchars($row["name"]) . '</h5>';
                    echo '      <p class="card-text fw-bold fs-5">₱' . htmlspecialchars($row["price"]) . '</p>';
                    echo '    </div>';
                    echo '  </div>';
                    echo '</div>';
                }
            } else {
                echo "<div class='col-12'><p class='text-center fs-5 mt-4'>No products have been added to this menu yet.</p></div>";
            }
            echo '</div>';

        } else {
            echo '<div class="d-flex justify-content-between align-items-center mb-4">';
            echo '  <h3 class="fw-bold" style="color: #00703C;">Select a Menu</h3>';
            echo '  <a href="menuproducts.php" class="btn btn-pc hover-enlarge fw-bold">Manage Menu Connections</a>';
            echo '</div>';

            echo '<div class="row">';
            $sql = "SELECT ID, Name FROM menus";
            $result = mysqli_query($conn, $sql);

            if ($result && mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    //2 per row
                    echo '<div class="col-6 mb-4">';
                    echo '  <a href="homepage.php?menu_id=' . $row['ID'] . '" class="text-decoration-none">';
                    // size si pic isnt oversized
                    echo '    <div class="card h-100 shadow-sm card-hover menu-card p-5 text-center bg-white mx-auto" style="max-width: 450px; width: 100%;">';
                    echo '      <h3 class="fw-bold m-0" style="color: #00703C;">' . htmlspecialchars($row["Name"]) . '</h3>';
                    echo '      <p class="text-muted mt-2 mb-0">Click to view items</p>';
                    echo '    </div>';
                    echo '  </a>';
                    echo '</div>';
                }
            } else {
                echo "<div class='col-12'><p class='text-center'>No menus available. Please add a menu first.</p></div>";
            }
            echo '</div>';
        }
        ?>

    </div>
</body>
</html>