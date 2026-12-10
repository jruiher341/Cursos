<?php
	namespace App\Modelos ;

	use App\Database\Database ;
	use App\Factorias\UsuarioFactory ;
	use InvalidArgumentException ;
	use PDO ;

	class Usuario {
		public string $nombre {
			set {
				if (trim($value) === "") :
					throw new InvalidArgumentException("El nombre del usuario es obligatorio.") ;
				endif ;

				$this->nombre = trim($value) ;
			}
		}

		public string $email {
			set {
				# Un correo tiene que llevar exactamente una arroba
				if (count(explode("@", $value)) !== 2) :
					throw new InvalidArgumentException("El correo electrónico no es válido.") ;
				endif ;

				$this->email = strtolower($value) ;
			}
		}

		# Propiedad virtual: la primera palabra del nombre
		public string $primerNombre {
			get => explode(" ", $this->nombre)[0] ;
		}

		public function __construct(public readonly int $id, string $nombre, string $email) {
			$this->nombre = $nombre ;
			$this->email = $email ;
		}

		public static function obtenerTodos() : array {
			$sentencia = Database::instancia()->ejecutar("SELECT * FROM usuario ORDER BY nombre") ;
			$usuarios = [] ;

			foreach ($sentencia->fetchAll(PDO::FETCH_ASSOC) as $fila) :
				$usuarios[] = UsuarioFactory::crear($fila) ;
			endforeach ;

			return $usuarios ;
		}

		# Devuelve el usuario, o null si no existe
		public static function obtener(int $id) : ?self {
			$sentencia = Database::instancia()->ejecutar("SELECT * FROM usuario WHERE id_usuario = :id", ["id" => $id]) ;
			$fila = $sentencia->fetch(PDO::FETCH_ASSOC) ;

			if ($fila === false) :
				return null ;
			endif ;

			return UsuarioFactory::crear($fila) ;
		}
	}
