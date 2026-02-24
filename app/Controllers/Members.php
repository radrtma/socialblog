<?php

namespace App\Controllers;

use App\Models\MemberModel;
use App\Models\PostModel;

class Members extends BaseController
{
    protected $memberModel;
    protected $postModel;

    public function __construct()
    {
        $this->memberModel = new MemberModel();
        $this->postModel = new PostModel();
    }

    public function profile($id = null)
    {
        if ($id === null) {
            $id = session()->get('member_id');
        }

        $member = $this->memberModel->find($id);

        if (!$member) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Get this member's posts
        $posts = $this->postModel->where('member_id', $id)->orderBy('created_at', 'DESC')->findAll();

        $data = [
            'member' => $member,
            'posts'  => $posts,
            'title'  => 'Profil ' . $member['username'],
        ];

        return view('usher/profile', $data);
    }
}
