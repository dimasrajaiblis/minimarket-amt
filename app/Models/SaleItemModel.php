<?php
namespace App\Models;
use CodeIgniter\Model;
class SaleItemModel extends Model {protected $table='sale_items';protected $primaryKey='id';protected $allowedFields=['sale_id','product_id','product_name','qty','price','capital_price','subtotal'];}
