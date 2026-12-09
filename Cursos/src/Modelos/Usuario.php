<?php
	namespace App\Modelos ;

	use App\Database\Database ;
	use App\Factorias\UsuarioFactory ;
	use InvalidArgumentException ;
	use PDO ;

	/**
	 * Usuario que se inscribe en los cursos. Patrón Active Record.
	 */
	class Usuario {
		public string $nombre {
			set {
				$limpio = trim($value) ;

				if ($limpio === "") :
					throw new InvalidArgumentException("El nombre del usuario es obligatorio.") ;
				endif ;

				$this->nombre = $limpio ;
			}
		}

		public string $email {
			set {
				if (count(explode("@", $value)) !== 2) :
					throw new InvalidArgumentException("El correo electrónico no es válido.") ;
				endif ;

				$this->email = strtolower($value) ;
			}
		}

		# Propiedad virtual: primera palabra del nombre
		public string $primerNombre {
			get => explode(" ", $this->nombre)[0] ;
		}

		public function __construct(public readonly int $id, string $nombre, string $email) {
			$this->nombre = $nombre ;
			$this->email = $email ;
		}

		public static function listar() : array {
			$sentencia = Database::instancia()->ejecutar("SELECT * FROM usuario ORDER BY nombre") ;
			$usuarios = [] ;

			foreach ($sentencia->fetchAll(PDO::FETCH_ASSOC) as $fila) :
				$usuarios[] = UsuarioFactory::desdeBaseDatos($fila) ;
			endforeach ;

			return $usuarios ;
		}


		public static function buscar(int $id) : ?self {
			$sentencia = Database::instancia()->ejecutar("SELECT * FROM usuario WHERE id_usuario = :id", ["id" => $id]) ;
			$fila = $sentencia->fetch(PDO::FETCH_ASSOC) ;

			if ($fila === false) :
				return null ;
			endif ;

			return UsuarioFactory::desdeBaseDatos($fila) ;
		}
	}
