<?php
	namespace App\Factorias ;

	use App\Modelos\Usuario ;

	abstract class UsuarioFactory {

		public static function desdeBaseDatos(array $fila) : Usuario {
			return new Usuario(
				(int) $fila["id_usuario"],
				$fila["nombre"],
				$fila["email"]
			) ;
		}
	}
