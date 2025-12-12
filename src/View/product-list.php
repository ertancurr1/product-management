<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <link rel="stylesheet" href="/product-management/public/../css/style.css">
</head>
<body>
    <header>
        <h1>Product List</h1>
        <div class="header-actions">
            <a href="/product-management/public/add-product" id="add-product-btn" class="btn btn-primary">ADD</a>
            <button type="button" id="delete-product-btn" class="btn btn-danger">MASS DELETE</button>
        </div>
    </header>

    <main>
        <form id="delete-form" action="/product-management/public/delete" method="POST">
            <div id="product-list" class="product-grid">
                <?php if (empty($products)): ?>
                    <p class="no-products">No products found. Add some!</p>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <div class="product-card">
                            <input type="checkbox" 
                                   class="delete-checkbox" 
                                   name="ids[]" 
                                   value="<?= htmlspecialchars($product->getId()) ?>">
                            <p class="sku"><?= htmlspecialchars($product->getSku()) ?></p>
                            <p class="name"><?= htmlspecialchars($product->getName()) ?></p>
                            <p class="price"><?= htmlspecialchars($product->getFormattedPrice()) ?></p>
                            <p class="attribute"><?= htmlspecialchars($product->getSpecificAttribute()) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </form>
    </main>

    <footer>
        <p>Product Management System &copy; <?= date('Y') ?></p>
    </footer>

    <script src="/product-management/public/../js/script.js"></script>
</body>
</html>