<!DOCTYPE html>
<html>
<head>
<title>Productos</title>
</head>

<body>

<h1>Productos TecnoMovil</h1>

<a href="/productos/create">
Agregar Producto
</a>


@foreach($productos as $producto)

<hr>

<p>
Nombre: {{ $producto->nombre }}
</p>

<p>
Marca: {{ $producto->marca }}
</p>

<p>
Precio: {{ $producto->precio }}
</p>

<p>
Cantidad: {{ $producto->cantidad }}
</p>


<a href="/productos/{{ $producto->id }}/edit">
Editar
</a>


<form action="/productos/{{ $producto->id }}" method="POST">

@csrf
@method('DELETE')

<button>
Eliminar
</button>

</form>


@endforeach


</body>
</html>