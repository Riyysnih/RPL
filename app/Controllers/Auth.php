<?php
namespace App\Controllers;

class Auth extends BaseController
{
    // 🔹 Halaman login
    public function login()
    {
        return view('auth/login'); // arahkan ke view login
    }

    // 🔹 Proses login
    public function doLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // login default
        if ($username === 'admin' && $password === 'admin123') {
            session()->set('isLoggedIn', true);
            return redirect()->to('/admin');
        }

        return redirect()->back()->with('error', 'Username atau Password salah!');
    }

    // 🔹 Logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
