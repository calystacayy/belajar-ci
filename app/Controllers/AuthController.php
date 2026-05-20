<?php

namespace App\Controllers;

use App\Models\UserModel; 

class AuthController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        helper('form');
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if ($this->request->getPost()) {
            $rules = [
            'username' => 'required|min_length[6]',
            'password' => 'required|min_length[7]|numeric',
        ];

        if ($this->validate($rules)) {
	//code pengecekan data user
            $username = $this->request->getVar('username');
            $password = $this->request->getVar('password');

            // Static user data - Calysta (password: calysta123)
            $dataUser = $this->userModel ->where(['username' => $username])->first();

            if ($dataUser) {
	            if (password_verify($password, $dataUser['password'])) {
                    // Login successful - set session
                    session()->set([
                        'username' => $dataUser['username'],
                        'role' => $dataUser['role'],
                        'isLoggedIn' => TRUE
                    ]);

                    return redirect()->to(base_url('/'));
                } else {
                    // Password incorrect
                    session()->setFlashdata('failed', 'Username & Password Salah');
                    return redirect()->back();
                }
            } else {
                // Username not found
                session()->setFlashdata('failed', 'Username Tidak Ditemukan');
                return redirect()->back();
            }
            } else {
                session()->setFlashdata('failed', $this->validator->listErrors());
                return redirect()->back();
            }
        } else {
            // Show login form
            return view('v_login');
        }
    }

    public function logout()
    {
        // Destroy session
        session()->destroy();
        return redirect()->to('login');
    }
}
