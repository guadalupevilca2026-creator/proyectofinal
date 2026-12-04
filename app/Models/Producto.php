<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Producto extends Model { protected $table='productos'; public $timestamps=false; protected $fillable=['codigo','nombre','categoria_id','precio','stock','descripcion']; protected $casts=['precio'=>'decimal:2','creado_en'=>'datetime']; public function detalles(){return $this->hasMany(DetalleVenta::class,'producto_id');} public function categoria(){return $this->belongsTo(Categoria::class,'categoria_id');} }
