<?php namespace App\Models;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;
 
class ProductModel extends Model
{
    protected $table      = 'product';
    protected $primaryKey = 'ProductID';
    protected $allowedFields = ['SellerID', 'CategoryID', 'productName', 'price', 'description', 'image'];

    public function getProduct($id ) {
        if ($id === false) {
            return $this->findAll();
        } else {
            return $this->where('ProductID', $id)->first();
        }
    }
}