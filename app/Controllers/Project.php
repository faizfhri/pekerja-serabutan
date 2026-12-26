<?php

namespace App\Controllers;
use App\Models\User;
use App\Models\ProjectModel;
use App\Models\SellerModel;
use App\Models\ProductModel;

class Project extends BaseController
{
    public function index() {
       
    }

    public function pesan($SellerID, $ProductID) {
        $session = session();
        $projectModel = new ProjectModel();
        $userID = $session->get('userID');

        if ($this->request->getMethod() === 'post') {
            $projectData = [
                'UserID' => $userID,
                'SellerID' => $SellerID,
                'ProductID' => $ProductID,
                'status' => 'Waiting For Seller',
            ];
            $projectModel->insert($projectData);
            return redirect()->to("product/$SellerID/$ProductID")->with('success', 'Pesanan berhasil ditambahkan!');
        }
        return redirect()->to("product/$SellerID/$ProductID")->with('error', 'Gagal menambahkan pesanan.');
    }

    public static function viewProjectModal($projectID)
    {
        $projectModel = new ProjectModel();
        $projectData = $projectModel->getProjectDetails($projectID);

        return $projectData;
    }

    public function acceptProject($ProjectID) {
        $model = new ProjectModel();
        $data = [
            'status' => "Completed",
        ];
        $model->updateProject($ProjectID, $data);
        return redirect()->to('dashboard');
    }

    public function refuseProject($ProjectID) {
        $model = new ProjectModel();
        $data = [
            'status' => "On Progress",
        ];
        $model->updateProject($ProjectID, $data);
        return redirect()->to('dashboard');
    }
}