<?php

namespace App\Models;

Use CodeIgniter\Model;

class PelangganModel extends Model
{
	protected $table 			= 'pelanggan';
	protected $primaryKey 		= 'id';
	protected $allowedFields	= ['nama','foto_ktp', 'alamat', 'no_telp'];
}

?>