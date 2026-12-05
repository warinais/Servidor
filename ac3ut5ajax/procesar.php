<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $telefono = trim($_POST['telefono']);
    if($telefono === ''){
        echo "<p style='color: red;'>El número es obligatorio.</p>";
    } elseif(!preg_match('/^[0-9]{9}$/', $telefono)){
        echo "<p style='color: red;'>El número de teléfono no es válido.</p>";
    } else {
        echo "<p style='color: green;'>Hola, el número de teléfono introducido es: " . htmlspecialchars($telefono) . "!</p>";
    }
}
?>
