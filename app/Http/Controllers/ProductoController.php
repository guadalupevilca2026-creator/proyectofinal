<?php
namespace App\Http\Controllers;
use App\Models\{Producto,Categoria}; use Illuminate\Http\Request; use Illuminate\Validation\Rule;
class ProductoController extends Controller {
 public function index(Request $r){$productos=Producto::with('categoria')->when($r->q,fn($q,$v)=>$q->where(fn($w)=>$w->where('nombre','like',"%$v%")->orWhere('codigo','like',"%$v%")))->orderByDesc('creado_en')->paginate(10)->withQueryString();return view('productos.index',compact('productos'));}
 public function create(){return view('productos.form',['producto'=>new Producto,'categorias'=>Categoria::orderBy('nombre')->get()]);}
 public function store(Request $r){$d=$r->validate(['codigo'=>'nullable|string|max:50|unique:productos,codigo','nombre'=>'required|string|max:150','categoria_id'=>'nullable|exists:categorias,id','descripcion'=>'nullable|string','precio'=>'required|numeric|min:0','stock'=>'required|integer|min:0']);Producto::create($d);return redirect()->route('productos.index')->with('success','Producto registrado correctamente.');}
 public function edit(Producto $producto){return view('productos.form',['producto'=>$producto,'categorias'=>Categoria::orderBy('nombre')->get()]);}
 public function update(Request $r,Producto $producto){$d=$r->validate(['codigo'=>['nullable','string','max:50',Rule::unique('productos','codigo')->ignore($producto->id)],'nombre'=>'required|string|max:150','categoria_id'=>'nullable|exists:categorias,id','descripcion'=>'nullable|string','precio'=>'required|numeric|min:0','stock'=>'required|integer|min:0']);$producto->update($d);return redirect()->route('productos.index')->with('success','Producto actualizado.');}
 public function destroy(Producto $producto){if($producto->detalles()->exists())return back()->with('error','No se puede eliminar: el producto aparece en ventas.');$producto->delete();return back()->with('success','Producto eliminado.');}
}
