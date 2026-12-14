<?php
//A cada variable le asignamos los datos de nuestra base de datos 
$host = 'localhost:3306';
$usuario = 'root';
$password = '';
$db = 'ejemplo1';

// Creamos la conexion 
$conexion = mysqli_connect($host, $usuario, $password, $db);

// Verificar la conexion 
if (!$conexion) {
    die('Error de conexión: ' . mysqli_connect_error());
}

//Imprimir si la conexion fue hecha correctamente 
echo 'Conectado correctamente';

////////// CREAR ///////
$nombre = 'Carlos Pérez';
$email = 'carlos@ejemplo.com';
//Primero creamos una variable que va guardar la setencia SQL que se va ejecutar 
$stmt = mysqli_prepare($conexion, 'INSERT INTO usuarios (nombre, email) VALUES (?, ?)'); // La funcion prepare se utiliza para preparar una setencia SQL 
mysqli_stmt_bind_param($stmt, 'ss', $nombre, $email); // Esta funcion sirve asignarle el orden en el cual va guardar de acuerdo a la sentencia SQL
if (mysqli_stmt_execute($stmt)) {  //Este if ejecuta la sentencia SQL la cual va indicar si fue ejecutada correctamente o no
    printf("Usuario creado con ID: %d<br>", mysqli_insert_id($conexion));
} else {
    echo "Error al crear el usuario";
}

/////////// LEER ///////
$resultado = mysqli_query($conexion, 'SELECT * FROM usuarios'); // Esta funcion sirve para ejecutar la sentencia SQL y guardar el resultado en una variable
if ($resultado) { // Este if sirve para verificar si la sentencia SQL fue ejecutada correctamente
    while ($fila = mysqli_fetch_assoc($resultado)) { // Esta funcion sirve para recorrer el resultado de la sentencia SQL y guardar cada fila en una variable
        printf("ID: %d, Nombre: %s, Email: %s<br>", $fila['id'], $fila['nombre'], $fila['email']); // Esta funcion sirve para imprimir los datos de cada fila
    }
} else {
    echo "Error al leer los usuarios";
}


//////////// ELIMINAR ///////
$id = 1; // ID del usuario que queremos eliminar
$stmt = mysqli_prepare($conexion, 'DELETE FROM usuarios WHERE id = ?'); // Escribimos la sentencia SQL para eliminar el usuario con el ID especificado
mysqli_stmt_bind_param($stmt, 'i', $id); // Asignamos el valor del ID a la sentencia SQL
if (mysqli_stmt_execute($stmt)) { // Ejecutamos la sentencia SQL
    echo "Usuario eliminado correctamente";
} else {
    echo "Error al eliminar el usuario";
}

////////// ACTUALIZAR ///////
$id = 2; // ID del usuario que queremos actualizar
$nombre = 'Juan Pérez'; // Nuevo nombre del usuario
$stmt = mysqli_prepare($conexion, 'UPDATE usuarios SET nombre = ? WHERE id = ?'); // Escribimos la sentencia SQL para actualizar el nombre del usuario con el ID especificado
mysqli_stmt_bind_param($stmt, 'si', $nombre, $id); // Asignamos los valores del nombre y del ID a la sentencia SQL
if (mysqli_stmt_execute($stmt)) { // Ejecutamos la sentencia SQL
    echo "Usuario actualizado correctamente";
} else {
    echo "Error al actualizar el usuario";
}   
