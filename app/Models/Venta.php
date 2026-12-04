<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Venta extends Model { protected $table='ventas'; public $timestamps=false; protected $fillable=['cliente_id','usuario_id','total','fecha']; protected $casts=['fecha'=>'datetime','total'=>'decimal:2']; public function cliente(){return $this->belongsTo(Cliente::class,'cliente_id');} public function usuario(){return $this->belongsTo(User::class,'usuario_id');} public function detalles(){return $this->hasMany(DetalleVenta::class,'venta_id');} }
