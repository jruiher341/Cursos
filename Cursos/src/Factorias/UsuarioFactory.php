<?php
	namespace App\Factorias ;

	use App\Modelos\Usuario ;

	abstract class UsuarioFactory {
		# Convierte una fila de la tabla usuario en un objeto Usuario
		public static function crear(array $fila) : Usuario {
			return new Usuario(
				(int) $fila["id_usuario"],
				$fila["nombre"],
				$fila["email"]
			) ;
		}
	}
