<?php
	namespace App\Modelos ;

	use App\Database\Database ;
	use App\Enumeradas\CategoriaCurso ;
	use App\Factorias\CursoFactory ;
	use InvalidArgumentException ;
	use PDO ;

	/**
	 * Entidad principal (Active Record).
	 */
	class Curso {
		# Estática y privada: ningún curso puede tener más plazas que esto
		private static int $limitePlazas = 500 ;

		# Privada y nula: guarda las inscripciones activas para no consultarlas dos veces
		private ?int $activas = null ;

		# Hooks de escritura: comprueban el valor antes de guardarlo
		public string $nombre {
			set {
				if (trim($value) === "") :
					throw new InvalidArgumentException("El nombre del curso es obligatorio.") ;
				endif ;

				$this->nombre = trim($value) ;
			}
		}

		public int $duracionHoras {
			set {
				if ($value <= 0) :
					throw new InvalidArgumentException("La duración debe ser mayor que cero.") ;
				endif ;

				$this->duracionHoras = $value ;
			}
		}

		public int $plazas {
			set {
				if ($value < 1 or $value > self::$limitePlazas) :
					throw new InvalidArgumentException("Las plazas deben estar entre 1 y " . self::$limitePlazas . ".") ;
				endif ;

				$this->plazas = $value ;
			}
		}

		# Propiedades virtuales: no guardan nada, se calculan al leerlas
		public string $duracionTexto {
			get => $this->duracionHoras . " horas" ;
		}

		public string $fechaInicioTexto {
			get {
				[$anio, $mes, $dia] = explode("-", $this->fechaInicio) ;

				return "$dia/$mes/$anio" ;
			}
		}

		public function __construct(
			public readonly int $id,
			string $nombre,
			public string $descripcion,
			public CategoriaCurso $categoria,
			public string $instructor,
			int $duracionHoras,
			int $plazas,
			public string $fechaInicio
		) {
			$this->nombre = $nombre ;
			$this->duracionHoras = $duracionHoras ;
			$this->plazas = $plazas ;
		}

		# Todos los cursos por orden alfabético; si llega categoría, solo los de esa categoría
		public static function obtenerTodos(?CategoriaCurso $categoria = null) : array {
			$bd = Database::instancia() ;

			if ($categoria === null) :
				$sentencia = $bd->ejecutar("SELECT * FROM curso ORDER BY nombre") ;
			else :
				$sentencia = $bd->ejecutar("SELECT * FROM curso WHERE categoria = :categoria ORDER BY nombre", ["categoria" => $categoria->value]) ;
			endif ;

			$cursos = [] ;

			foreach ($sentencia->fetchAll(PDO::FETCH_ASSOC) as $fila) :
				$cursos[] = CursoFactory::crear($fila) ;
			endforeach ;

			return $cursos ;
		}

		# Devuelve el curso, o null si no existe
		public static function obtener(int $id) : ?self {
			$sentencia = Database::instancia()->ejecutar("SELECT * FROM curso WHERE id_curso = :id", ["id" => $id]) ;
			$fila = $sentencia->fetch(PDO::FETCH_ASSOC) ;

			if ($fila === false) :
				return null ;
			endif ;

			return CursoFactory::crear($fila) ;
		}

		# Inscripciones de este curso
		public function obtenerInscripciones() : array {
			return Inscripcion::obtenerTodos(null, null, $this->id) ;
		}

		# Cuántas inscripciones tiene el curso en total y en cada estado
		public function resumenInscripciones() : array {
			$resumen = ["total" => 0, "activa" => 0, "completada" => 0, "cancelada" => 0] ;

			foreach ($this->obtenerInscripciones() as $inscripcion) :
				$resumen["total"]++ ;
				$resumen[$inscripcion->estado->value]++ ;
			endforeach ;

			return $resumen ;
		}

		public function inscripcionesActivas() : int {
			if ($this->activas === null) :
				$this->activas = $this->resumenInscripciones()["activa"] ;
			endif ;

			return $this->activas ;
		}

		# Plazas del curso menos las inscripciones activas
		public function plazasDisponibles() : int {
			return max(0, $this->plazas - $this->inscripcionesActivas()) ;
		}
	}
