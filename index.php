<?php
// index.php - ReworkedByDitz (UTS Promnet)
// Products defined as associative array
$products = [
  ["id"=>"j1","name"=>"Reworked CN - Mychemical Romance","type"=>"Jacket","price"=>350000,"img"=>"img/jacket1.jpg"],
  ["id"=>"j2","name"=>"Reworked Hoodie - Danger Eyes","type"=>"Jacket","price"=>420000,"img"=>"img/jacket2.jpg"],
  ["id"=>"j3","name"=>"Reworked Hoodie - GreenQuid","type"=>"Jacket","price"=>480000,"img"=>"img/jacket3.jpg"],
  ["id"=>"t1","name"=>"Reworked Tee - Redtones","type"=>"T-Shirt","price"=>150000,"img"=>"img/shirt1.jpg"],
  ["id"=>"t2","name"=>"Reworked Shirt - Chromatic","type"=>"T-Shirt","price"=>170000,"img"=>"img/shirt2.jpg"],
  ["id"=>"t3","name"=>"Reworked T-shirt - Sageeed","type"=>"T-Shirt","price"=>160000,"img"=>"img/shirt3.jpg"]
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ReworkedByDitz — Store</title>

  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Your CSS -->
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">ReworkedByDitz</a>
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#store">Store</a></li>
          <li class="nav-item"><a class="nav-link" href="#cart">Keranjang</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- HERO -->
<section class="hero d-flex align-items-center justify-content-center text-center">
  <div class="container py-5">
    <h1 class="display-5 fw-bold">ReworkedByDitz</h1>
    <p class="lead mb-4">One-of-a-kind reworked jackets & tees — dark streetwear aesthetic.</p>
    <div class="d-flex justify-content-center gap-3">
      <a href="#jackets" class="btn btn-outline-light">Jaket</a>
      <a href="#shirts" class="btn btn-outline-light">T-Shirt</a>
    </div>
  </div>
</section>

<!-- STORE / PRODUCTS -->
<section id="store" class="py-5">
  <div class="container">

    <!-- JACKET SECTION -->
    <h3 id="jackets" class="text-light text-center mb-3">Jacket</h3>
    <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
      <?php foreach($products as $p): if($p['type']=="Jacket"): ?>
        <div class="col">
          <div class="card product-card h-100">
            <img src="<?php echo $p['img']; ?>" class="card-img-top product-img" alt="<?php echo htmlspecialchars($p['name']); ?>">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?php echo htmlspecialchars($p['name']); ?></h5>
              <p class="card-text text-muted mb-2"><?php echo htmlspecialchars($p['type']); ?></p>
              <div class="mt-auto d-flex justify-content-between align-items-center">
                <strong class="price">Rp <?php echo number_format($p['price'],0,',','.'); ?></strong>
                <button class="btn btn-light btn-sm add-btn" 
                        data-id="<?php echo $p['id']; ?>" 
                        data-name="<?php echo htmlspecialchars($p['name']); ?>" 
                        data-price="<?php echo $p['price']; ?>" 
                        data-img="<?php echo $p['img']; ?>">
                   Tambah ke keranjang
                </button>
              </div>
            </div>
          </div>
        </div>
      <?php endif; endforeach; ?>
    </div>

    <!-- T-SHIRT SECTION -->
    <h3 id="shirts" class="text-light text-center mb-3">T-Shirt</h3>
    <div class="row row-cols-1 row-cols-md-3 g-4">
      <?php foreach($products as $p): if($p['type']=="T-Shirt"): ?>
        <div class="col">
          <div class="card product-card h-100">
            <img src="<?php echo $p['img']; ?>" class="card-img-top product-img" alt="<?php echo htmlspecialchars($p['name']); ?>">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?php echo htmlspecialchars($p['name']); ?></h5>
              <p class="card-text text-muted mb-2"><?php echo htmlspecialchars($p['type']); ?></p>
              <div class="mt-auto d-flex justify-content-between align-items-center">
                <strong class="price">Rp <?php echo number_format($p['price'],0,',','.'); ?></strong>
                <button class="btn btn-light btn-sm add-btn" 
                        data-id="<?php echo $p['id']; ?>" 
                        data-name="<?php echo htmlspecialchars($p['name']); ?>" 
                        data-price="<?php echo $p['price']; ?>" 
                        data-img="<?php echo $p['img']; ?>">
                   Tambah ke keranjang
                </button>
              </div>
            </div>
          </div>
        </div>
      <?php endif; endforeach; ?>
    </div>
  </div>
</section>


  <!-- CART SECTION -->
  <section id="cart" class="py-5">
    <div class="container">
      <h2 class="section-title mb-3">Keranjang</h2>
      <div id="cartList" class="mb-3">
        <!-- JS akan mengisi keranjang di sini -->
        <div class="text-muted">Belum ada produk di keranjang.</div>
      </div>

      <div class="d-flex justify-content-between align-items-center">
        <div id="cartTotal" class="fw-bold">Total: Rp 0</div>
        <div>
          <button id="clearCart" class="btn btn-outline-light btn-sm">Kosongkan Keranjang</button>
          <button id="checkoutBtn" class="btn btn-primary btn-sm">Checkout</button>
        </div>
      </div>
    </div>
  </section>

  <!-- ABOUT / FOOTER -->
  <footer id="about" class="py-5">
    <div class="container text-center text-muted">
      <p>ReworkedByDitz — Anandita Syahrani Putri</p>
      <p>&copy; <?php echo date('Y'); ?> ReworkedByDitz</p>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
