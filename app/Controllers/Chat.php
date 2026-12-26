<?php

namespace App\Controllers;

use App\Models\ChatModel;
use App\Models\MessageModel;

class Chat extends BaseController
{
    public function chatroom($idreceiver=false)
    {
        if (!session()->get("userID")){
            return redirect()->to('/');
        }
        if($idreceiver == false){
            $modelchat = new ChatModel();
            $data = [
                'chat' => $modelchat->getChat(),
            ];
            return view('chat',$data);
        }
        if($idreceiver == session()->get("userID")){
            return redirect()->back();
        }
        $ischat = new ChatModel();
        if(!$ischat->isChat($idreceiver)){
            $ischat->createChat($idreceiver);
        }
        $modelmsg = new MessageModel();
        $modelchat = new ChatModel();
        $data = [
            'massege' => $modelmsg->getAllMessage($idreceiver),
            'chat' => $modelchat->getChat(),
            'receiver' => $idreceiver,
            'receivername' => $modelchat->getReceiverUsername($idreceiver),
        ];
        $modelmsg->setSessionLastSend($idreceiver);

        return view('chat', $data);
    }
    public function send($idreceiver)
    {
        $modelmsg = new MessageModel();
        $modelchat = new ChatModel();
        
        // Extract the numeric part from the messageid and increment it
        $pattern = '/-(\d+)$/';
        preg_match($pattern, (session()->get('newestsend')!=null)?session()->get('newestsend')->messageid:'MS'.session()->get('userid').'R'.$idreceiver.'-0', $matches);
        $newMessageIdNumber = $matches[1] + 1;
        print_r(session()->get('newestsend'));
        $newMessageId = preg_replace($pattern, '-' . $newMessageIdNumber, (session()->get('newestsend')!=null)?session()->get('newestsend')->messageid:'MS'.session()->get('userID').'R'.$idreceiver.'-0');
        // echo session()->get('userID');
        $data = [
            'messageid' => $newMessageId,
            'message' => $this->request->getPost('message'),
            'chatid' => (session()->get('newestsend')!=null)?session()->get('newestsend')->chatid:'S'.session()->get('userID').'R'.$idreceiver,
            'time' => date('H:i:s'),
            'date' => date('Y-m-d'),
            'status' => 'unread',
        ];

        $modelmsg->insert($data);
        return redirect()->to('/chat/'.$idreceiver);
    }

}
