<?php
	namespace App\Database ;

	use PDO ;
	use PDOException ;
	use PDOStatement ;

	/**
	 * Conexión única con la base de datos (patrón Singleton).
	 * Todas las consultas de la aplicación pasan por el método ejecutar().
	 */
	final class Database {
		private const DSN = "mysql:host=db;dbname=inscripciones;charset=utf8mb4" ;
		private const USUARIO = "app" ;
		private const CLAVE = "app" ;

		# Única instancia de la clase (propiedad estática)
		private static ?Database $instancia = null ;

		private PDO $pdo ;

		# Visibilidad asimétrica: se puede leer desde fuera, pero solo se modifica desde la clase
		public private(set) int $consultas = 0 ;

		/**
		 * El constructor es privado: nadie puede crear objetos con new.
		 */
		private function __construct() {
			try {
				$this->pdo = PDO::connect(self::DSN, self::USUARIO, self::CLAVE) ;
			} catch (PDOException $pdoe) {
				die("**ERROR: No se ha podido conectar con la base de datos.") ;
			}
		}

		/**
		 * Impide clonar el objeto.
		 */
		private function __clone() {
		}

		/**
		 * Devuelve la única instancia, creándola si todavía no existe.
		 * @return Database Instancia única de la clase
		 */
		public static function instancia() : Database {
			if (self::$instancia === null) :
				self::$instancia = new Database() ;
			endif ;

			return self::$instancia ;
		}

		/**
		 * Prepara y ejecuta una consulta con marcadores. Las excepciones de PDO no se capturan aquí.
		 * @param string $sql Consulta SQL con marcadores
		 * @param array $parametros Valores de los marcadores
		 * @return PDOStatement Sentencia ya ejecutada
		 */
		public function ejecutar(string $sql, array $parametros = []) : PDOStatement {
			$sentencia = $this->pdo->prepare($sql) ;
			$sentencia->execute($parametros) ;
			$this->consultas++ ;

			return $sentencia ;
		}

		/**
		 * Identificador generado por el último INSERT.
		 * @return int Identificador autonumérico
		 */
		public function ultimoIdentificador() : int {
			return (int) $this->pdo->lastInsertId() ;
		}
	}
