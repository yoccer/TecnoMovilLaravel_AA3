<h1>Editar Producto</h1>


<form action="/productos/{{ $producto->id }}" method="POST">




<input 
name="nombre" 
value="{{ $producto->nombre }}">


<input 
name="marca" 
value="{{ $producto->marca }}">


<input 
name="precio" 
value="{{ $producto->precio }}">


<input 
name="cantidad" 
value="{{ $producto->cantidad }}">


<button>
Actualizar
</button>


</form>