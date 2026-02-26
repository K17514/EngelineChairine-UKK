<?php

namespace App\Models;

use CodeIgniter\Model;

	class M_login extends Model
	{

		protected $table = 'user';
		protected $primaryKey = 'id_user';
		protected $allowedFields = [
			'username',
			'nama_lengkap',
			'email',
			'password',
			'level',
			'foto',
			'created_at',
			'updated_at',
			'deleted_at',
			'created_by',
			'updated_by',
			'deleted_by',
			'token',
			'expiry',
		];

		protected $returnType = 'array';

	public function getUserWithLevel()
	{
		return $this->select('user.*, level.nama_level')
					->join('level', 'level.id_level = user.level', 'left')
					->findAll();
	}

	public function getUserByIdWithLevel($id_user)
	{
		return $this->select('user.*, level.nama_level')
					->join('level', 'level.id_level = user.level', 'left')
					->where('user.id_user', $id_user)
					->first();
	}
}
