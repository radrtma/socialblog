<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table            = 'posts';
    protected $primaryKey       = 'post_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['member_id', 'title', 'content', 'image_path', 'allow_comments', 'created_at', 'updated_at'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'member_id' => 'required|is_natural_no_zero',
        'title'     => 'required|min_length[5]|max_length[100]',
        'content'   => 'required',
    ];

    public function getPostsWithUsernames($excludeMemberId = null)
    {
        $builder = $this->select('posts.*, members.username');
        $builder->join('members', 'posts.member_id = members.member_id');
        
        if ($excludeMemberId !== null) {
            $builder->where('posts.member_id !=', $excludeMemberId);
        }

        return $builder->orderBy('posts.created_at', 'DESC')->findAll();
    }

    public function getPostWithUsername($id)
    {
        return $this->select('posts.*, members.username')
                    ->join('members', 'posts.member_id = members.member_id')
                    ->where('posts.post_id', $id)
                    ->first();
    }
}
