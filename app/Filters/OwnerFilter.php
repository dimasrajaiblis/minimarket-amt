<?php
namespace App\Filters;
use CodeIgniter\HTTP\RequestInterface; use CodeIgniter\HTTP\ResponseInterface; use CodeIgniter\Filters\FilterInterface;
class OwnerFilter implements FilterInterface {
 public function before(RequestInterface $request, $arguments = null){if(session()->get('role') !== 'owner') return redirect()->to('/')->with('error','Fitur ini hanya dapat diakses Owner.');}
 public function after(RequestInterface $request, ResponseInterface $response, $arguments = null){}
}
