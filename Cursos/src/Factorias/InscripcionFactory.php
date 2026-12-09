<?php
	namespace App\Factorias ;

	use App\Enumeradas\EstadoInscripcion ;
	use App\Modelos\Inscripcion ;

	abstract class InscripcionFactory {

		public static function desdeFormulario(array $datos) : Inscripcion {
			return new Inscripcion(
				(int) $datos["id_curso"],
				(int) $datos["id_usuario"],
				$datos["fecha_inscripcion"],
				$datos["fecha_finalizacion"]
			) ;
		}


		public static function desdeBaseDatos(array $fila) : Inscripcion {
			return new Inscripcion(
				(int) $fila["id_curso"],
				(int) $fila["id_usuario"],
				$fila["fecha_inscripcion"],
				$fila["fecha_finalizacion"],
				EstadoInscripcion::from($fila["estado"]),
				(int) $fila["id_inscripcion"]
			) ;
		}
	}
