<!-- Main navigation -->
<div class="sidebar-category sidebar-category-visible">
	<div class="category-content no-padding">
		<ul class="navigation navigation-main navigation-accordion">

			<!-- Main -->
			<li class="navigation-header"><span>Main</span> <i class="icon-menu" title="Main pages"></i></li>
			<li class="<?= url_is('/') ? 'active' : '' ?>"><a href="<?= base_url() ?>"><i class="icon-home4"></i> <span>Dashboard</span></a></li>
			<li class="<?= (url_is('mobil*') || url_is('pelanggan*')) ? 'active' : '' ?>">
				<a href="#"><i class="icon-stack2"></i> <span>Master Data</span></a>
				<ul>
					<li class="<?= url_is('mobil*') ? 'active' : '' ?>"><a href="<?= base_url('mobil/index');?>">Mobil</a></li>
					<li class="<?= url_is('pelanggan*') ? 'active' : '' ?>"><a href="<?= base_url('pelanggan/index');?>">Pelanggan</a></li>
				</ul>
			</li>
			<li>
				<a href="#"><i class="icon-stack2"></i> <span>Transaksi</span></a>
				<ul>
					<li><a href="layout_navbar_fixed.html">Transaksi</a></li>
				</ul>
			</li>
		</ul>
	</div>
</div>
<!-- /main navigation -->