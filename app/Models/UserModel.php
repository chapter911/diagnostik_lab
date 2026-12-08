<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'role_id',
        'username',
        'nim',
        'nama',
        'email',
        'jurusan',
        'angkatan',
        'password_hash',
        'is_active',
        'last_login_at',
    ];

    public function findByIdentifier(string $identifier): ?array
    {
        return $this->select('users.*, roles.nama_role, roles.slug as role_slug')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->groupStart()
                ->where('users.username', $identifier)
                ->orWhere('users.nim', $identifier)
            ->groupEnd()
            ->first();
    }

    public function getWithRole(?int $id = null)
    {
        $builder = $this->select('users.*, roles.nama_role, roles.slug as role_slug')
            ->join('roles', 'roles.id = users.role_id', 'left');

        if ($id !== null) {
            return $builder->where('users.id', $id)->first();
        }

        return $builder->orderBy('users.id', 'DESC')->findAll();
    }
}
