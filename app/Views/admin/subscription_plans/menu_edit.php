<?= $this->extend('admin/layout/master') ?>
<?= $this->section('content') ?>

<?php
$plan = $plan ?? [];
$menu = $menu ?? [];
?>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Edit Menu</h4>
            <small class="text-muted">Subscription Plan: <?= esc($plan['title']) ?></small>
        </div>
        <a href="<?= site_url('admin/subscription-plans/' . $plan['id'] . '/menus') ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Back to Menus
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



    <!-- Edit Menu Form -->
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Edit Menu Details</h5>
        </div>
        <div class="card-body">
            <form action="<?= site_url('admin/subscription-plans/menus/update/' . $menu['id']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="menu_name" class="form-label">Menu Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="menu_name" name="menu_name" value="<?= esc($menu['menu_name']) ?>" required>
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
                            $deliveryDays = $deliveryDays ?? [1, 2, 3, 4, 5, 6, 7];
                            foreach ($deliveryDays as $day):
                            ?>
                                <option value="<?= $day ?>" <?= ($menu['weekday'] == $day) ? 'selected' : '' ?>><?= esc($weekdayNames[$day]) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="short_description" class="form-label">Short Description</label>
                        <input type="text" class="form-control" id="short_description" name="short_description" value="<?= esc($menu['short_description'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="long_description" class="form-label">Long Description</label>
                        <textarea class="form-control" id="long_description" name="long_description" rows="2"><?= esc($menu['long_description'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="is_active" class="form-label">Status</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= (!empty($menu['is_active'])) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="is_active">
                                Active
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="image" class="form-label">Menu Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="form-text text-muted">Upload a new image to replace the current one (optional)</small>
                        <?php if (!empty($menu['image'])): ?>
                            <div class="mt-2">
                                <small class="text-muted">Current image:</small><br>
                                <img src="<?= base_url($menu['image']) ?>" alt="Current Menu Image" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Menu
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
