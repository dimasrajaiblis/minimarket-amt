<?php
namespace App\Controllers;
class Reports extends BaseController {
 public function index(){
  $db=db_connect();$from=$this->request->getGet('from')?:date('Y-m-01');$to=$this->request->getGet('to')?:date('Y-m-d');
  $sales=$db->table('sales')->where('DATE(created_at) >=',$from)->where('DATE(created_at) <=',$to)->orderBy('created_at','DESC')->get()->getResultArray();
  $ids=array_column($sales,'id');$items=[];if($ids)$items=$db->table('sale_items')->select('SUM(subtotal) AS omzet, SUM(capital_price * qty) AS modal')->whereIn('sale_id',$ids)->get()->getRowArray();
  return view('reports/index',['sales'=>$sales,'from'=>$from,'to'=>$to,'omzet'=>$items['omzet']??0,'modal'=>$items['modal']??0,'profit'=>($items['omzet']??0)-($items['modal']??0)]);
 }
}
