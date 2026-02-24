<?php

namespace App\Controllers;

use App\Models\MemberModel;

class Auth extends BaseController
{
    protected $memberModel;

    public function __construct()
    {
        $this->memberModel = new MemberModel();
    }

    public function login()
    {
        // Comment out for testing purposes so you can still see the login page
        // if (session()->get('isLoggedIn')) {
        //     return redirect()->to('/dashboard');
        // }

        return view('usher/login', ['title' => 'Login - SOCIAL BLOG']);
    }

    public function attemptLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $this->memberModel->where('username', $username)->first();

        if ($user) {
            // In a real app, use password_verify.
            // Based on your sample and previous work, we'll check against raw password for now 
            // if that's how it's stored in public_blog.sql
            if ($password === $user['password']) {
                $sessionData = [
                    'member_id'  => $user['member_id'],
                    'username'   => $user['username'],
                    'isLoggedIn' => true,
                ];

                session()->set($sessionData);
                return redirect()->to('/dashboard');
            }
        }

        return redirect()->back()->with('error', 'Username atau Password salah!');
    }

    public function register()
    {
        // Comment out for testing purposes so you can still see the register page
        // if (session()->get('isLoggedIn')) {
        //     return redirect()->to('/dashboard');
        // }

        return view('usher/register', ['title' => 'Daftar Akun - SOCIAL BLOG']);
    }

    public function attemptRegister()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[members.username]',
            'password' => 'required|min_length[8]',
            'confirm_password' => 'matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'password' => $this->request->getPost('password'), // Ideally hash this
        ];

        $this->memberModel->insert($data);

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
