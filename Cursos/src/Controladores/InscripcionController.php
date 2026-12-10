<?php
	namespace App\Controladores ;

	use App\Enumeradas\EstadoInscripcion ;
	use App\Modelos\Curso ;
	use App\Modelos\Inscripcion ;
	use App\Modelos\Usuario ;

	class InscripcionController extends BaseController {
		# Textos de los avisos que llegan por la URL (?aviso=...) tras una redirección.
		# Solo se muestran los que están en esta lista.
		private const AVISOS = [
			"creada" => ["success", "Inscripción registrada correctamente."],
			"estado" => ["success", "Estado actualizado correctamente."],
			"estado-no" => ["danger", "Ese cambio de estado no está permitido."],
			"eliminada" => ["success", "Inscripción eliminada correctamente."],
			"eliminar-no" => ["danger", "Solo se pueden eliminar las inscripciones canceladas."]
		] ;

		# Gestión de inscripciones, filtrable por usuario y estado (GET)
		public function listado() : void {
			$idUsuario = filter_input(INPUT_GET, "usuario", FILTER_VALIDATE_INT) ;
			$estado = EstadoInscripcion::tryFrom(trim(filter_input(INPUT_GET, "estado") ?? "")) ;
			$aviso = self::AVISOS[filter_input(INPUT_GET, "aviso") ?? ""] ?? null ;

			if (!$idUsuario) :
				$idUsuario = null ;
			endif ;

			# Usuarios y cursos se cargan una sola vez, indexados por id
			$usuarios = [] ;

			foreach (Usuario::obtenerTodos() as $usuario) :
				$usuarios[$usuario->id] = $usuario ;
			endforeach ;

			$cursos = [] ;

			foreach (Curso::obtenerTodos() as $curso) :
				$cursos[$curso->id] = $curso ;
			endforeach ;

			$inscripciones = Inscripcion::obtenerTodos($idUsuario, $estado) ;

			$this->render("inscripciones/listado.html.twig", [
				"inscripciones" => $inscripciones,
				"usuarios" => $usuarios,
				"cursos" => $cursos,
				"estados" => EstadoInscripcion::cases(),
				"usuarioSeleccionado" => $idUsuario,
				"estadoSeleccionado" => $estado,
				"aviso" => $aviso
			]) ;
		}

		# Cambio de estado (POST). Después se redirige al listado
		public function cambiarEstado() : void {
			$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT) ;
			$nuevo = EstadoInscripcion::tryFrom(trim(filter_input(INPUT_POST, "estado") ?? "")) ;

			if (!$id or $nuevo === null or ($inscripcion = Inscripcion::obtener($id)) === null) :
				$this->noEncontrado("La inscripción o el estado solicitado no existen.") ;
				return ;
			endif ;

			if ($inscripcion->estado->puedeCambiarA($nuevo)) :
				$inscripcion->cambiarEstado($nuevo) ;
				$this->redirigir("index.php?accion=inscripcion-listado&aviso=estado") ;
			endif ;

			$this->redirigir("index.php?accion=inscripcion-listado&aviso=estado-no") ;
		}

		# Eliminación: por GET pide confirmación y por POST borra. Solo las canceladas
		public function eliminar() : void {
			$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT) ;

			if (!$id or ($inscripcion = Inscripcion::obtener($id)) === null) :
				$this->noEncontrado("La inscripción solicitada no existe.") ;
				return ;
			endif ;

			if (!$inscripcion->estado->permiteEliminar()) :
				$this->redirigir("index.php?accion=inscripcion-listado&aviso=eliminar-no") ;
			endif ;

			if (!empty($_POST)) :
				$inscripcion->eliminar() ;
				$this->redirigir("index.php?accion=inscripcion-listado&aviso=eliminada") ;
			endif ;

			$this->render("inscripciones/confirmar_eliminar.html.twig", [
				"inscripcion" => $inscripcion,
				"curso" => $inscripcion->obtenerCurso(),
				"usuario" => $inscripcion->obtenerUsuario()
			]) ;
		}
	}
