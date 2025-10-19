<?php
// Same product list (ideally load from DB later)
$products = [
  1 => ["name" => "Wooden Dining Table Set", "image" => "img/wood1.jpg", "description" => "Elegant handcrafted dining table with 4 chairs. Strong mahogany wood, polished finish, and durable design."],
  2 => ["name" => "Wooden Jewelry Box", "image" => "img/wood2.jpg", "description" => "Polished wooden jewelry organizer with carvings. Keeps your precious accessories safe."],
  // ... continue the same for all products
];

// Get product ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = $products[$id] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  products = [
    [<?php
// Product list (ideally load from DB later)
$products = [
  1 => [
      "name" => "Wooden Dining Table Set",
      "image" => "img/wood1.jpg",
      "description" => "Elegant handcrafted dining table with 4 chairs. Strong mahogany wood, polished finish, and durable design."
  ],
  2 => [
      "name" => "Wooden Jewelry Box",
      "image" => "img/wood2.jpg",
      "description" => "Polished wooden jewelry organizer with carvings. Keeps your precious accessories safe."
  ],
  3 => [
      "name" => "Rustic Serving Tray",
      "image" => "img/table3.jpeg",
      "description" => "Serving tray made from reclaimed wood."
  ],
  4 => [
      "name" => "Mini Wooden Lamp",
      "image" => "img/table5.jpg",
      "description" => "Small bedside lamp with wooden base."
  ]
  // 👉 Add the rest of your products here...
];

// Get product ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = $products[$id] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $product ? $product['name'] : "Product Not Found"; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <?php if ($product): ?>
    <div class="card p-4">
      <img src="<?php echo $product['image']; ?>" 
           class="mb-3 img-fluid rounded" 
           style="max-width:400px">
      <h2><?php echo $product['name']; ?></h2>
      <p><?php echo $product['description']; ?></p>
      <a href="index.php" class="btn btn-secondary">⬅ Back to List</a>
    </div>
  <?php else: ?>
    <div class="alert alert-danger">Product not found!</div>
    <a href="index.php" class="btn btn-secondary">⬅ Back to List</a>
  <?php endif; ?>
</div>

</body>
</html>


  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $product ? $product['name'] : "Product Not Found"; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <?php if ($product): ?>
    <div class="card p-4">
      <img src="<?php echo $product['img/table3.jpeg']; ?>" class="mb-3 img-fluid rounded" style="max-width:400px">
      <h2><?php echo $product['name']; ?></h2>
      <p><?php echo $product['description']; ?></p>
      <a href="index.php" class="btn btn-secondary">⬅ Back to List</a>
    </div>
  <?php else: ?>
    <div class="alert alert-danger">Product not found!</div>
    <a href="index.php" class="btn btn-secondary">⬅ Back to List</a>
  <?php endif; ?>
</div>

</body>
</html>
