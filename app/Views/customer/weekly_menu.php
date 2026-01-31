<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weekly Menu - HealthySafar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Weekly Menu</h1>

        <?php if ($message): ?>
            <div class="alert alert-info" role="alert">
                <?= esc($message) ?>
            </div>
        <?php elseif ($subscription): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Subscription: <?= esc($subscription['plan_title']) ?></h5>
                    <p class="card-text">Your weekly delivery schedule and assigned menus.</p>
                </div>
            </div>

            <div class="row">
                <?php foreach ($weeklyMenu as $weekdayNum => $dayData): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 <?= $dayData['has_delivery'] ? 'border-success' : 'border-secondary' ?>">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <?= esc($dayData['weekday']) ?>
                                    <?php if ($dayData['has_delivery']): ?>
                                        <span class="badge bg-success">Delivery Day</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">No Delivery</span>
                                    <?php endif; ?>
                                </h5>

                                <?php if ($dayData['has_delivery']): ?>
                                    <h6 class="card-subtitle mb-2 text-muted">
                                        <?= esc($dayData['menu_name']) ?>
                                    </h6>
                                    <?php if ($dayData['menu_description']): ?>
                                        <p class="card-text small text-muted">
                                            <?= esc($dayData['menu_description']) ?>
                                        </p>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p class="card-text text-muted">No Delivery</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <a href="<?= site_url('customer/orders') ?>" class="btn btn-primary">Back to Orders</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
