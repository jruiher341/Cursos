<?php
	namespace App\Modelos ;

	use App\Database\Database ;
	use App\Enumeradas\EstadoInscripcion ;
	use App\Factorias\InscripcionFactory ;
	use Exception ;
	use InvalidArgumentException ;
	use PDO ;

	/**
	 * Entidad de gestión (Active Record): la inscripción se guarda y se elimina ella misma.
	 */
	class Inscripcion {
		# Se pueden leer desde fuera, pero solo se cambian desde esta clase.
		# Si el id es null, la inscripción aún no está guardada (está pendiente).
		public private(set) ?int $id = null ;
		public private(set) EstadoInscripcion $estado = EstadoInscripcion::Activa ;

		# No se puede terminar antes de haber empezado
		public string $fechaFinalizacion {
			set {
				if ($value < $this->fechaInscripcion) :
					throw new InvalidArgumentException("La fecha de finalización no puede ser anterior a la de inscripción.") ;
				endif ;

				$this->fechaFinalizacion = $value ;
			}
		}

		# Propiedades virtuales (se calculan al leerlas)
		public bool $pendiente {
			get => $this->id === null ;
		}

		public string $fechaInscripcionTexto {
			get {
				[$anio, $mes, $dia] = explode("-", $this->fechaInscripcion) ;

				return "$dia/$mes/$anio" ;
			}
		}

		public string $fechaFinalizacionTexto {
			get {
				[$anio, $mes, $dia] = explode("-", $this->fechaFinalizacion) ;

				return "$dia/$mes/$anio" ;
			}
		}

		public function __construct(
			public readonly int $idCurso,
			public readonly int $idUsuario,
			public readonly string $fechaInscripcion,
			string $fechaFinalizacion,
			EstadoInscripcion $estado = EstadoInscripcion::Activa,
			?int $id = null
		) {
			$this->fechaFinalizacion = $fechaFinalizacion ;
			$this->estado = $estado ;
			$this->id = $id ;
		}

		# Las más recientes primero. Todos los filtros son opcionales
		public static function obtenerTodos(?int $idUsuario = null, ?EstadoInscripcion $estado = null, ?int $idCurso = null) : array {
			$condiciones = [] ;
			$parametros = [] ;

			if ($idUsuario !== null) :
				$condiciones[] = "id_usuario = :usuario" ;
				$parametros["usuario"] = $idUsuario ;
			endif ;

			if ($estado !== null) :
				$condiciones[] = "estado = :estado" ;
				$parametros["estado"] = $estado->value ;
			endif ;

			if ($idCurso !== null) :
				$condiciones[] = "id_curso = :curso" ;
				$parametros["curso"] = $idCurso ;
			endif ;

			$sql = "SELECT * FROM inscripcion" ;

			if (count($condiciones) > 0) :
				$sql .= " WHERE " . implode(" AND ", $condiciones) ;
			endif ;

			$sql .= " ORDER BY fecha_inscripcion DESC, id_inscripcion DESC" ;

			$sentencia = Database::instancia()->ejecutar($sql, $parametros) ;
			$inscripciones = [] ;

			foreach ($sentencia->fetchAll(PDO::FETCH_ASSOC) as $fila) :
				$inscripciones[] = InscripcionFactory::crear($fila) ;
			endforeach ;

			return $inscripciones ;
		}

		# Devuelve la inscripción, o null si no existe
		public static function obtener(int $id) : ?self {
			$sentencia = Database::instancia()->ejecutar("SELECT * FROM inscripcion WHERE id_inscripcion = :id", ["id" => $id]) ;
			$fila = $sentencia->fetch(PDO::FETCH_ASSOC) ;

			if ($fila === false) :
				return null ;
			endif ;

			return InscripcionFactory::crear($fila) ;
		}

		# Si es nueva la inserta; si ya existe la actualiza
		public function guardar() : void {
			$bd = Database::instancia() ;

			if ($this->id === null) :
				$bd->ejecutar(
					"INSERT INTO inscripcion (fecha_inscripcion, fecha_finalizacion, estado, id_curso, id_usuario)
					 VALUES (:inscripcion, :finalizacion, :estado, :curso, :usuario)",
					[
						"inscripcion" => $this->fechaInscripcion,
						"finalizacion" => $this->fechaFinalizacion,
						"estado" => $this->estado->value,
						"curso" => $this->idCurso,
						"usuario" => $this->idUsuario
					]
				) ;
				$this->id = $bd->ultimoIdentificador() ;
			else :
				$bd->ejecutar(
					"UPDATE inscripcion SET fecha_finalizacion = :finalizacion, estado = :estado WHERE id_inscripcion = :id",
					[
						"finalizacion" => $this->fechaFinalizacion,
						"estado" => $this->estado->value,
						"id" => $this->id
					]
				) ;
			endif ;
		}

		# Solo se pueden borrar las canceladas
		public function eliminar() : void {
			if ($this->id === null) :
				throw new Exception("No se puede eliminar una inscripción que no está registrada.") ;
			endif ;

			if (!$this->estado->permiteEliminar()) :
				throw new Exception("Solo se pueden eliminar las inscripciones canceladas.") ;
			endif ;

			Database::instancia()->ejecutar("DELETE FROM inscripcion WHERE id_inscripcion = :id", ["id" => $this->id]) ;
			$this->id = null ;
		}

		# Cambia el estado si la transición está permitida y lo guarda
		public function cambiarEstado(EstadoInscripcion $nuevo) : void {
			if ($this->id === null) :
				throw new Exception("Primero hay que registrar la inscripción.") ;
			endif ;

			if (!$this->estado->puedeCambiarA($nuevo)) :
				throw new Exception("No se puede pasar de \"" . $this->estado->descripcion() . "\" a \"" . $nuevo->descripcion() . "\".") ;
			endif ;

			$this->estado = $nuevo ;
			$this->guardar() ;
		}

		public function obtenerUsuario() : Usuario {
			return Usuario::obtener($this->idUsuario) ;
		}

		public function obtenerCurso() : Curso {
			return Curso::obtener($this->idCurso) ;
		}
	}
