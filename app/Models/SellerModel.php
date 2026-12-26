<?php namespace App\Models;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;
 
class SellerModel extends Model
{
    protected $table = 'seller';
    protected $primaryKey = 'SellerID';
    protected $allowedFields = ['UserID', 'namaToko', 'income', 'image'];

    public function getSeller($id ) {
        if ($id === false) {
            return $this->findAll();
        } else {
            return $this->where('SellerID', $id)->first();
        }
    }

    public function getSellerByUserID($userID)
    {
        return $this->where('UserID', $userID)->first();
    }

    public function getSellerByProductID($ProductID)
    {
        return $this->where('ProductID', $ProductID)->first();
    }
}