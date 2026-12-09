<?php
	namespace App\Enumeradas ;

	enum CategoriaCurso : string {
		case Programacion = "programacion" ;
		case BasesDatos = "bases_datos" ;
		case Redes = "redes" ;
		case Ciberseguridad = "ciberseguridad" ;
		case Diseno = "diseno" ;

		public function descripcion() : string {
			return match ($this) {
				self::Programacion => "Programación",
				self::BasesDatos => "Bases de datos",
				self::Redes => "Redes",
				self::Ciberseguridad => "Ciberseguridad",
				self::Diseno => "Diseño"
			} ;
		}

		 //Bootstrap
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
