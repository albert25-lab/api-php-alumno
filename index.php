<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$alumno = [
    'matricula' => '18328714',
    'nombre' => 'Luis Alberto Peñaira Santiago',
    'edad' => 29,
    'correo' => '18328714@uagro.mx',
    'semestre' => '5°'
];

echo json_encode($alumno, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

?>