<?php

namespace App\Controllers;
use App\Models\ProductModel;
use App\Models\SellerModel;
use App\Models\ProjectModel;
use App\Models\ReviewModel;

class Catalog extends BaseController
{
    public function index()
    {
        
        return redirect()->to('get-products');
    }

    public function productDetails($SellerID, $ProductID)
    {
        $session = session();
        $userID = $session->get('userID');

        $modelProduct = new ProductModel();
        $projectModel = new ProjectModel();
        $modelSeller = new SellerModel();
        $reviewModel = new ReviewModel();

        $projectID = $projectModel->getProjectIDbyUserID();
        $projectData = Project::viewProjectModal($projectID);
        $projectCount = $projectModel->getProjectCountByUserID($userID);

        $data = [
            'seller' => $modelSeller->getSeller($SellerID),
            'product' => $modelProduct->getProduct($ProductID),
            'reviews' => $reviewModel->getReviewByProduct($ProductID),
            'projectData' => $projectData,
            'projectCount' => $projectCount,
        ];
        return view('product-details', $data);
    }

    public function dataAnalyst() 
    {
        return redirect()->to('data-analyst');
    }

    public function graphicDesign()
    {
        return redirect()->to('graphic-design');
    }

    public function mobdev() 
    {
        return redirect()->to('mobile-development');
    }

    public function openJasa()
    {
        helper(['form']);
        $session = session();

        if ($this->request->getMethod() === 'post') {
            $sellerModel = new SellerModel();

            $userID = $session->get('userID');
            $sellerData = $sellerModel->getSellerByUserID($userID);

            if ($sellerData) {
                return redirect()->to('dashboard')->with('warning', 'Anda sudah memiliki toko jasa!');
            }

            $namaToko = $this->request->getPost('namaToko');
            $image = $this->request->getFile('image');
            $income = 0; 

            $name = $image->getName();
            if ($image->isValid() && ! $image->hasMoved()) {
                $image->move('img/seller/', $name);
            }

            $sellerData = [
                'UserID' => $userID,
                'namaToko' => $namaToko,
                'income' => $income,
                'image' => $name,
            ];

            $sellerModel->insert($sellerData);

            return redirect()->to('seller-dashboard')->with('success', 'Jasa berhasil dibuka!');
        }

        return view('open_jasa');
    }

    public function getProductsWeb()
    {
        $productModel = new ProductModel();
        $projectModel = new ProjectModel();
        $sellerModel = new SellerModel();
        $products = $productModel->where('CategoryID',1)->findAll();
        $projectID = $projectModel->getProjectIDbyUserID();
        $projectData = Project::viewProjectModal($projectID);
        $data['products'] = $products;
        $data['projectData'] = $projectData;
        
        return view('home', $data);
    }

    public function getProductsGraph()
    {
        $productModel = new ProductModel();
        $projectModel = new ProjectModel();
        $sellerModel = new SellerModel();
        $products = $productModel->where('CategoryID',2)->findAll();
        $projectID = $projectModel->getProjectIDbyUserID();
        $projectData = Project::viewProjectModal($projectID);

        $data['products'] = $products;
        $data['projectData'] = $projectData;

        return view('graphicdesign', $data);
    }

    public function getProductsDA()
    {
        $productModel = new ProductModel();
        $projectModel = new ProjectModel();
        $sellerModel = new SellerModel();
        $products = $productModel->where('CategoryID',3)->findAll();
        $projectID = $projectModel->getProjectIDbyUserID();
        $projectData = Project::viewProjectModal($projectID);

        $data['products'] = $products;
        $data['projectData'] = $projectData;

        return view('dataanalyst', $data);
    }

    public function getProductsMobDev()
    {
        $productModel = new ProductModel();
        $projectModel = new ProjectModel();
        $sellerModel = new SellerModel();
        $products = $productModel->where('CategoryID',4)->findAll();
        $projectID = $projectModel->getProjectIDbyUserID();
        $projectData = Project::viewProjectModal($projectID);

        $data['products'] = $products;
        $data['projectData'] = $projectData;

        return view('mobdev', $data);
    }

    public function backToUserMode()
    {
        return redirect()->to('dashboard');
    }
}
