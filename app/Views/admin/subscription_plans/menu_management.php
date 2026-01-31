<?= $this->extend('admin/layout/master') ?>
<?= $this->section('content') ?>

<?php
$plan = $plan ?? [];
$menus = $menus ?? [];
?>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Menu Management</h4>
            <small class="text-muted">Subscription Plan: <?= esc($plan['title']) ?></small>
        </div>
        <a href="<?= site_url('admin/subscription-plans') ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Back to Plans
        </a>
    </div>

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->has('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                <?php foreach (session('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>



    <!-- Add Menu Form -->
    <div class="card shadow-sm mb-4" id="add-menu-form">
        <div class="card-header">
            <h5 class="mb-0">Add New Menu</h5>
        </div>
        <div class="card-body">
            <form action="<?= site_url('admin/subscription-plans/' . $plan['id'] . '/menus/save') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="menu_name" class="form-label">Menu Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="menu_name" name="menu_name" required>
                    </div>
                    <div class="col-md-6">
                        <label for="weekday" class="form-label">Weekday <span class="text-danger">*</span></label>
                        <select class="form-control" id="weekday" name="weekday" required>
                            <option value="">Select Weekday</option>
                            <?php
                            $weekdayNames = [
                                1 => 'Monday',
                                2 => 'Tuesday',
                                3 => 'Wednesday',
                                4 => 'Thursday',
                                5 => 'Friday',
                                6 => 'Saturday',
                                7 => 'Sunday'
                            ];
                            foreach ($weekdayNames as $num => $name):
                                $isDeliveryDay = in_array($num, $deliveryDays);
                            ?>
                                <option value="<?= $num ?>" <?= !$isDeliveryDay ? 'disabled' : '' ?>>
                                    <?= esc($name) ?> <?= !$isDeliveryDay ? '(No Delivery)' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="form-text text-muted">Only weekdays with delivery can be selected.</small>
                    </div>
                    <div class="col-md-6">
                        <label for="short_description" class="form-label">Short Description</label>
                        <input type="text" class="form-control" id="short_description" name="short_description">
                    </div>
                    <div class="col-md-6">
                        <label for="long_description" class="form-label">Long Description</label>
                        <textarea class="form-control" id="long_description" name="long_description" rows="2"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="is_active" class="form-label">Status</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                            <label class="form-check-label" for="is_active">
                                Active
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="image" class="form-label">Menu Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="form-text text-muted">Upload an image for the menu (optional)</small>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Menu
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Existing Menus Table -->
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Existing Menus</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Menu Name</th>
                            <th>Short Description</th>
                            <th>Long Description</th>
                            <th>Weekday</th>
                            <th>Delivery</th>
                            <th>Status</th>
                            <th>Image</th>
                            <th>Created At</th>
                            <th style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($weekdayMenus)): ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted py-3">
                                    No menus found for this plan.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($weekdayMenus as $weekdayNum => $weekdayData): ?>
                                <?php $menu = $weekdayData['menu']; ?>
                                <tr>
                                    <td>
                                        <?php if ($menu): ?>
                                            <?= (int)$menu['id'] ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($menu): ?>
                                            <?= esc($menu['menu_name']) ?>
                                        <?php else: ?>
                                            <em class="text-muted">No menu assigned</em>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($menu): ?>
                                            <?= esc($menu['short_description'] ?? '-') ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($menu && !empty($menu['long_description'])): ?>
                                            <span title="<?= esc($menu['long_description']) ?>">
                                                <?= esc(substr($menu['long_description'], 0, 50)) ?>...
                                            </span>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">
                                            <?= esc($weekdayData['weekday']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($weekdayData['has_delivery']): ?>
                                            <span class="badge bg-success">Delivery Day</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">No Delivery</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($menu): ?>
                                            <?php if (!empty($menu['is_active'])): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($menu && !empty($menu['image'])): ?>
                                            <img src="<?= base_url($menu['image']) ?>" alt="Menu Image" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                        <?php else: ?>
                                            <em class="text-muted">No image</em>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($menu): ?>
                                            <?= esc(date('Y-m-d H:i', strtotime($menu['created_at']))) ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($menu): ?>
                                            <a href="<?= site_url('admin/subscription-plans/menus/edit/' . $menu['id']) ?>" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= site_url('admin/subscription-plans/menus/delete/' . $menu['id']) ?>"
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Delete this menu?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= site_url('admin/subscription-plans/' . $plan['id'] . '/menus') ?>#add-menu-form" class="btn btn-sm btn-outline-success" title="Add Menu">
                                                <i class="fas fa-plus"></i> Add
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
