<?php
	namespace App\Factorias ;

	use App\Enumeradas\EstadoInscripcion ;
	use App\Modelos\Inscripcion ;

	abstract class InscripcionFactory {
		# Vale para una fila de la base de datos y para los datos del formulario:
		# sin "estado" la crea activa y sin "id_inscripcion" queda pendiente de guardar
		public static function crear(array $fila) : Inscripcion {
			$id = null ;

			if (isset($fila["id_inscripcion"])) :
				$id = (int) $fila["id_inscripcion"] ;
			endif ;

			return new Inscripcion(
				(int) $fila["id_curso"],
				(int) $fila["id_usuario"],
				$fila["fecha_inscripcion"],
				$fila["fecha_finalizacion"],
				EstadoInscripcion::from($fila["estado"] ?? EstadoInscripcion::Activa->value),
				$id
			) ;
		}
	}
