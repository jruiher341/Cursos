<?php
	namespace App\Enumeradas ;

	# Los valores son los mismos que se guardan en la base de datos
	enum EstadoInscripcion : string {
		case Activa = "activa" ;
		case Completada = "completada" ;
		case Cancelada = "cancelada" ;

		# Texto que se enseña al usuario
		public function descripcion() : string {
			return match ($this) {
				self::Activa => "Inscripción en curso",
				self::Completada => "Curso completado",
				self::Cancelada => "Inscripción anulada"
			} ;
		}

		# Clase de Bootstrap para la etiqueta (badge)
		public function color() : string {
			return match ($this) {
				self::Activa => "text-bg-success",
				self::Completada => "text-bg-primary",
				self::Cancelada => "text-bg-danger"
			} ;
		}

		# Texto del botón que lleva a este estado
		public function accion() : string {
			return match ($this) {
				self::Activa => "Reactivar",
				self::Completada => "Completar",
				self::Cancelada => "Cancelar"
			} ;
		}

		# Solo una inscripción activa puede cambiar de estado
		public function transicionesPermitidas() : array {
			return match ($this) {
				self::Activa => [self::Completada, self::Cancelada],
				self::Completada, self::Cancelada => []
			} ;
		}

		public function puedeCambiarA(EstadoInscripcion $nuevo) : bool {
			return in_array($nuevo, $this->transicionesPermitidas(), true) ;
		}

		# Solo se pueden eliminar las canceladas
		public function permiteEliminar() : bool {
			return $this === self::Cancelada ;
		}
	}
