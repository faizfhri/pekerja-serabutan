<?php namespace App\Models;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;
 
class ReviewModel extends Model
{
    protected $table      = 'reviews';
    protected $primaryKey = 'reviewID';
    protected $allowedFields = ['ProductID', 'UserID', 'review', 'rating'];

    public function getReview($id) {
        if ($id === false) {
            return $this->findAll();
        } else {
            return $this->where('ReviewID', $id)->first();
        }
    }

    public function getReviewByProduct($ProductID) {
        return $this->select('reviews.*, user.username, user.image')
            ->join('user', 'reviews.UserID = user.UserID')
            ->where('reviews.productID', $ProductID)
            ->findAll();
    }
}