<?php

class AuthMiddleware
{
    public function comprobar(): bool
    {
        if (!isset($_SESSION['usuario'])) {
            echo "Acceso no autorizado";
            return false;
        }

        return true;
    }
}