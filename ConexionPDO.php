<?php
$host = 'localhost';
$puerto = 3306;
$usuario = 'root';
$password = '';
$db = 'ejemplo1';

$dsn = "mysql:host=$host;port=$puerto;dbname=$db;charset=utf8mb4";
$conexion = new PDO($dsn, $usuario, $password);

echo 'Conectado correctamente';

////////// CREAR ///////
$nombre = 'Carlos Pérez';
$email = 'carlos@ejemplo.com';

$stmt = $conexion->prepare(
    'INSERT INTO usuarios (nombre, email) VALUES (?, ?)'
);

if ($stmt->execute([$nombre, $email])) {
    printf("Usuario creado con ID: %d<br>", $conexion->lastInsertId());
} else {
    echo "Error al crear el usuario";
}

/////////// LEER ///////
$stmt = $conexion->query('SELECT * FROM usuarios');

while ($fila = $stmt->fetch()) {
    printf(
        "ID: %d, Nombre: %s, Email: %s<br>",
        $fila['id'],
        $fila['nombre'],
        $fila['email']
    );
}