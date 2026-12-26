<?php

namespace App\Controllers;
use App\Models\SellerModel;
use App\Models\ProductModel;
use App\Models\ProjectModel;

class SellerDashboard extends BaseController
{
    public function index()
    {
        $sellerModel = new SellerModel();
        $projectModel = new ProjectModel();
        $session = session();

        $userID = $session->get('userID');

        if ($userID) {
            $sellerData = $sellerModel->getSellerByUserID($userID);

            if ($sellerData) {
                $onProgressProjects = $projectModel->getByProjects($sellerData['SellerID'],'On Progress');
                $waitingProjects = $projectModel->getByProjects($sellerData['SellerID'],'Waiting For Seller');
                $completedProjects = $projectModel->getByProjects($sellerData['SellerID'],'Completed');
                $ses_data = [
                    'SellerID' => $sellerData['SellerID'],
                    'nama_toko'       => $sellerData['namaToko'],
                    'income'    => $sellerData['income'],
                    'myProjects' => $waitingProjects,
                    'onProgressProject' => $onProgressProjects,
                    'completedProject' => $completedProjects
                    ];
                $session->set($ses_data);
                return view('seller-dashboard');
            } else {
                return redirect()->to('catalog/openJasa')->with('warning', 'Anda belum memiliki toko jasa. Silakan buka toko jasa terlebih dahulu.');
            }
        } else {
            return redirect()->to('login');
        }
    }

    public function addService()
    {
        helper(['form']);
        $session = session();

        if ($this->request->getMethod() === 'post') {
            $productModel = new ProductModel();

            $userID = $session->get('userID');
            $sellerModel = new SellerModel();
            $sellerData = $sellerModel->getSellerByUserID($userID);

            if (!$sellerData) {
                return redirect()->to('dashboard')->with('warning', 'Anda belum memiliki toko jasa!');  
            }

            $productName = $this->request->getPost('productName');
            $productCategory = $this->request->getPost('productCategory');
            $productPrice = $this->request->getPost('productPrice');
            $productDesc = $this->request->getPost('productDesc');
            $image = $this->request->getFile('image');

            $name = $image->getName();
            if ($image->isValid() && ! $image->hasMoved()) {
                $image->move('img/products/', $name);
            }

            $productData = [
                'SellerID' => $sellerData['SellerID'],
                'CategoryID' => $productCategory,
                'productName' => $productName,
                'price' => $productPrice,
                'description' => $productDesc,
                'image' => $name,
            ];

            $productModel->insert($productData);

            return redirect()->to('seller-dashboard')->with('success', 'Layanan berhasil ditambahkan!');
        }

        return redirect()->to('seller-dashboard')->with('error', 'Gagal menambahkan layanan.');
    }

    public function tambahLayanan()
    {
        return view('tambah-layanan');
    }

    public function approveProject($projectID)
    {
        $projectModel = new ProjectModel();
        $projectModel->updateProjectStatus($projectID, 'On Progress');
        return redirect()->to('seller-dashboard');
    }

    public function waitforApproveProject($projectID)
    {
        $projectModel = new ProjectModel();
        $projectModel->updateProjectStatus($projectID, 'Waiting For Approval');
        return redirect()->to('seller-dashboard');
    }

    public function rejectProject($projectID)
    {
        $projectModel = new ProjectModel();
        $projectModel->updateProjectStatus($projectID, 'Canceled');
        return redirect()->to('seller-dashboard');
    }

}