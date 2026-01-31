<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Replace Menu - HealthySafar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Replace Menu</h1>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Delivery Date: <?= date('l, d M Y', strtotime($delivery['delivery_date'])) ?></h5>
                <p class="card-text">
                    <strong>Remaining Credits:</strong> <?= $remainingCredits ?> / <?= $total_allowed_replacements ?><br>
                    <strong>Current Menu:</strong> <?= $delivery['menu_name'] ?? 'No menu assigned' ?>
                    <?php if ((int)$delivery['is_locked'] === 1): ?>
                        <br><span class="badge bg-warning">Locked for Preparation</span>
                    <?php endif; ?>
                </p>

                <form method="post">
                    <div class="mb-3">
                        <label for="menu_id" class="form-label">Select Replacement Menu</label>
                        <select class="form-select" id="menu_id" name="menu_id" required>
                            <option value="">Choose a menu...</option>
                            <?php foreach ($availableMenus as $menu): ?>
                                <option value="<?= $menu['id'] ?>" <?= (isset($errors['menu_id']) && $_POST['menu_id'] == $menu['id']) ? 'selected' : '' ?>>
                                    <?= esc($menu['menu_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['menu_id'])): ?>
                            <div class="text-danger mt-1"><?= $errors['menu_id'] ?></div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary">Replace Menu</button>
                    <a href="<?= site_url('customer/orders') ?>" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
