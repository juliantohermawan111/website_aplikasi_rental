<?= $this->extend('layouts/admin-layout-datatables'); ?> 
<?= $this->section('content'); ?>

<!-- Page header -->
<div class="page-header page-header-default">
	<div class="page-header-content">
		<div class="page-title">
			<h4><i class="icon-arrow-left52 position-left"></i> <span class="text-semibold">Informasi Mobil</h4>
		</div>
	</div>

	<div class="breadcrumb-line">
		<ul class="breadcrumb">
			<li><a href="<?= base_url(); ?>"><i class="icon-home2 position-left"></i> Home</a></li>
			<li class="active">Informasi Mobil</li>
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

	<!-- Basic datatable -->
	<div class="panel panel-flat">
		<div class="panel-heading">
			<h5 class="panel-title">Informasi Mobil</h5>
		</div>

		<a href="<?php echo base_url('mobil/create'); ?>" type="button" class="btn btn-primary" style="margin-left: 20px;">Tambah Data Mobil</a>

		<table class="table datatable-basic">
			<thead>
				<tr>
					<th>No</th>
					<th>Nama</th>
					<th>Plat Nomor</th>
					<th>Jumlah Unit</th>
					<th>Harga Sewa (Harian)</th>
					<th>Harga Sewa (Bulanan)</th>
					<th>Harga Sewa All (Harian + Supir + Bensin)</th>
					<th>Status</th>
					<th class="text-center">Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php 
				$no = 1;
				foreach($mobil as $row):?>
				<tr>
					<td><?php echo $no++; ?></td>
					<td><?php echo $row['nama_mobil']; ?></td>
					<td><?php echo $row['plat_nomor']; ?></td>
					<td><?php echo $row['jumlah_unit']; ?></td>
					<td><?php echo number_format($row['harga_hari']); ?></td>
					<td><?php echo number_format($row['harga_bulan']); ?></td>
					<td><?php echo number_format($row['harga_all']); ?></td>
					<td>
						<?php 
							if($row['status'] ==1){
								echo '<span class="label label-primary">Tersedia</span>';
							}else{
								echo '<span class="label label-danger">Disewa</span>';
							}
						?>
					</td>
					<td><span class="label label-success">Active</span></td>
				</tr>
				<?php endforeach?>
			</tbody>
		</table>
	</div>
	<!-- /basic datatable -->

	<!-- Footer -->
	<div class="footer text-muted">
		&copy; 2015. <a href="#">Limitless Web App Kit</a> by <a href="http://themeforest.net/user/Kopyov" target="_blank">Eugene Kopyov</a>
	</div>
	<!-- /footer -->

</div>
<!-- /content area -->

<?= $this->endSection(); ?>