<style>
  /* Potato Corner Color Scheme */
  :root {
    --pc-green: #00703C; 
    --pc-yellow: #FFD100; 
  }
  
  .bg-pc-green { background-color: var(--pc-green) !important; }
  .text-pc-yellow { color: var(--pc-yellow) !important; }
  
  /* Navbar Link Hover Effect */
  .hover-enlarge { 
    transition: transform 0.2s ease-in-out; 
    display: inline-block; 
  }
  .hover-enlarge:hover { 
    transform: scale(1.1); 
    color: #FFF !important;
  }
  
  /* Product Card Hover Effect */
  .card-hover { 
    transition: transform 0.3s ease, box-shadow 0.3s ease; 
  }
  .card-hover:hover { 
    transform: scale(1.05); 
    box-shadow: 0 10px 20px rgba(0,112,60,0.2) !important; 
    border: 2px solid var(--pc-green);
  }
  
  /* Custom Buttons */
  .btn-pc { 
    background-color: var(--pc-yellow); 
    color: var(--pc-green); 
    font-weight: bold; 
    border: none;
    transition: transform 0.2s; 
  }
  .btn-pc:hover { 
    transform: scale(1.05); 
    background-color: #ffe066; 
    color: var(--pc-green); 
  }
</style>

<nav class="navbar navbar-expand-lg bg-pc-green shadow-sm mb-5 px-4">
  <div class="container-fluid">
    <span class="navbar-brand text-pc-yellow fw-bold fs-3">Restaurant System</span>
    <div class="d-flex">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 flex-row gap-4">
        <li class="nav-item">
          <a class="nav-link text-white hover-enlarge fw-bold fs-5" href="homepage.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white hover-enlarge fw-bold fs-5" href="index.php">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white hover-enlarge fw-bold fs-5" href="menus.php">Menus</a>
        </li>
      </ul>
    </div>
  </div>
</nav>