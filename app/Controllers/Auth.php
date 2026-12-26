<?php 
namespace App\Controllers; 
use CodeIgniter\Controller;
use App\Models\User as UserModel;
 
class Auth extends BaseController
{
    public function index()
    {
        if (session()->get("userID")){
            return redirect()->to('get-products');
        }
        return view('login');
    } 
 
    public function login()
    {
        $session = session();
        $model = new UserModel();
        $email = $this->request->getVar('email');
        $password = md5($this->request->getVar('password'));
        $data = $model->where('email', $email)->first();
        // echo $data['email'];
        if($data){
            $pass = $data['password'];
            if($pass==$password){
                $ses_data = [
                    'userID' => $data['userid'],
                    'email'       => $data['email'],
                    'username'    => $data['username'],
                    'logged_in'   => TRUE
                ];
                $session->set($ses_data);
                return redirect()->to('/dashboard');
            }else{
                $session->setFlashdata('msg', 'Incorrect Password');
                return redirect()->to('/login');
            }
        }else{
            $session->setFlashdata('msg', 'Your Email is Not Registered');
            return redirect()->to('login');
        }
    }

    public function register(){
        $data = [];
        helper(['form']);
        if($this->request->getMethod() == 'post') {
            $model = new UserModel();
            $image = $this->request->getFile('image');
            $name = $image->getName();
            if ($image->isValid() && ! $image->hasMoved()) {
                $image->move('img/user/', $name);
            }
            $data = [
                'email'    => $this->request->getVar('email'),
                'password' => md5($this->request->getVar('password')),
                'country'  => $this->request->getVar('country'),
                'birth'    => date("Y-m-d", strtotime($this->request->getVar('birth'))),
                'phone'    => $this->request->getVar('phone'),
                'username' => $this->request->getVar('username'),
                'image' => $name,
            ];
            $model->save($data);
            return redirect()->to('/login');
        }
        return view('register',$data);
        
    }
    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/login');
    }
} 