<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentReplyModel extends Model
{
    protected $table            = 'ctc';
    protected $primaryKey       = 'ctc_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['comment_id', 'member_id', 'reply_text', 'created_at'];

    protected $useTimestamps = false;

    public function getRepliesByComment($commentId)
    {
        return $this->select('ctc.*, members.username')
                    ->join('members', 'ctc.member_id = members.member_id')
                    ->where('ctc.comment_id', $commentId)
                    ->orderBy('ctc.created_at', 'ASC')
                    ->findAll();
    }
}
