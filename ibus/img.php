<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Wooden Crafts List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .product-card {
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 15px;
      background: #fff8f0;
    }
    .product-card img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 8px;
    }
  </style>
</head>
<body class="bg-light">

<div class="container py-4">
  <h2 class="mb-4 text-center">Wooden Crafts Collection</h2>

  <?php
  // Array of 20 wooden craft items
  $products = [
    ["name" => "Wooden Dining Table Set", "image" => "c:\xampp\htdocs\img\4-chair-dining-table-set-500x500.jpg", "description" => "Elegant handcrafted dining table with 4 chairs."],
    ["name" => "Wooden Jewelry Box", "image" => "img/wood2.jpg", "description" => "Polished wooden jewelry organizer with carvings."],
    ["name" => "Wooden Wall Clock", "image" => "img/wood3.jpg", "description" => "Rustic wall clock made of solid oak."],
    ["name" => "Wooden Spoon Set", "image" => "img/wood4.jpg", "description" => "Eco-friendly wooden kitchen utensils."],
    ["name" => "Wooden Cutting Board", "image" => "img/wood5.jpg", "description" => "Durable cutting board from mahogany."],
    ["name" => "Wooden Rocking Chair", "image" => "img/wood6.jpg", "description" => "Classic rocking chair for comfort."],
    ["name" => "Wooden Photo Frame", "image" => "img/wood7.jpg", "description" => "Rustic photo frame perfect for home décor."],
    ["name" => "Wooden Key Holder", "image" => "img/wood8.jpg", "description" => "Wall-mounted key organizer with hooks."],
    ["name" => "Wooden Bookshelf", "image" => "img/wood9.jpg", "description" => "Handmade bookshelf for storage."],
    ["name" => "Wooden Candle Holder", "image" => "img/wood10.jpg", "description" => "Artistic candle holder made of reclaimed wood."],
    ["name" => "Wooden Chess Set", "image" => "img/wood11.jpg", "description" => "Classic handcrafted chess board and pieces."],
    ["name" => "Wooden Serving Tray", "image" => "img/wood12.jpg", "description" => "Decorative serving tray with handles."],
    ["name" => "Wooden Plant Stand", "image" => "img/wood13.jpg", "description" => "Rustic plant stand for indoor greenery."],
    ["name" => "Wooden Tissue Box", "image" => "img/wood14.jpg", "description" => "Decorative tissue holder with carvings."],
    ["name" => "Wooden Bed Frame", "image" => "img/wood15.jpg", "description" => "Solid wood bed frame with headboard."],
    ["name" => "Wooden Coffee Table", "image" => "img/wood16.jpg", "description" => "Handcrafted low wooden coffee table."],
    ["name" => "Wooden Pen Holder", "image" => "img/wood17.jpg", "description" => "Organizer for pens and office tools."],
    ["name" => "Wooden Wine Rack", "image" => "img/wood18.jpg", "description" => "Rustic wine rack with storage slots."],
    ["name" => "Wooden Lamp Base", "image" => "img/wood19.jpg", "description" => "Handmade lamp base with natural polish."],
    ["name" => "Wooden Coasters", "image" => "img/wood20.jpg", "description" => "Set of round wooden drink coasters."]
  ];

  // Loop through products and display
  foreach ($products as $p) {
    echo "
      <div class='product-card'>
        <img src='{$p['image']}' alt='{$p['name']}'>
        <div>
          <h5>{$p['name']}</h5>
          <p class='mb-1'>{$p['description']}</p>
        </div><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Wooden Crafts List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .product-card {
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 15px;
      background: #fff8f0;
    }
    .product-card img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 8px;
    }
  </style>
</head>
<body class="bg-light">

<!-- Header Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">Wooden Crafts</a>
    <div class="d-flex">
      <a href="dashboard.php" class="btn btn-outline-light">⬅ Back to Dashboard</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <h2 class="mb-4 text-center">Wooden Crafts Collection</h2>

  <?php
  // Array of 20 wooden craft items
  $products = [
    ["name" => "Wooden Dining Table Set", "image" => "c:/xampp/htdocs/img/4-chair-dining-table-set-500x500.jpg", "description" => "Elegant handcrafted dining table with 4 chairs."],
    ["name" => "Wooden Jewelry Box", "image" => "img/wood2.jpg", "description" => "Polished wooden jewelry organizer with carvings."],
    ["name" => "Wooden Wall Clock", "image" => "img/wood3.jpg", "description" => "Rustic wall clock made of solid oak."],
    ["name" => "Wooden Spoon Set", "image" => "img/wood4.jpg", "description" => "Eco-friendly wooden kitchen utensils."],
    ["name" => "Wooden Cutting Board", "image" => "img/wood5.jpg", "description" => "Durable cutting board from mahogany."],
    ["name" => "Wooden Rocking Chair", "image" => "img/wood6.jpg", "description" => "Classic rocking chair for comfort."],
    ["name" => "Wooden Photo Frame", "image" => "img/wood7.jpg", "description" => "Rustic photo frame perfect for home décor."],
    ["name" => "Wooden Key Holder", "image" => "img/wood8.jpg", "description" => "Wall-mounted key organizer with hooks."],
    ["name" => "Wooden Bookshelf", "image" => "img/wood9.jpg", "description" => "Handmade bookshelf for storage."],
    ["name" => "Wooden Candle Holder", "image" => "img/wood10.jpg", "description" => "Artistic candle holder made of reclaimed wood."],
    ["name" => "Wooden Chess Set", "image" => "img/wood11.jpg", "description" => "Classic handcrafted chess board and pieces."],
    ["name" => "Wooden Serving Tray", "image" => "img/wood12.jpg", "description" => "Decorative serving tray with handles."],
    ["name" => "Wooden Plant Stand", "image" => "img/wood13.jpg", "description" => "Rustic plant stand for indoor greenery."],
    ["name" => "Wooden Tissue Box", "image" => "img/wood14.jpg", "description" => "Decorative tissue holder with carvings."],
    ["name" => "Wooden Bed Frame", "image" => "img/wood15.jpg", "description" => "Solid wood bed frame with headboard."],
    ["name" => "Wooden Coffee Table", "image" => "img/wood16.jpg", "description" => "Handcrafted low wooden coffee table."],
    ["name" => "Wooden Pen Holder", "image" => "img/wood17.jpg", "description" => "Organizer for pens and office tools."],
    ["name" => "Wooden Wine Rack", "image" => "img/wood18.jpg", "description" => "Rustic wine rack with storage slots."],
    ["name" => "Wooden Lamp Base", "image" => "img/wood19.jpg", "description" => "Handmade lamp base with natural polish."],
    ["name" => "Wooden Coasters", "image" => "img/wood20.jpg", "description" => "Set of round wooden drink coasters."]
  ];

  // Loop through products and display
  foreach ($products as $p) {
    echo "
      <div class='product-card'>
        <img src='{$p['image']}' alt='{$p['name']}'>
        <div>
          <h5>{$p['name']}</h5>
          <p class='mb-1'>{$p['description']}</p>
        </div>
      </div>
    ";
  }
  ?>
</div>

</body>
</html>

      </div>
    ";
  }
  ?>
</div>

</body>
</html>
