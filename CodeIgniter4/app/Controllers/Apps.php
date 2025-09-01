<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

//Import Library PHP-ML
use Phpml\Classification\NaiveBayes;
use Phpml\Dataset\CsvDataset;
// Untuk Uji performance
use Phpml\CrossValidation\StratifiedRandomSplit;
use Phpml\Metric\Accuracy;
use Phpml\Metric\ConfusionMatrix;
//Memanggil Model
use App\Models\MDataset;
use App\Entities\Dataset as EntitiesDataset;

class Apps extends BaseController
{
    function __construct(){
    $this->MDataset = new MDataset;
    }
    public function index()
    {
        //
    }
    function manage($page = 'list', $id = null){
    // $data = ['dataset'=> $this->MDataset->findAll()];
    //     var_dump($data);
    // return view('Dataset/list', $data);

        $model = new MDataset();
        if ($this->request->getMethod() === 'POST') {
            if ($page === 'delete' && $model->delete($id)) {
                return $this->response->redirect(base_url('dataset/manage/'));
            } else if ($id = $model->processWeb($id)) {
                return $this->response->redirect(base_url('dataset/manage/'));
            }
        }
        switch ($page) {
            case 'list':
                return view('dataset/list', [
                    'data' => find_with_filter($model),
                    'page' => 'datasets',
                ]);
            case 'add':
                return view('dataset/edit', [
                    'item' => new EntitiesDataset()
                ]);
            case 'edit':
                if (!($item = $model->find($id))) {
                    throw new PageNotFoundException();
                }
                return view('dataset/edit', [
                    'item' => $item
                ]);
        }
        throw new PageNotFoundException();

        
    }

    // // function TableListDataset(){
    // //     if ($this->request->isAJAX()) {
    // //         $data = ['dataset'=> $this->MDataset->findAll()];
    // //         $msg = ['view'=> view('Dataset/table_list_dataset', $data)];
    // //         echo json_encode($msg);
    // //     }
        

    // }
}
