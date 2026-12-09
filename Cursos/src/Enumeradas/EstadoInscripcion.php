<?php
	namespace App\Enumeradas ;

	enum EstadoInscripcion : string {
		case Activa = "activa" ;
		case Completada = "completada" ;
		case Cancelada = "cancelada" ;

		public function descripcion() : string {
			return match ($this) {
				self::Activa => "Inscripción en curso",
				self::Completada => "Curso completado",
				self::Cancelada => "Inscripción anulada"
			} ;
		}

		public function color() : string {
			return match ($this) {
				self::Activa => "text-bg-success",
				self::Completada => "text-bg-primary",
				self::Cancelada => "text-bg-danger"
			} ;
		}

		public function accion() : string {
			return match ($this) {
				self::Activa => "Reactivar",
				self::Completada => "Completar",
				self::Cancelada => "Cancelar"
			} ;
		}

		public function transicionesPermitidas() : array {
			return match ($this) {
				self::Activa => [self::Completada, self::Cancelada],
				self::Completada, self::Cancelada => []
			} ;
		}

		public function puedeCambiarA(EstadoInscripcion $nuevo) : bool {
			return in_array($nuevo, $this->transicionesPermitidas(), true) ;
		}

		public function permiteEliminar() : bool {
			return $this === self::Cancelada ;
		}
	}
