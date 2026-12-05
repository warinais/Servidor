<?php

require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController{
	public function index():void{
		$modelo = new Usuario();
		$usuarios = $modelo->obtenerUsuarios();
		require __DIR__.'/../views/usuarios.php';
	}
}

?>