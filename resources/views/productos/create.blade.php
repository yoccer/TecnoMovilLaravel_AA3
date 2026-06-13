<!DOCTYPE html>
<html>
<head>
    <title>Agregar Producto</title>
</head>
<body>

<h1>Agregar Producto</h1>

<form action="/productos" method="POST">

@csrf

<label>Nombre:</label>
<input type="text" name="nombre">

<br>

<label>Marca:</label>
<input type="text" name="marca">

<br>

<label>Precio:</label>
<input type="number" name="precio">

<br>

<label>Cantidad:</label>
<input type="number" name="cantidad">

<br><br>

<button type="submit">
Guardar Producto
</button>

</form>

</body>
</html>