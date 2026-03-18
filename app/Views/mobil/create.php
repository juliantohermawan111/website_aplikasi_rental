<?= $this->extend('layouts/admin-layout-input'); ?> 
<?= $this->section('content'); ?>

<!-- Page header -->
<div class="page-header page-header-default">
	<div class="page-header-content">
		<div class="page-title">
			<h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">Tambah Mobil</h4>
		</div>

	</div>

	<div class="breadcrumb-line">
		<ul class="breadcrumb">
			<li><a href="<?= base_url(); ?>"><i class="icon-home2 position-left"></i> Home</a></li>
			<li><a href="<?= base_url('mobil/index') ?>">Informasi Mobil</a></li>
			<li class="active">Tambah Mobil</li>
		</ul>

		<ul class="breadcrumb-elements">
			<li><a href="#"><i class="icon-comment-discussion position-left"></i> Support</a></li>
			<li class="dropdown">
				<a href="#" class="dropdown-toggle" data-toggle="dropdown">
					<i class="icon-gear position-left"></i>
					Settings
					<span class="caret"></span>
				</a>

				<ul class="dropdown-menu dropdown-menu-right">
					<li><a href="#"><i class="icon-user-lock"></i> Account security</a></li>
					<li><a href="#"><i class="icon-statistics"></i> Analytics</a></li>
					<li><a href="#"><i class="icon-accessibility"></i> Accessibility</a></li>
					<li class="divider"></li>
					<li><a href="#"><i class="icon-gear"></i> All settings</a></li>
				</ul>
			</li>
		</ul>
	</div>
</div>
<!-- /page header -->


<!-- Content area -->
<div class="content">

		<!-- Form horizontal -->
		<div class="panel panel-flat">
			<div class="panel-heading">
				<h5 class="panel-title">Tambah Mobil</h5>
			</div>

			<div class="panel-body">

				<form class="form-horizontal" action="<?php echo base_url('mobil/store'); ?>" method="post">
					<?= csrf_field(); ?>
					<fieldset class="content-group">
						<div class="form-group <?= session('errors.nama') ? 'has-error has-feedback' : '' ?>">
							<label class="control-label col-lg-2">Nama Mobil</label>
							<div class="col-lg-10">
								<input type="text" name="nama" value="<?= old('nama') ?>" class="form-control" placeholder="Nama Mobil">
							
								<?php if (session('errors.nama')) : ?>
					                <div class="form-control-feedback">
					                    <i class="icon-cancel-circle2"></i>
					                </div>
					                <span class="help-block"><?= session('errors.nama') ?></span>
					            <?php endif; ?>
							</div>
						</div>

						<div class="form-group <?= session('errors.plat_nomor') ? 'has-error has-feedback' : '' ?>">
							<label class="control-label col-lg-2">Plat Nomor</label>
							<div class="col-lg-10">
								<input type="text" name="plat_nomor" value="<?= old('plat_nomor') ?>" class="form-control" placeholder="Plat Nomor">
								
								<?php if (session('errors.plat_nomor')) : ?>
					                <div class="form-control-feedback">
					                    <i class="icon-cancel-circle2"></i>
					                </div>
					                <span class="help-block"><?= session('errors.plat_nomor') ?></span>
					            <?php endif; ?>
							</div>
						</div>

						<div class="form-group <?= session('errors.jumlah_unit') ? 'has-error has-feedback' : '' ?>">
							<label class="control-label col-lg-2">Jumlah Unit</label>
							<div class="col-lg-10">
								<input type="text" name="jumlah_unit" value="<?= old('jumlah_unit') ?>" class="form-control" placeholder="Jumlah Unit">
							
								<?php if (session('errors.jumlah_unit')) : ?>
					                <div class="form-control-feedback">
					                    <i class="icon-cancel-circle2"></i>
					                </div>
					                <span class="help-block"><?= session('errors.jumlah_unit') ?></span>
					            <?php endif; ?>
							</div>
						</div>

						<div class="form-group <?= session('errors.harga_per_hari') ? 'has-error has-feedback' : '' ?>">
							<label class="control-label col-lg-2">Harga Per Hari</label>
							<div class="col-lg-10">
								<input type="text" name="harga_per_hari" value="<?= old('harga_per_hari') ?>" class="form-control" placeholder="Harga Per Hari">
							
								<?php if (session('errors.harga_per_hari')) : ?>
					                <div class="form-control-feedback">
					                    <i class="icon-cancel-circle2"></i>
					                </div>
					                <span class="help-block"><?= session('errors.harga_per_hari') ?></span>
					            <?php endif; ?>
							</div>
						</div>

						<div class="form-group <?= session('errors.harga_per_bulan') ? 'has-error has-feedback' : '' ?>">
							<label class="control-label col-lg-2">Harga Per Bulan</label>
							<div class="col-lg-10">
								<input type="text" name="harga_per_bulan" value="<?= old('harga_per_bulan') ?>" class="form-control" placeholder="Harga Per Bulan">
							
								<?php if (session('errors.harga_per_bulan')) : ?>
					                <div class="form-control-feedback">
					                    <i class="icon-cancel-circle2"></i>
					                </div>
					                <span class="help-block"><?= session('errors.harga_per_bulan') ?></span>
					            <?php endif; ?>
							</div>
						</div>

						<div class="form-group <?= session('errors.harga_all') ? 'has-error has-feedback' : '' ?>">
							<label class="control-label col-lg-2">Harga All (Per Hari + Supir + Bensin)</label>
							<div class="col-lg-10">
								<input type="text" name="harga_all" value="<?= old('harga_all') ?>" class="form-control" placeholder="Harga All (Per Hari + Supir + Bensin)">
							
								<?php if (session('errors.harga_all')) : ?>
					                <div class="form-control-feedback">
					                    <i class="icon-cancel-circle2"></i>
					                </div>
					                <span class="help-block"><?= session('errors.harga_all') ?></span>
					            <?php endif; ?>
							</div>
						</div>

	                    <div class="form-group <?= session('errors.status') ? 'has-error' : '' ?>">
							<label class="control-label col-lg-2">Status</label>
							<div class="col-lg-10">
								<label class="radio-inline">
									<input type="radio" name="status" value="1" <?= old('status') === '1' ? 'checked' : '' ?> >
									Tersedia
								</label>

								<label class="radio-inline">
									<input type="radio" name="status" value="0" <?= old('status') === '0' ? 'checked' : '' ?> >
									Disewa
								</label>

								<?php if (session('errors.status')) : ?>
						            <span class="help-block"><?= session('errors.status') ?></span>
						        <?php endif; ?>
							</div>
						</div>
						
					</fieldset>

					<div class="text-right">
						<button type="submit" class="btn btn-primary">Submit <i class="icon-arrow-right14 position-right"></i></button>
					</div>
				</form>
			</div>
		</div>
		<!-- /form horizontal -->

	
	<!-- Footer -->
	<div class="footer text-muted">
		&copy; 2015. <a href="#">Limitless Web App Kit</a> by <a href="http://themeforest.net/user/Kopyov" target="_blank">Eugene Kopyov</a>
	</div>
	<!-- /footer -->

</div>
<!-- /content area -->

<?= $this->endSection(); ?>