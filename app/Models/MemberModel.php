<?php

namespace App\Models;

use CodeIgniter\Model;

class MemberModel extends Model
{
    protected $table            = 'members';
    protected $primaryKey       = 'member_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['username', 'password', 'created_at'];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules      = [
        'username' => 'required|min_length[3]|max_length[50]|is_unique[members.username]',
        'password' => 'required|min_length[8]',
    ];

    public function searchMembers($keyword)
    {
        // Regex
        $words = preg_split('/\s+/', trim($keyword));
        $regexKeyword = implode('|', $words);

        // Gunakan raw query part dengan escape manual agar CodeIgniter tidak menambahkan '=' otomatis
        return $this->where("username REGEXP " . $this->db->escape($regexKeyword), null, false)->findAll();
    }
}
