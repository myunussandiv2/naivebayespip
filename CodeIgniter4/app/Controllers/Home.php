<?php

namespace App\Controllers;

use App\Models\UserModel;
use Config\Services;

class Home extends BaseController
{
    
    public function index(): string
    {
        return view('dashboard', [
            'page' => 'dashboard',
        ]);
    }

    public function login()
    {
        $this->session = Services::session();
        if ($this->session->has('login')) {
            return $this->response->redirect('/user/');
        }
        if ($r = $this->request->getGet('r')) {
            return $this->response->setCookie('r', $r, 0)->redirect('/login/');
        }
        if ($this->request->getMethod() === 'POST') {
            $post = $this->request->getPost();
            if (isset($post['email'], $post['password'])) {
                $login = (new UserModel())->atEmail($post['email']);
                if ($login && password_verify(
                    $post['password'],
                    $login->password
                )) {
                    (new UserModel())->login($login);
                    if ($r = $this->request->getCookie('r')) {
                        $this->response->deleteCookie('r');
                    }
                    return $this->response->redirect(base_url($r ?: 'user'));
                }
            }
            $m = lang('Interface.wrongLogin');
        }
        return view('login', [
            'message' => $m ?? (($_GET['msg'] ?? '') === 'emailsent' ? lang('Interface.emailSent') : null)
        ]);
    }
}
