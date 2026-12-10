<?php
	namespace App\Database ;

	use PDO ;
	use PDOStatement ;

	# Conexión
	final class Database {
		private static ?Database $instancia = null ;

		private PDO $pdo ;

		# Se puede leer desde fuera, pero solo esta clase la modifica
		public private(set) int $consultas = 0 ;

		# Constructor privado: nadie puede hacer new Database()
		private function __construct() {
			$this->pdo = PDO::connect("mysql:host=db;dbname=inscripciones;charset=utf8mb4", "app", "app") ;
		}

		private function __clone() : void {
		}

		public static function instancia() : Database {
			if (self::$instancia === null) :
				self::$instancia = new Database() ;
			endif ;

			return self::$instancia ;
		}

		# Si la consulta falla, la excepción de PDO sube hasta quien la llamó
		public function ejecutar(string $sql, array $parametros = []) : PDOStatement {
			$this->consultas++ ;

			$sentencia = $this->pdo->prepare($sql) ;
			$sentencia->execute($parametros) ;

			return $sentencia ;
		}

		public function ultimoIdentificador() : int {
			return (int) $this->pdo->lastInsertId() ;
		}
	}
