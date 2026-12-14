<?php
namespace App\Controllers;
use App\Models\UserModel;
class Auth extends BaseController {
 public function login(){return view('auth/login');}
 public function register(){return view('auth/register');}
 public function store(){
  $rules=['name'=>'required|min_length[3]','email'=>'required|valid_email|is_unique[users.email]','password'=>'required|min_length[8]'];
  if(!$this->validate($rules)) return view('auth/register',['validation'=>$this->validator]);
  $users=new UserModel(); $role=$users->countAllResults()===0?'owner':'employee';
  $users->insert(['name'=>$this->request->getPost('name'),'email'=>$this->request->getPost('email'),'password'=>password_hash($this->request->getPost('password'),PASSWORD_DEFAULT),'role'=>$role]);
  return redirect()->to('/login')->with('success',$role==='owner'?'Akun pertama dibuat sebagai Owner. Silakan login.':'Akun dibuat sebagai Karyawan.');
 }
 public function authenticate(){
  $user=(new UserModel())->where('email',$this->request->getPost('email'))->first();
  if(!$user || !password_verify((string)$this->request->getPost('password'),$user['password'])) return redirect()->back()->withInput()->with('error','Email atau password salah.');
  session()->regenerate(); session()->set(['user_id'=>$user['id'],'name'=>$user['name'],'role'=>$user['role']]); return redirect()->to('/');
 }
 public function logout(){session()->destroy();return redirect()->to('/login')->with('success','Anda telah logout.');}
}
