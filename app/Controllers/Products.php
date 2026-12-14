<?php
namespace App\Controllers;
use App\Models\ProductModel;
class Products extends BaseController {
 public function index(){ $m=new ProductModel();$products=$m->orderBy('name')->findAll(); if(session('role')!=='owner') foreach($products as &$p) unset($p['capital_price']); return view('products/index',['products'=>$products]); }
 public function new(){return view('products/form',['product'=>null]);}
 public function create(){return $this->saveProduct();}
 public function edit($id){$p=(new ProductModel())->find($id);if(!$p) return redirect()->to('/products')->with('error','Barang tidak ditemukan.');return view('products/form',['product'=>$p]);}
 public function update($id){return $this->saveProduct($id);}
 private function saveProduct($id=null){
  $rules=['code'=>'required','name'=>'required','stock'=>'required|integer|greater_than_equal_to[0]','selling_price'=>'required|decimal|greater_than[0]','capital_price'=>'required|decimal|greater_than_equal_to[0]'];
  if(!$this->validate($rules)) return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());
  $data=['code'=>$this->request->getPost('code'),'name'=>$this->request->getPost('name'),'stock'=>$this->request->getPost('stock'),'expired_at'=>$this->request->getPost('expired_at')?:null,'selling_price'=>$this->request->getPost('selling_price'),'capital_price'=>$this->request->getPost('capital_price')];
  $m=new ProductModel();$id?$m->update($id,$data):$m->insert($data);return redirect()->to('/products')->with('success','Data barang berhasil disimpan.');
 }
 public function delete($id){(new ProductModel())->delete($id);return redirect()->to('/products')->with('success','Barang dihapus.');}
}
