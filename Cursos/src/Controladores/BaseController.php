<?php
	namespace App\Controladores ;

	use App\Database\Database ;
	use Twig\Environment ;
	use Twig\Loader\FilesystemLoader ;

	/**
	 * Controlador base: prepara Twig para que los demás controladores puedan mostrar vistas.
	 */
	abstract class BaseController {
		protected Environment $twig ;

		public function __construct() {
			$loader = new FilesystemLoader(__DIR__ . "/../../vistas") ;
			$this->twig = new Environment($loader) ;
		}

		# Muestra una vista y le pasa siempre el nº de consultas (sale en el pie de página)
		public function render(string $vista, array $datos = []) : void {
			$datos["consultas"] = Database::instancia()->consultas ;

			echo $this->twig->render($vista, $datos) ;
		}

		protected function noEncontrado(string $mensaje) : void {
			http_response_code(404) ;
			$this->render("error.html.twig", ["titulo" => "No encontrado", "mensaje" => $mensaje]) ;
		}

		# Redirige a otra acción y corta la ejecución (siempre tras modificar la base de datos)
		protected function redirigir(string $url) : never {
			header("Location: " . $url) ;
			exit ;
		}
	}
