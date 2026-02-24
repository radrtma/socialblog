<?php

namespace App\Models;

use CodeIgniter\Model;

class LikeModel extends Model
{
    protected $table            = 'likes';
    protected $primaryKey       = 'like_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['member_id', 'post_id'];

    // Validation
    protected $validationRules      = [
        'member_id' => 'required|is_natural_no_zero',
        'post_id'   => 'required|is_natural_no_zero',
    ];
}
