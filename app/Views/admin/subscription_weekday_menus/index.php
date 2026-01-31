<?= $this->extend('admin/layout/master') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Weekday Menus for Plan: <?= esc($plan['title']) ?></h4>
                </div>
                <div class="card-body">
                    <form action="<?= site_url('admin/subscription-plans/' . $plan['id'] . '/weekday-menus/update') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="row">
                            <?php
                            $weekdays = [
                                1 => 'Monday',
                                2 => 'Tuesday',
                                3 => 'Wednesday',
                                4 => 'Thursday',
                                5 => 'Friday',
                                6 => 'Saturday',
                                7 => 'Sunday',
                            ];
                            foreach ($weekdays as $num => $name):
                                $selectedMenu = $menuMap[$num]['menu_id'] ?? '';
                            ?>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label"><?= $name ?></label>
                                    <select name="menu_<?= $num ?>" class="form-select">
                                        <option value="">No Menu</option>
                                        <?php foreach ($allMenus as $menu): ?>
                                            <option value="<?= $menu['id'] ?>" <?= $selectedMenu == $menu['id'] ? 'selected' : '' ?>>
                                                <?= esc($menu['title']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Weekday Menus</button>
                        <a href="<?= site_url('admin/subscription-plans') ?>" class="btn btn-secondary">Back to Plans</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
