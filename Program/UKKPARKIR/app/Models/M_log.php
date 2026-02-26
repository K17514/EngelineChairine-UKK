<?php

namespace App\Models;

use CodeIgniter\Model;

	class M_log extends Model
	{

		protected $table = 'log_activity';
		protected $primaryKey = 'id_log';

		// ✅ MUST EXIST
		protected $allowedFields = [
			'id_user',
			'what_happen',
			'happens_at',
			'ip_address',
		];

		protected $returnType = 'object';

	}
