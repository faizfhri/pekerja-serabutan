<?php

namespace App\Controllers;

use App\Models\User as UserModel;

class User extends BaseController
{
    public function index($userid = false)
    {
        if ($userid == false) {
            $userid = session()->get("userID");
        }

        $userModel = new UserModel(); 
        $user = $userModel->where('userid',$userid)->first();
        if ($user) {
            // echo $user['username'];
            // print_r($user);
            $data = [
                'user' => $user,
            ];
            return view("user", $data);
        }
        return redirect()->back();
    }

    public function edit() 
    {
        $model = new UserModel();
        $userid = session()->get("userID");
        $data = [
            'user' => $model->getUser($userid),
        ];

        return view('update_user', $data);
    }

    public function update() {
        helper(['form']);
        $model = new UserModel();
        $userid = session()->get("userID");

        if ($this->request->getMethod() === 'post') {
            $image = $this->request->getFile('image');
            $name = $image->getName();
            if ($image->isValid() && ! $image->hasMoved()) {
                $image->move('img/user/', $name);
            }

            $data = [
                'email' => $this->request->getPost('email'),
                'username' => $this->request->getPost('username'),
                'phone' => $this->request->getPost('phone'),
                'country' => $this->request->getPost('country'),
                'birth' => $this->request->getPost('birth'),
                'image' => $name,
            ];
            $model->updateUser($userid, $data);
            return redirect()->to('edit-user')->with('success', 'Update berhasil!');
        }
        return redirect()->to('edit-user')->with('success', 'Update gagal!');
    }
}
