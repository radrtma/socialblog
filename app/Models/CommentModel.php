<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentModel extends Model
{
    protected $table            = 'comments';
    protected $primaryKey       = 'comment_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['post_id', 'member_id', 'comment_text', 'created_at'];

    // Dates
    protected $useTimestamps = false; // Using database default for created_at

    // Validation
    protected $validationRules      = [
        'post_id'      => 'required|is_natural_no_zero',
        'member_id'    => 'required|is_natural_no_zero',
        'comment_text' => 'required',
    ];

    public function getCommentsByPost($postId)
    {
        return $this->select('comments.*, members.username')
                    ->join('members', 'members.member_id = comments.member_id')
                    ->where('post_id', $postId)
                    ->orderBy('comments.created_at', 'DESC')
                    ->findAll();
    }
}
