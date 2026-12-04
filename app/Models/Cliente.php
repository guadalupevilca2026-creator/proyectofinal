<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Cliente extends Model { protected $table='clientes'; public $timestamps=false; protected $fillable=['nombre','documento','telefono','email','direccion']; protected $casts=['creado_en'=>'datetime']; public function ventas(){return $this->hasMany(Venta::class,'cliente_id');} }
