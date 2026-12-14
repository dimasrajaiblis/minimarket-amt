<?php
namespace App\Controllers;
class Dashboard extends BaseController {
 public function index(){
  $db=db_connect(); $data=['productCount'=>$db->table('products')->countAllResults(),'saleCount'=>$db->table('sales')->countAllResults(),'todayTotal'=>$db->table('sales')->selectSum('total')->where('DATE(created_at)',date('Y-m-d'))->get()->getRow()->total ?? 0];
  return view('dashboard',$data);
 }
}
