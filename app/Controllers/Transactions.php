<?php
namespace App\Controllers;
use App\Models\ProductModel; use App\Models\SaleModel; use App\Models\SaleItemModel;
class Transactions extends BaseController {
 public function index(){return view('transactions/index',['sales'=>(new SaleModel())->orderBy('id','DESC')->findAll(100)]);}
 public function new(){return view('transactions/new',['products'=>(new ProductModel())->where('stock >',0)->findAll()]);}
 public function save(){
  $items=$this->request->getPost('items');if(!is_array($items)||count($items)===0)return redirect()->back()->with('error','Pilih minimal satu barang.');
  $db=db_connect();$db->transBegin();$pm=new ProductModel();$total=0;$prepared=[];
  foreach($items as $productId=>$qty){$qty=(int)$qty;if($qty<=0)continue;$p=$pm->find((int)$productId);if(!$p||$p['stock']<$qty){$db->transRollback();return redirect()->back()->with('error','Stok barang tidak mencukupi.');}$subtotal=(float)$p['selling_price']*$qty;$total+=$subtotal;$prepared[]=['product'=>$p,'qty'=>$qty,'subtotal'=>$subtotal];}
  if(!$prepared){$db->transRollback();return redirect()->back()->with('error','Jumlah barang tidak valid.');}
  $invoice='INV-'.date('YmdHis').'-'.random_int(100,999);$saleId=(new SaleModel())->insert(['invoice'=>$invoice,'user_id'=>session('user_id'),'total'=>$total,'created_at'=>date('Y-m-d H:i:s')],true);
  $im=new SaleItemModel();foreach($prepared as $line){$p=$line['product'];$im->insert(['sale_id'=>$saleId,'product_id'=>$p['id'],'product_name'=>$p['name'],'qty'=>$line['qty'],'price'=>$p['selling_price'],'capital_price'=>$p['capital_price'],'subtotal'=>$line['subtotal']]);$pm->update($p['id'],['stock'=>$p['stock']-$line['qty']]);}
  if(!$db->transStatus()){$db->transRollback();return redirect()->back()->with('error','Transaksi gagal disimpan.');}$db->transCommit();return redirect()->to('/transactions/receipt/'.$saleId);
 }
 public function receipt($id){$sale=(new SaleModel())->find($id);if(!$sale)return redirect()->to('/transactions');return view('transactions/receipt',['sale'=>$sale,'items'=>(new SaleItemModel())->where('sale_id',$id)->findAll()]);}
}
