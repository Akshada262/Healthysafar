<?= $this->extend('admin/layout/master') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Menu</h4>
                </div>
                <div class="card-body">
                    <form action="<?= site_url('admin/menus/update/' . $menu['id']) ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="menu_name">Menu Name</label>
                                    <input type="text" class="form-control" id="menu_name" name="menu_name" value="<?= esc($menu['menu_name']) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="weekday">Weekday</label>
                                    <select class="form-control" id="weekday" name="weekday" required>
                                        <option value="Monday" <?= $menu['weekday'] == 'Monday' ? 'selected' : '' ?>>Monday</option>
                                        <option value="Tuesday" <?= $menu['weekday'] == 'Tuesday' ? 'selected' : '' ?>>Tuesday</option>
                                        <option value="Wednesday" <?= $menu['weekday'] == 'Wednesday' ? 'selected' : '' ?>>Wednesday</option>
                                        <option value="Thursday" <?= $menu['weekday'] == 'Thursday' ? 'selected' : '' ?>>Thursday</option>
                                        <option value="Friday" <?= $menu['weekday'] == 'Friday' ? 'selected' : '' ?>>Friday</option>
                                        <option value="Saturday" <?= $menu['weekday'] == 'Saturday' ? 'selected' : '' ?>>Saturday</option>
                                        <option value="Sunday" <?= $menu['weekday'] == 'Sunday' ? 'selected' : '' ?>>Sunday</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="short_description">Short Description</label>
                                    <textarea class="form-control" id="short_description" name="short_description" rows="3"><?= esc($menu['short_description'] ?? '') ?></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="long_description">Long Description</label>
                                    <textarea class="form-control" id="long_description" name="long_description" rows="3"><?= esc($menu['long_description'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Menu</button>
                        <a href="<?= site_url('admin/menus') ?>" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



<?= $this->endSection() ?>
