<?php
$items = [
  ['name' => 'Cyclops Visor',      'category' => 'X-Men', 'price' => 1299.00, 'stock' => 15, 'image' => 'images/cyclopsvisor.jpg'],
  ['name' => 'Doctor Doom Mask',   'category' => 'Doom', 'price' => 2499.50, 'stock' => 4,  'image' => 'images/DoomMask.jpg'],
  ['name' => 'Human Torch Figure',       'category' => 'Fantastic Four',     'price' => 899.00,  'stock' => 0,  'image' => 'images/humantorch.jpg'],
  ['name' => 'Captain America Shield & Mjolnir', 'category' => 'Avengers',        'price' => 450.00,  'stock' => 32, 'image' => 'images/Shield-Mjolnir.jpg'],
  ['name' => 'Spiderman Costume',              'category' => 'The GOAT',      'price' => 650.00,  'stock' => 5,  'image' => 'images/Spideycostume.jpg'],
  ['name' => 'Wolverine Claws',             'category' => 'X-Men',        'price' => 799.75,  'stock' => 8,  'image' => 'images/wolverineclaws.jpg'],
];
function formatPrice(float $amount): string {
  return '₱' . number_format($amount, 2);
}

function getTotalInventoryValue(array $items): float {
  $total = 0;
  foreach ($items as $item) {
    $total += $item['price'] * $item['stock'];
  }
  return $total;
}
require 'header.php';
?>
<div class="container mt-4">
  <div class="alert alert-secondary mb-0">
    <strong>Total Inventory Value:</strong> <?= formatPrice(getTotalInventoryValue($items)) ?>
  </div>
</div>
<section class="container d-flex flex-wrap justify-content-center gap-4 mt-4">
<?php foreach ($items as $item): ?>
  <?php
    if ($item['stock'] === 0) {
      $badgeText  = 'Out of Stock';
      $badgeClass = 'bg-danger';
    } elseif ($item['stock'] <= 5) {
      $badgeText  = 'Low Stock';
      $badgeClass = 'bg-warning text-dark';
    } else {
      $badgeText  = 'In Stock';
      $badgeClass = 'bg-success';
    }
  ?>
  <div class="card" style="width: 18rem;">
    <img src="<?= htmlspecialchars($item['image']) ?>" class="card-img-top card-img-fixed" alt="<?= htmlspecialchars($item['name']) ?>">
    <div class="card-body">
      <h5 class="card-title"><?= htmlspecialchars($item['name']) ?></h5>
      <p class="card-text text-secondary mb-1"><?= htmlspecialchars($item['category']) ?></p>
      <p class="card-text fw-bold"><?= formatPrice($item['price']) ?></p>
      <span class="badge <?= $badgeClass ?> mb-2"><?= $badgeText ?></span>
      <p class="card-text small">Stock left: <?= $item['stock'] ?></p>
      <a href="#" class="btn btn-primary <?= $item['stock'] === 0 ? 'disabled' : '' ?>">Add to cart</a>
    </div>
  </div>
<?php endforeach; ?>
</section>
<?php require 'footer.php'; ?>