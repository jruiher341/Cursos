<?php
	namespace App\Modelos ;

	use App\Database\Database ;
	use App\Enumeradas\CategoriaCurso ;
	use App\Enumeradas\EstadoInscripcion ;
	use App\Factorias\CursoFactory ;
	use InvalidArgumentException ;
	use PDO ;


	class Curso {
		# Propiedad estática y privada: máximo de plazas de un curso
		private static int $limitePlazas = 500 ;

		# Propiedad privada y nula: guarda el nº de inscripciones activas una vez consultado
		private ?int $activas = null ;

		# Hooks de escritura: validan el valor antes de guardarlo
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


		public static function listar(?CategoriaCurso $categoria = null) : array {
			$bd = Database::instancia() ;

			if ($categoria === null) :
				$sentencia = $bd->ejecutar("SELECT * FROM curso ORDER BY nombre") ;
			else :
				$sentencia = $bd->ejecutar("SELECT * FROM curso WHERE categoria = :categoria ORDER BY nombre", ["categoria" => $categoria->value]) ;
			endif ;

			$cursos = [] ;

			foreach ($sentencia->fetchAll(PDO::FETCH_ASSOC) as $fila) :
				$cursos[] = CursoFactory::desdeBaseDatos($fila) ;
			endforeach ;

			return $cursos ;
		}

		public static function buscar(int $id) : ?self {
			$sentencia = Database::instancia()->ejecutar("SELECT * FROM curso WHERE id_curso = :id", ["id" => $id]) ;
			$fila = $sentencia->fetch(PDO::FETCH_ASSOC) ;

			if ($fila === false) :
				return null ;
			endif ;

			return CursoFactory::desdeBaseDatos($fila) ;
		}

		public function inscripcionesActivas() : int {
			if ($this->activas === null) :
				$sentencia = Database::instancia()->ejecutar(
					"SELECT COUNT(*) FROM inscripcion WHERE id_curso = :curso AND estado = :estado",
					["curso" => $this->id, "estado" => EstadoInscripcion::Activa->value]
				) ;
				$this->activas = (int) $sentencia->fetchColumn(0) ;
			endif ;

			return $this->activas ;
		}

		public function plazasDisponibles() : int {
			return max(0, $this->plazas - $this->inscripcionesActivas()) ;
		}

		public function contarInscripciones(EstadoInscripcion $estado) : int {
			$sentencia = Database::instancia()->ejecutar(
				"SELECT COUNT(*) FROM inscripcion WHERE id_curso = :curso AND estado = :estado",
				["curso" => $this->id, "estado" => $estado->value]
			) ;

			return (int) $sentencia->fetchColumn(0) ;
		}
	}
