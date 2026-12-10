<?php
	# Controlador frontal: todas las peticiones entran por aquí

	require __DIR__ . "/../vendor/autoload.php" ;
	require_once __DIR__ . "/../Config/Rutas.php" ;

	$accion = filter_input(INPUT_GET, "accion") ?? "curso-listado" ;
	$control = RUTAS[$accion] ?? null ;

	if ($control === null) :
		http_response_code(404) ;
		exit("Página no encontrada") ;
	endif ;

	[$clase, $metodo] = $control ;

	try {
		$controlador = new $clase() ;
		$controlador->$metodo() ;
	} catch (PDOException $pdoe) {
		# Los errores de base de datos suben hasta aquí desde Database
		http_response_code(500) ;
		exit("**ERROR: Se ha producido un error al acceder a la base de datos.") ;
	}
