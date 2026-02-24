<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentLikeModel extends Model
{
    protected $table            = 'comment_likes';
    protected $primaryKey       = 'clike_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['comment_id', 'member_id'];

    protected $useTimestamps = false;

    public function isLikedByUser($commentId, $memberId)
    {
        return $this->where(['comment_id' => $commentId, 'member_id' => $memberId])->countAllResults() > 0;
    }

    public function getLikeCount($commentId)
    {
        return $this->where('comment_id', $commentId)->countAllResults();
    }
}
