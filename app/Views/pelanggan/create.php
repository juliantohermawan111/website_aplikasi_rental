<?= $this->extend('layouts/admin-layout-input'); ?> 
<?= $this->section('content'); ?>

<!-- Page header -->
<div class="page-header page-header-default">
	<div class="page-header-content">
		<div class="page-title">
			<h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">Tambah Pelanggan</h4>
		</div>

	</div>

	<div class="breadcrumb-line">
		<ul class="breadcrumb">
			<li><a href="<?= base_url(); ?>"><i class="icon-home2 position-left"></i> Home</a></li>
			<li><a href="<?= base_url('pelanggan/index') ?>">Informasi Pelanggan</a></li>
			<li class="active">Tambah Pelanggan</li>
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
				<h5 class="panel-title">Tambah Pelanggan</h5>
			</div>

			<div class="panel-body">

				<form class="form-horizontal" action="<?php echo base_url('pelanggan/store'); ?>" method="post">
					<?= csrf_field(); ?>
					<fieldset class="content-group">
						<div class="form-group <?= session('errors.nama') ? 'has-error has-feedback' : '' ?>">
							<label class="control-label col-lg-2">Nama Pelanggan</label>
							<div class="col-lg-10">
								<input type="text" name="nama" value="<?= old('nama') ?>" class="form-control" placeholder="Nama Pelanggan">
							
								<?php if (session('errors.nama')) : ?>
					                <div class="form-control-feedback">
					                    <i class="icon-cancel-circle2"></i>
					                </div>
					                <span class="help-block"><?= session('errors.nama') ?></span>
					            <?php endif; ?>
							</div>
						</div>

						<div class="form-group <?= session('errors.foto_ktp') ? 'has-error has-feedback' : '' ?>">
							<label class="control-label col-lg-2">Foto KTP</label>
							<div class="col-lg-10">
								<input type="text" name="foto_ktp" value="<?= old('foto_ktp') ?>" class="form-control" placeholder="Foto KTP">
								
								<?php if (session('errors.foto_ktp')) : ?>
					                <div class="form-control-feedback">
					                    <i class="icon-cancel-circle2"></i>
					                </div>
					                <span class="help-block"><?= session('errors.foto_ktp') ?></span>
					            <?php endif; ?>
							</div>
						</div>

						<div class="form-group <?= session('errors.alamat') ? 'has-error has-feedback' : '' ?>">
							<label class="control-label col-lg-2">Alamat</label>
							<div class="col-lg-10">
								<input type="text" name="alamat" value="<?= old('alamat') ?>" class="form-control" placeholder="Alamat">
								
								<?php if (session('errors.alamat')) : ?>
					                <div class="form-control-feedback">
					                    <i class="icon-cancel-circle2"></i>
					                </div>
					                <span class="help-block"><?= session('errors.alamat') ?></span>
					            <?php endif; ?>
							</div>
						</div>

						<div class="form-group <?= session('errors.no_telp') ? 'has-error has-feedback' : '' ?>">
							<label class="control-label col-lg-2">No Telp / No Hp</label>
							<div class="col-lg-10">
								<input type="text" name="no_telp" value="<?= old('no_telp') ?>" class="form-control" placeholder="No Telp / No Hp">
							
								<?php if (session('errors.no_telp')) : ?>
					                <div class="form-control-feedback">
					                    <i class="icon-cancel-circle2"></i>
					                </div>
					                <span class="help-block"><?= session('errors.no_telp') ?></span>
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