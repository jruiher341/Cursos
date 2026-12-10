<?php
	namespace App\Enumeradas ;

	# Los valores son los mismos que se guardan en la base de datos
	enum CategoriaCurso : string {
		case Programacion = "programacion" ;
		case BasesDatos = "bases_datos" ;
		case Redes = "redes" ;
		case Ciberseguridad = "ciberseguridad" ;
		case Diseno = "diseno" ;

		# Texto que se enseña al usuario
		public function descripcion() : string {
			return match ($this) {
				self::Programacion => "Programación",
				self::BasesDatos => "Bases de datos",
				self::Redes => "Redes",
				self::Ciberseguridad => "Ciberseguridad",
				self::Diseno => "Diseño"
			} ;
		}

		# Clase de Bootstrap para la etiqueta (badge)
		public function color() : string {
			return match ($this) {
				self::Programacion => "text-bg-primary",
				self::BasesDatos => "text-bg-info",
				self::Redes => "text-bg-secondary",
				self::Ciberseguridad => "text-bg-danger",
				self::Diseno => "text-bg-warning"
			} ;
		}
	}
