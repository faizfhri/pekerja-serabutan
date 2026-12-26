<?php namespace App\Models;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;
 
class ProjectModel extends Model
{
    protected $table      = 'project';
    protected $primaryKey = 'ProjectID';
    protected $allowedFields = ['UserID', 'SellerID', 'ProductID', 'status'];

    public function getProject($id ) {
        if ($id === false) {
            return $this->findAll();
        } else {
            return $this->where('ProjectID', $id)->first();
        }
    }

    public function getByProjects($sellerID,$status)
    {
        return $this->select('project.*, product.productName, product.price, user.username')
            ->join('product', 'product.ProductID = project.ProductID')->join('user','project.UserID = user.userid')
            ->where('project.SellerID', $sellerID)
            ->where('project.status', $status) 
            ->findAll();
    }

    public function updateProjectStatus($projectID, $status)
    {
        $this->set(['status' => $status])->where('ProjectID', $projectID)->update();
    }

    // ProjectModel.php

public function getProjectDetails($projectID)
{
    // $status = "Waiting For Seller";
    return $this->select('project.*, product.productName, product.price, seller.namaToko, user.username')
        ->join('product', 'product.ProductID = project.ProductID')
        ->join('seller', 'seller.SellerID = project.SellerID')
        ->join('user', 'user.userid = project.UserID')
        ->where('project.ProjectID', $projectID)
        ->first(); // Use first() to retrieve the result as an array
}


    public function getProjectIDbyUserID(){
        $session = session();
        $userID = $session->get('userID');
        return $this->select('project.ProjectID')->where('userID', $userID)->first();
    }

    public function updateProject($id, $data) {
        return $this->update($id, $data);
    }

    public function getProjectCountByUserID($userID)
    {
        return $this->where('UserID', $userID)
                ->where('status !=', 'Completed')
                ->countAllResults();
    }
}
