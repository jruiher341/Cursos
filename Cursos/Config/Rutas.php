<?php
	use App\Controladores\CursoController ;
	use App\Controladores\InscripcionController ;

	const RUTAS = [
		"curso-listado" => [CursoController::class, "listado"],
		"curso-detalle" => [CursoController::class, "detalle"],
		"inscripcion-listado" => [InscripcionController::class, "listado"],
		"inscripcion-estado" => [InscripcionController::class, "cambiarEstado"],
		"inscripcion-eliminar" => [InscripcionController::class, "eliminar"]
	] ;
