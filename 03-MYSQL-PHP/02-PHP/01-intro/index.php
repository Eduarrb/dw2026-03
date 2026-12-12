<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conceptos básicos</title>
    <style>
        body {
            /* margin: 0; */
        }
    </style>
</head>
<body>
    <h1>Bienvenido(a) al curso de PHP</h1>
    <?php
        // VARIABLES
        
        $nombre = 'Pepito';
        $num1 = 10;
        $bool = true;
    
        // echo $nombre;

        // FUNCTIONS
        
        function saludar($nombre) {
            echo 'Hola ' . $nombre;
        }
            
        // saludar('Juan');

        $arrayMixto = ['Sofia', '12345678', true, 23, 1.66, ['cantar', 'leer']];

        // echo $arrayMixto[0];

        // echo $arrayMixto;
        // var_dump($arrayMixto);
    ?>
    <pre>
        <?php
            // var_dump($arrayMixto);

            // Arrays Associativos

            $arrayAssoc = [
                // key - value pair
                'nombre' => 'Gonzalo',
                'edad' => 35,
                'skills' => ['JavaScript', 'React', 'PHP'],
                'casado' => true
            ];

            var_dump($arrayAssoc);
            echo $arrayAssoc['skills'][0];

            var_dump($arrayAssoc['skills']);

            print_r($arrayMixto);
        ?>
    </pre>
</body>
</html>