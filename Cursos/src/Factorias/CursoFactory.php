<?php
	namespace App\Factorias ;

	use App\Enumeradas\CategoriaCurso ;
	use App\Modelos\Curso ;

	abstract class CursoFactory {
		# Convierte una fila de la tabla curso en un objeto Curso
		public static function crear(array $fila) : Curso {
			return new Curso(
				(int) $fila["id_curso"],
				$fila["nombre"],
				$fila["descripcion"],
				CategoriaCurso::from($fila["categoria"]),
				$fila["instructor"],
				(int) $fila["duracion_horas"],
				(int) $fila["plazas"],
				$fila["fecha_inicio"]
			) ;
		}
	}
