<?php
	namespace App\Controladores ;

	use App\Enumeradas\CategoriaCurso ;
	use App\Factorias\InscripcionFactory ;
	use App\Modelos\Curso ;
	use App\Modelos\Usuario ;
	use InvalidArgumentException ;

	class CursoController extends BaseController {
		# Catálogo de cursos por orden alfabético, filtrable por categoría (GET)
		public function listado() : void {
			$categoria = CategoriaCurso::tryFrom(trim(filter_input(INPUT_GET, "categoria") ?? "")) ;

			$this->render("cursos/listado.html.twig", [
				"cursos" => Curso::obtenerTodos($categoria),
				"categorias" => CategoriaCurso::cases(),
				"seleccionada" => $categoria
			]) ;
		}

		# Detalle de un curso y formulario de inscripción (POST)
		public function detalle() : void {
			$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT) ;

			if (!$id or ($curso = Curso::obtener($id)) === null) :
				$this->noEncontrado("El curso solicitado no existe.") ;
				return ;
			endif ;

			$datos = ["id_usuario" => "", "fecha_inscripcion" => date("Y-m-d"), "fecha_finalizacion" => ""] ;
			$errores = [] ;

			if (!empty($_POST)) :
				$datos["id_usuario"] = trim(filter_input(INPUT_POST, "id_usuario") ?? "") ;
				$datos["fecha_inscripcion"] = trim(filter_input(INPUT_POST, "fecha_inscripcion") ?? "") ;
				$datos["fecha_finalizacion"] = trim(filter_input(INPUT_POST, "fecha_finalizacion") ?? "") ;

				$errores = $this->registrar($curso, $datos) ;

				# Si todo ha ido bien, redirigimos a la gestión de inscripciones
				if (count($errores) === 0) :
					$this->redirigir("index.php?accion=inscripcion-listado&aviso=creada") ;
				endif ;
			endif ;

			# Si hay errores se vuelve a mostrar el formulario con lo que escribió el usuario
			$this->render("cursos/detalle.html.twig", [
				"curso" => $curso,
				"disponibles" => $curso->plazasDisponibles(),
				"resumen" => $curso->resumenInscripciones(),
				"usuarios" => Usuario::obtenerTodos(),
				"datos" => $datos,
				"errores" => $errores
			]) ;
		}

		# Valida el formulario y, si está bien, guarda la inscripción. Devuelve la lista de errores
		private function registrar(Curso $curso, array $datos) : array {
			$errores = [] ;

			if (Usuario::obtener((int) $datos["id_usuario"]) === null) :
				$errores[] = "Selecciona un usuario válido." ;
			endif ;

			if (!$this->fechaValida($datos["fecha_inscripcion"])) :
				$errores[] = "La fecha de inscripción no es válida." ;
			endif ;

			if (!$this->fechaValida($datos["fecha_finalizacion"])) :
				$errores[] = "La fecha de finalización no es válida." ;
			endif ;

			if ($curso->plazasDisponibles() === 0) :
				$errores[] = "No quedan plazas disponibles en este curso." ;
			endif ;

			if (count($errores) === 0) :
				try {
					$datos["id_curso"] = $curso->id ;
					$inscripcion = InscripcionFactory::crear($datos) ;
					$inscripcion->guardar() ;
				} catch (InvalidArgumentException $e) {
					# El mensaje lo pone el hook de la fecha de finalización
					$errores[] = $e->getMessage() ;
				}
			endif ;

			return $errores ;
		}

		# Comprueba que sea una fecha real con formato AAAA-MM-DD
		private function fechaValida(string $fecha) : bool {
			$partes = explode("-", $fecha) ;

			if (count($partes) !== 3 or strlen($fecha) !== 10 or !ctype_digit(implode("", $partes))) :
				return false ;
			endif ;

			return checkdate((int) $partes[1], (int) $partes[2], (int) $partes[0]) ;
		}
	}
