<?php

namespace App\Controllers;

use App\Models\PostModel;
use App\Models\MemberModel;
use App\Models\LikeModel;
use App\Models\CommentModel;
use CodeIgniter\Controller;

class Posts extends BaseController
{
    protected $postModel;
    protected $memberModel;
    protected $likeModel;
    protected $commentModel;
    protected $replyModel;
    protected $commentLikeModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
        $this->memberModel = new MemberModel();
        $this->likeModel = new LikeModel();
        $this->commentModel = new CommentModel();
        $this->replyModel = new \App\Models\CommentReplyModel();
        $this->commentLikeModel = new \App\Models\CommentLikeModel();
    }

    public function index()
    {
        $memberId = session()->get('member_id');
        
        $data = [
            'posts' => $this->postModel->getPostsWithUsernames($memberId),
            'title' => 'Dashboard',
        ];

        return view('usher/dashboard', $data);
    }

    public function view($id = null)
    {
        $post = $this->postModel->getPostWithUsername($id);

        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $likeCount = $this->likeModel->where('post_id', $id)->countAllResults();
        $commentCount = $this->commentModel->where('post_id', $id)->countAllResults();
        
        $isLiked = false;
        if (session()->get('member_id')) {
            $isLiked = $this->likeModel->where([
                'post_id'   => $id,
                'member_id' => session()->get('member_id')
            ])->countAllResults() > 0;
        }
        
        $comments = $this->commentModel->getCommentsByPost($id);
        
        // Fetch replies and likes for each comment
        foreach ($comments as &$comment) {
            $comment['replies'] = $this->replyModel->getRepliesByComment($comment['comment_id']);
            $comment['likeCount'] = $this->commentLikeModel->getLikeCount($comment['comment_id']);
            $comment['isLiked'] = false;
            if (session()->get('member_id')) {
                $comment['isLiked'] = $this->commentLikeModel->isLikedByUser($comment['comment_id'], session()->get('member_id'));
            }
        }

        $data = [
            'post'         => $post,
            'likeCount'    => $likeCount,
            'commentCount' => $commentCount,
            'comments'     => $comments,
            'isLiked'      => $isLiked,
            'title'        => $post['title'],
        ];

        return view('usher/view_post', $data);
    }

    public function store()
    {
        $validationRules = [
            'title'   => 'required|min_length[5]|max_length[100]',
            'content' => 'required',
            'image'   => 'uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]',
        ];

        // Image is optional in the model, but we check if it's provided here
        if (!$this->validate($validationRules)) {
            // Re-run validation without image if it wasn't uploaded
            if ($this->request->getFile('image')->getError() == 4) {
                 unset($validationRules['image']);
                 if (!$this->validate($validationRules)) {
                     return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
                 }
            } else {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
        }

        $file = $this->request->getFile('image');
        $imagePath = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('uploads/posts', $newName);
            $imagePath = 'uploads/posts/' . $newName;
        }

        $this->postModel->save([
            'member_id'  => session()->get('member_id'),
            'title'      => $this->request->getPost('title'),
            'content'    => $this->request->getPost('content'),
            'image_path' => $imagePath,
        ]);

        return redirect()->to('/dashboard')->with('success', 'Postingan berhasil dipublikasikan!');
    }

    public function create()
    {
        $data = [
            'title' => 'Buat Postingan Baru',
        ];

        return view('usher/create_post', $data);
    }

    public function edit($id = null)
    {
        $post = $this->postModel->find($id);

        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Security: Only owner can edit
        if ($post['member_id'] != session()->get('member_id')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki hak untuk mengedit postingan ini.');
        }

        $data = [
            'post'  => $post,
            'title' => 'Edit Postingan',
        ];

        return view('usher/edit_post', $data);
    }

    public function update($id = null)
    {
        $post = $this->postModel->find($id);

        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Security: Only owner can update
        if ($post['member_id'] != session()->get('member_id')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki hak untuk mengedit postingan ini.');
        }

        $validationRules = [
            'title'   => 'required|min_length[5]|max_length[100]',
            'content' => 'required',
            'image'   => 'max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]',
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('image');
        $imagePath = $post['image_path'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Delete old image if exists
            if (!empty($post['image_path'])) {
                $oldPath = FCPATH . $post['image_path'];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $newName = $file->getRandomName();
            $file->move('uploads/posts', $newName);
            $imagePath = 'uploads/posts/' . $newName;
        }

        $this->postModel->update($id, [
            'title'      => $this->request->getPost('title'),
            'content'    => $this->request->getPost('content'),
            'image_path' => $imagePath,
        ]);

        return redirect()->to('/members/profile/' . session()->get('member_id'))->with('success', 'Postingan berhasil diperbarui!');
    }

    public function delete($id = null)
    {
        $post = $this->postModel->find($id);

        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Security: Only owner can delete
        if ($post['member_id'] != session()->get('member_id')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki hak untuk menghapus postingan ini.');
        }

        // Delete image file if exists
        if (!empty($post['image_path'])) {
            $filePath = FCPATH . $post['image_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $this->postModel->delete($id);

        return redirect()->to('/members/profile/' . session()->get('member_id'))->with('success', 'Postingan berhasil dihapus.');
    }

    public function toggleLike()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $postId = $this->request->getPost('post_id');
        $memberId = session()->get('member_id');

        if (!$memberId || !$postId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized or missing data']);
        }

        $existingLike = $this->likeModel->where([
            'post_id'   => $postId,
            'member_id' => $memberId
        ])->first();

        if ($existingLike) {
            $this->likeModel->delete($existingLike['like_id']);
            $status = 'unliked';
        } else {
            $this->likeModel->save([
                'post_id'   => $postId,
                'member_id' => $memberId
            ]);
            $status = 'liked';
        }

        $likeCount = $this->likeModel->where('post_id', $postId)->countAllResults();

        return $this->response->setJSON([
            'status'    => 'success',
            'action'    => $status,
            'likeCount' => $likeCount
        ]);
    }

    public function search()
    {
        $keyword = $this->request->getGet('keyword');
        $members = [];

        if ($keyword) {
            $members = $this->memberModel->searchMembers($keyword);
        }

        $data = [
            'members' => $members,
            'keyword' => $keyword,
            'title'   => 'Search Members',
        ];

        return view('usher/search', $data);
    }

    public function addComment()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $postId = $this->request->getPost('post_id');
        $memberId = session()->get('member_id');
        $text = $this->request->getPost('comment_text');

        if (!$memberId || !$postId || empty($text)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid data']);
        }

        $post = $this->postModel->find($postId);
        if (!$post || $post['allow_comments'] == 0) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Komentar tidak diperbolehkan pada postingan ini.']);
        }

        $commentId = $this->commentModel->insert([
            'post_id'      => $postId,
            'member_id'    => $memberId,
            'comment_text' => $text
        ]);

        $commentCount = $this->commentModel->where('post_id', $postId)->countAllResults();
        $username = session()->get('username');
        $avatar = strtoupper(substr($username, 0, 1));
        $date = "Baru saja";

        return $this->response->setJSON([
            'status' => 'success',
            'commentCount' => $commentCount,
            'comment' => [
                'id'       => $commentId,
                'username' => $username,
                'avatar'   => $avatar,
                'text'     => esc($text),
                'date'     => $date
            ]
        ]);
    }

    public function deleteComment()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $commentId = $this->request->getPost('comment_id');
        $memberId = session()->get('member_id');

        if (!$memberId || !$commentId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid data']);
        }

        $comment = $this->commentModel->find($commentId);
        if (!$comment) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Comment not found']);
        }

        $post = $this->postModel->find($comment['post_id']);
        
        // Security: Post owner (Moderation) OR Comment author (Self-deletion)
        $isPostOwner = ($post['member_id'] == $memberId);
        $isCommentAuthor = ($comment['member_id'] == $memberId);

        if (!$isPostOwner && !$isCommentAuthor) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
        }

        $this->commentModel->delete($commentId);
        $commentCount = $this->commentModel->where('post_id', $post['post_id'])->countAllResults();

        return $this->response->setJSON([
            'status' => 'success',
            'commentCount' => $commentCount
        ]);
    }

    public function toggleComments()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $postId = $this->request->getPost('post_id');
        $memberId = session()->get('member_id');

        $post = $this->postModel->find($postId);
        if (!$post) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Post not found']);
        }

        if ($post['member_id'] != $memberId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
        }

        $newStatus = $post['allow_comments'] == 1 ? 0 : 1;
        $this->postModel->update($postId, ['allow_comments' => $newStatus]);

        return $this->response->setJSON([
            'status' => 'success',
            'allow_comments' => $newStatus
        ]);
    }

    public function addReply()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $commentId = $this->request->getPost('comment_id');
        $memberId = session()->get('member_id');
        $text = $this->request->getPost('reply_text');

        if (!$memberId || !$commentId || empty($text)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid data']);
        }

        $replyId = $this->replyModel->insert([
            'comment_id' => $commentId,
            'member_id'  => $memberId,
            'reply_text' => $text
        ]);

        $username = session()->get('username');
        $avatar = strtoupper(substr($username, 0, 1));
        
        return $this->response->setJSON([
            'status' => 'success',
            'reply' => [
                'id'       => $replyId,
                'username' => $username,
                'avatar'   => $avatar,
                'text'     => esc($text),
                'date'     => "Baru saja"
            ]
        ]);
    }

    public function toggleCommentLike()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $commentId = $this->request->getPost('comment_id');
        $memberId = session()->get('member_id');

        if (!$memberId || !$commentId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
        }

        $isLiked = $this->commentLikeModel->isLikedByUser($commentId, $memberId);
        
        if ($isLiked) {
            $this->commentLikeModel->where(['comment_id' => $commentId, 'member_id' => $memberId])->delete();
            $status = 'unliked';
        } else {
            $this->commentLikeModel->insert([
                'comment_id' => $commentId,
                'member_id'  => $memberId
            ]);
            $status = 'liked';
        }

        $likeCount = $this->commentLikeModel->getLikeCount($commentId);

        return $this->response->setJSON([
            'status'    => 'success',
            'action'    => $status,
            'likeCount' => $likeCount
        ]);
    }

    public function deleteReply()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $replyId = $this->request->getPost('reply_id');
        $memberId = session()->get('member_id');

        $reply = $this->replyModel->find($replyId);
        if (!$reply) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Reply not found']);
        }

        $comment = $this->commentModel->find($reply['comment_id']);
        $post = $this->postModel->find($comment['post_id']);
        
        // Authorization: Post owner OR Reply author
        $isPostOwner = ($post['member_id'] == $memberId);
        $isReplyAuthor = ($reply['member_id'] == $memberId);

        if (!$isPostOwner && !$isReplyAuthor) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized']);
        }

        $this->replyModel->delete($replyId);

        return $this->response->setJSON(['status' => 'success']);
    }
}
