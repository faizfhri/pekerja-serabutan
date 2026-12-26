<?php namespace App\Models;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;
 
class User extends Model
{
    protected $table = 'user';
    protected $primaryKey = 'userid';

    protected $allowedFields = ['userid','email','username', 'password','phone', 'country', 'birth', 'image'];

    public function getUser($id ) {
        if ($id === false) {
            return $this->findAll();
        } else {
            return $this->where('userid', $id)->first();
        }
    }

    public function updateUser($id, $data) {
        return $this->update($id, $data);
    }
}