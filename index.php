<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prueba</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<div class="contenedor">
    <h2>Formulario de Registro</h2>

    <form action="guardar.php" method="POST">

        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Correo:</label>
        <input type="email" name="correo" required>

        <label>Género:</label>
        <select name="genero" required>
            <option value="">Seleccione</option>
            <option value="Masculino">Masculino</option>
            <option value="Femenino">Femenino</option>
        </select>

        <label>Edad:</label>
        <input type="number" name="edad" required>

        <label>Carrera:</label>
        <input type="text" name="carrera" required>

        <label>Comentario:</label>
        <textarea name="comentario"></textarea>

        <button type="submit">Guardar</button>

    </form>
</div>

</body>
</html>