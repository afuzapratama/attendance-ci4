<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }
        return view('auth/login');
    }

    public function attempt()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->first();

        if ($user && password_verify($password, $user['password_hash'])) {
            session()->set([
                'user_id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role'],
                'logged_in' => true,
            ]);
            return redirect()->to('/');
        }

        return redirect()->back()->with('error', 'Invalid credentials');
    }

    public function logout()
    {
        $session = session();

        // (opsional) hapus cookie "remember me" kalau dipakai
        helper('cookie');
        delete_cookie('remember_token');

        // Unset semua key terkait login
        $session->remove(['user_id', 'user_name', 'role', 'logged_in']);

        // Pesan flash + anti session fixation
        $session->setFlashdata('success', 'Anda sudah logout.');
        $session->regenerate(true);

        // Arahkan ke halaman login (ubah path sesuai app Anda)
        return redirect()->to('/login');
    }
}
