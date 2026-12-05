<?php

require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController{

    //Mostrar todos los usuarios
    public function index(): void{
        $modelo = new Usuario();
        $usuarios = $modelo->obtenerUsuarios();
        require __DIR__ . '/../views/usuarios.php';
    }

    //Mostrar un usuario por su ID
    public function mostrar(int $id): void{
        if ($id <= 0) {
            echo "ID no válido";
            return;
        }

        $modelo = new Usuario();
        $usuarios = $modelo->obtenerUsuarios();

        foreach ($usuarios as $u) {
            if ($u['id'] === $id) {
                echo "Nombre: " . htmlspecialchars($u['nombre']);
                return;
            }
        }

        echo "Usuario no encontrado";
    }

    // Crear un nuevo usuario
    public function crear(): void{
        $nombre = trim($_POST['nombre'] ?? '');
        $telf = trim($_POST['telf'] ?? '');

        if ($nombre == '' || !preg_match('/^[0-9]{9}$/', $telf)) {
            echo "Datos incorrectos";
            return;
        }

        echo "Usuario validado correctamente";
    }
}