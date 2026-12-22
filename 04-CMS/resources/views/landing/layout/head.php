<!doctype html>
<html lang="es">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link rel="preconnect" href="https://fonts.googleapis.com" />
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
		<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Manrope:wght@200..800&display=swap" rel="stylesheet" />
		<title>MobiKit</title>
		<link
			rel="stylesheet"
			href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
			integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
			crossorigin="anonymous"
			referrerpolicy="no-referrer"
		/>
		<?php $url = getURL(); ?>

		<?php if($url === '/auth/register' || $url === '/auth/login' || $url === '/auth/forgot') : ?>
			<link rel="stylesheet" href="../css/estilos.css" />	
		<?php else : ?>
			<link rel="stylesheet" href="css/estilos.css" />	
		<?php endif; ?>
	</head>
	<body>