<?php
namespace App\Models;
use CodeIgniter\Model;
class SaleModel extends Model {protected $table='sales';protected $primaryKey='id';protected $allowedFields=['invoice','user_id','total','created_at'];protected $useTimestamps=false;}
