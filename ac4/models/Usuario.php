<?php

class Usuario
{
	public function obtenerUsuarios():array {
		return [
			['id' => 1, 'nombre' => 'Juan', 'telf' => '123456789'],
            ['id' => 2, 'nombre' => 'María', 'telf' => '987654321'],
            ['id' => 3, 'nombre' => 'Pedro', 'telf' => '456789123']
        ];
	}
}
?>