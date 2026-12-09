<?php
	namespace App\Modelos ;

	use App\Database\Database ;
	use App\Enumeradas\EstadoInscripcion ;
	use App\Factorias\InscripcionFactory ;
	use Exception ;
	use InvalidArgumentException ;
	use PDO ;

	/**
	 * Entidad de gestión. Patrón Active Record: la inscripción se guarda,
	 * se modifica y se elimina a sí misma.
	 */
	class Inscripcion {
		# Visibilidad asimétrica: se leen desde fuera, solo se modifican desde la clase.
		# Un identificador nulo significa que la inscripción todavía no está registrada.
		public private(set) ?int $id = null ;
		public private(set) EstadoInscripcion $estado = EstadoInscripcion::Activa ;

		# Hook de escritura: la fecha de finalización no puede ser anterior a la de inscripción
		public string $fechaFinalizacion {
			set {
				if ($value < $this->fechaInscripcion) :
					throw new InvalidArgumentException("La fecha de finalización no puede ser anterior a la de inscripción.") ;
				endif ;

				$this->fechaFinalizacion = $value ;
			}
		}

		# Propiedades virtuales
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

		public static function listar(?int $idUsuario = null, ?EstadoInscripcion $estado = null, ?int $idCurso = null) : array {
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
				$inscripciones[] = InscripcionFactory::desdeBaseDatos($fila) ;
			endforeach ;

			return $inscripciones ;
		}

		public static function buscar(int $id) : ?self {
			$sentencia = Database::instancia()->ejecutar("SELECT * FROM inscripcion WHERE id_inscripcion = :id", ["id" => $id]) ;
			$fila = $sentencia->fetch(PDO::FETCH_ASSOC) ;

			if ($fila === false) :
				return null ;
			endif ;

			return InscripcionFactory::desdeBaseDatos($fila) ;
		}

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
			return Usuario::buscar($this->idUsuario) ;
		}

		public function obtenerCurso() : Curso {
			return Curso::buscar($this->idCurso) ;
		}
	}
