<?php
namespace Config;
use CodeIgniter\Database\Config;
class Database extends Config {
 public string $filesPath = APPPATH . 'Database/';
 public string $defaultGroup = 'default';
 public array $default = [
  'DSN'=>'','hostname'=>'localhost','username'=>'root','password'=>'','database'=>'minimarket_amt',
  'DBDriver'=>'MySQLi','DBPrefix'=>'','pConnect'=>false,'DBDebug'=>true,'charset'=>'utf8mb4',
  'DBCollat'=>'utf8mb4_unicode_ci','swapPre'=>'','encrypt'=>false,'compress'=>false,
  'strictOn'=>true,'failover'=>[],'port'=>3306,'foreignKeys'=>true,'busyTimeout'=>1000,'dateFormat'=>[
   'date'=>'Y-m-d','datetime'=>'Y-m-d H:i:s','time'=>'H:i:s'
  ]
 ];
}
