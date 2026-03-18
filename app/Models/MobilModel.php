<?php

namespace App\Models;

Use CodeIgniter\Model;

class MobilModel extends Model
{
	protected $table 			= 'mobil';
	protected $primaryKey 		= 'id';
	protected $allowedFields	= ['nama_mobil','plat_nomor', 'jumlah_unit', 'harga_hari', 'harga_bulan', 'harga_all', 'status'];
}

?>