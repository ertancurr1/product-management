<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="/product-management/public/../css/style.css">
</head>
<body>
    <header>
        <h1>Product Add</h1>
        <div class="header-actions">
            <button type="submit" form="product_form" class="btn btn-primary">Save</button>
            <a href="/product-management/public/" id="cancel-btn" class="btn btn-secondary">Cancel</a>
        </div>
    </header>

    <main>
        <?php if (!empty($errors)): ?>
            <div class="error-messages">
                <?php foreach ($errors as $error): ?>
                    <p class="error"><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form id="product_form" action="/product-management/public/add-product" method="POST">
            <div class="form-group">
                <label for="sku">SKU</label>
                <input type="text" 
                       id="sku" 
                       name="sku" 
                       value="<?= htmlspecialchars($_POST['sku'] ?? '') ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="price">Price ($)</label>
                <input type="number" 
                       id="price" 
                       name="price" 
                       step="0.01" 
                       min="0.01"
                       value="<?= htmlspecialchars($_POST['price'] ?? '') ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="productType">Type Switcher</label>
                <select id="productType" name="productType" required>
                    <option value="">Select Type</option>
                    <option value="DVD" <?= (($_POST['productType'] ?? '') === 'DVD') ? 'selected' : '' ?>>DVD</option>
                    <option value="Book" <?= (($_POST['productType'] ?? '') === 'Book') ? 'selected' : '' ?>>Book</option>
                    <option value="Furniture" <?= (($_POST['productType'] ?? '') === 'Furniture') ? 'selected' : '' ?>>Furniture</option>
                </select>
            </div>

            <!-- DVD Fields -->
            <div id="DVD" class="type-fields" style="display: none;">
                <div class="form-group">
                    <label for="size">Size (MB)</label>
                    <input type="number" 
                           id="size" 
                           name="size" 
                           min="1"
                           value="<?= htmlspecialchars($_POST['size'] ?? '') ?>">
                </div>
                <p class="description">Please provide size in MB.</p>
            </div>

            <!-- Book Fields -->
            <div id="Book" class="type-fields" style="display: none;">
                <div class="form-group">
                    <label for="weight">Weight (KG)</label>
                    <input type="number" 
                           id="weight" 
                           name="weight" 
                           step="0.01" 
                           min="0.01"
                           value="<?= htmlspecialchars($_POST['weight'] ?? '') ?>">
                </div>
                <p class="description">Please provide weight in KG.</p>
            </div>

            <!-- Furniture Fields -->
            <div id="Furniture" class="type-fields" style="display: none;">
                <div class="form-group">
                    <label for="height">Height (CM)</label>
                    <input type="number" 
                           id="height" 
                           name="height" 
                           min="1"
                           value="<?= htmlspecialchars($_POST['height'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="width">Width (CM)</label>
                    <input type="number" 
                           id="width" 
                           name="width" 
                           min="1"
                           value="<?= htmlspecialchars($_POST['width'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="length">Length (CM)</label>
                    <input type="number" 
                           id="length" 
                           name="length" 
                           min="1"
                           value="<?= htmlspecialchars($_POST['length'] ?? '') ?>">
                </div>
                <p class="description">Please provide dimensions in HxWxL format.</p>
            </div>
        </form>
    </main>

    <footer>
        <p>Product Management System &copy; <?= date('Y') ?></p>
    </footer>

    <script src="/product-management/public/../js/script.js"></script>
</body>
</html>