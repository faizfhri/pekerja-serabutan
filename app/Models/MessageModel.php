<?php namespace App\Models;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;
 
class MessageModel extends Model{
    protected $table      = 'message';
    protected $primaryKey = 'messageid';
    protected $allowedFields = ['messageid', 'message', 'chatid', 'time', 'date','status'];
    public function getAllMessage($receiverid) {
        $userid = session()->get('userID');
        $this->select('message.*');
        $this->select('chat.*');
        $this->select('user.username');
        // $this->from('message');
        $this->join('chat', 'chat.chatid = message.chatid', 'inner');
        $this->join('user', 'chat.senderid = user.userid', 'inner');
        $this->groupStart();
        $this->where('chat.senderid', $userid);
        $this->where('chat.receiverid', $receiverid);
        $this->groupEnd();
        $this->orGroupStart();
        $this->where('chat.senderid', $receiverid);
        $this->where('chat.receiverid', $userid);
        $this->groupEnd();
        $this->orderBy('message.date', 'ASC');
        $this->orderBy('message.time', 'ASC');
        $query = $this->get();

        return $query->getResult();
    }
    public function setSessionLastSend($receiverid) {
        $userid = session()->get('userID');
        $this->select('message.messageid');
        $this->select('message.chatid');
        $this->join('chat', 'chat.chatid = message.chatid', 'inner');
        $this->where('chat.senderid', $userid);
        $this->where('chat.receiverid', $receiverid);
        $this->orderBy('message.date', 'DESC');
        $this->orderBy('message.time', 'DESC');
        $this->orderBy('message.messageid', 'DESC');
        $lastsend = $this->get()->getRow();
        if ($lastsend) {
            // echo "SQL Query Result: ";
            // print_r($lastsend);
            session()->set('newestsend', $lastsend);
            return $lastsend;
        }
        session()->set('newestsend',null);
        
    }
}