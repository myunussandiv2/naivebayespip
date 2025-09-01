<?php

namespace App\Controllers;

use App\Controllers\BaseController;
// use CodeIgniter\HTTP\ResponseInterface;
use App\Entities\User as EntitiesUser;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Models\UserModel;
use App\Models\MDataset;
use Config\Services;

class User extends BaseController
{

    /** @var EntitiesUser  */
    public $login;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->session = Services::session();
        $this->MDataset = new MDataset();

        if (!($this->login = Services::login())) {
            $this->logout();
            $this->response->redirect(base_url('login'))->send();
            exit;
        }
    }

    
    public function index()
    {
        return view('dashboard', [
            'page' => 'dashboard',
        ]);
    }

    public function logout()
    {
        $this->session->destroy();
        return $this->response->redirect(base_url('login'));
    }

    public function profile()
    {
        if ($this->request->getMethod() === 'POST') {
            if ((new UserModel())->processWeb($this->login->id)) {
                return $this->response->redirect(base_url('user/profile'));
            }
        }
        return view('profile', [
            'item' => $this->login,
            'page' => 'profile',
        ]);
    }

    public function manage($page = 'list', $id = null)
    {
        if ($this->login->role !== 'admin') {
            throw new PageNotFoundException();
        }
        $model = new UserModel();
        if ($this->request->getMethod() === 'POST') {
            if ($page === 'delete' && $model->delete($id)) {
                return $this->response->redirect(base_url('user/manage'));
            } else if ($id = $model->processWeb($id)) {
                return $this->response->redirect(base_url('user/manage'));
            }
        }
        switch ($page) {
            case 'list':
                return view('users/list', [
                    'data' => find_with_filter($model),
                    'page' => 'users',
                ]);
            case 'add':
                return view('users/edit', [
                    'item' => new EntitiesUser()
                ]);
            case 'edit':
                if (!($item = $model->find($id))) {
                    throw new PageNotFoundException();
                }
                return view('users/edit', [
                    'item' => $item
                ]);
        }
        throw new PageNotFoundException();
    }

    function Samples($page = 'list', $id = null){
    // $data = ['dataset'=> $this->MDataset->findAll()];
    //     var_dump($data);
    // return view('Dataset/list', $data);

        $model = new MDataset();
        if ($this->request->getMethod() === 'POST') {
            if ($page === 'delete' && $model->delete($id)) {
                return $this->response->redirect('/user/manage/');
            } else if ($id = $model->processWeb($id)) {
                return $this->response->redirect('/user/manage/');
            }
        }
        switch ($page) {
            case 'list':
                return view('Dataset/list', [
                    'data' => find_with_filter($model),
                    'page' => 'users',
                ]);
            case 'add':
                return view('users/edit', [
                    'item' => new EntitiesUser()
                ]);
            case 'edit':
                if (!($item = $model->find($id))) {
                    throw new PageNotFoundException();
                }
                return view('users/edit', [
                    'item' => $item
                ]);
        }
        throw new PageNotFoundException();


    }
}
