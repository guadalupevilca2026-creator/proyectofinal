<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DetalleVenta extends Model { protected $table='detalle_ventas'; public $timestamps=false; protected $fillable=['venta_id','producto_id','cantidad','precio','subtotal']; protected $casts=['precio'=>'decimal:2','subtotal'=>'decimal:2']; public function venta(){return $this->belongsTo(Venta::class,'venta_id');} public function producto(){return $this->belongsTo(Producto::class,'producto_id');} }
