<?php namespace App\Models;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\HTTP\Message;
use CodeIgniter\Model;
 
class ChatModel extends Model{
    protected $table      = 'chat';
    protected $primaryKey = 'chatid';
    protected $allowedFields = ['chatid', 'receiverid', 'senderid'];
    public function getChat(){
        $userid = session()->get('userID');
        $this->select('message.*');
        $this->select('user.*');
        $this->select('chat.chatid');
        $this->join('message', 'message.chatid = chat.chatid', 'left');
        $this->join("(
        SELECT 
            chat.chatid,
            MAX(CONCAT(message.date, ' ', message.time)) AS max_datetime,
            chat.senderid
        FROM 
            chat
        LEFT JOIN 
            message ON message.chatid = chat.chatid
        WHERE 
            chat.chatid LIKE '%R".$userid."'
        GROUP BY 
            chat.chatid, chat.senderid
        ) max_dates", 'message.chatid = max_dates.chatid', 'left');
        $this->join('user', 'user.userid = chat.senderid', 'right');
        $this->where('chat.chatid LIKE "%R' . $userid.'" AND message.messageid IS NULL');
        $this->orWhere("chat.chatid LIKE '%R".$userid."' AND CONCAT(message.date, ' ', message.time) = max_dates.max_datetime");
        $this->orderBy('message.date', 'DESC');
        $this->orderBy('message.time', 'DESC');

        return $this->get()->getResult();
    }
    public function getReceiverUsername($receiver){
        $userid = session()->get('userID');
        $this->select('user.*');
        $this->join('user', 'chat.receiverid = user.userid', 'inner');
        $this->where('chat.chatid =', 'S' . $userid.'R'.$receiver);
        return $this->first();
    }
    public function createChat($receiver){
        $userid = session()->get('userID');
        $data1 = [
            'chatid' => 'S'.$userid.'R'.$receiver,
            'senderid' => $userid,
            'receiverid' => $receiver,
        ];
        $this->insert($data1);
        $data2 = [
            'chatid' => 'S'.$receiver.'R'.$userid,
            'senderid' => $receiver,
            'receiverid' => $userid,
        ];
        $this->insert($data2);
        return;
    }
    public function isChat($receiver){
        $userid = session()->get('userID');
        $this->select('*');
        $this->where('chatid =', 'S' . $userid.'R'.$receiver);
        return ($this->countAllResults()>0);
    }
}