<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_FILES['archivo']['name'];
    $temporal = $_FILES['archivo']['tmp_name']; //nombre temporal que le asigna php
    $ruta = "uploads/".$nombre;

    $maximo = 2 * 1024 * 1024 ;

    if($_FILES['archivo']['size'] > $maximo){
        // die('El archivo super el limite de 2MB');
        echo "El archivo supera el limite de 2MB";
        return;
    }

    if (move_uploaded_file($temporal,$ruta)) {
        echo "Se movio el archivo";
        echo "<br>";
        echo"Nombre: " . $_FILES['archivo']['name'];
        echo "<br>";
        echo"Tipo: " . $_FILES['archivo']['type'];
        echo "<br>";
        echo"Peso: " . $_FILES['archivo']['size'];
        echo "<br>";
        echo"Nombre temporal: " . $_FILES['archivo']['tmp_name'];
    }else{
        echo "Error en la carga del archivo";
    }
}