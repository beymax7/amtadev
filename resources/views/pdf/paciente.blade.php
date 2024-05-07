<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <title>Reporte de Paciente</title>

    <!-- Custom styles -->
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            font-size: 12px
        }

        .header {
            margin-bottom: 20px;
            text-align: center
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 14px;
            margin-bottom: 10px;
        }

        .content {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .content p {
            text-align: left;
            margin: 0;
            display: inline-block;
            /* Cambio aquí */
        }

        .roman {
            border: 1px solid rgb(171, 171, 171);
            border-radius: 1%;
            padding: 10px;
            margin: 10px 0
        }

        .roman>p {
            padding: 3px
        }

        .check-img {
            width: 20px;
            /* ajusta el tamaño según sea necesario */
            height: auto;
            /* ajusta el tamaño según sea necesario */
            margin-right: 5px;
            /* ajusta el margen derecho según sea necesario */
            margin-bottom: 0px;
            /* añade un poco de margen inferior */
            margin-top: 7px;
            /* añade un poco de margen superior */
        }

        .cross-img {
            width: 20px;
            /* ajusta el tamaño según sea necesario */
            height: auto;
            /* ajusta el tamaño según sea necesario */
            margin-right: 5px;
            /* ajusta el margen derecho según sea necesario */
            margin-bottom: 0px;
            /* añade un poco de margen inferior */
            margin-top: 7px;
            /* añade un poco de margen superior */
        }
    </style>
</head>

<body>
    <div>
        <img src="img/logo.png" class="logo" style="margin-left:580px;position:absolute;margin-top:-30px"
            width="190" />
        <img src="img/escudo.png" class="logo" style="margin-left:0;position:absolute;margin-top:-20px"
            width="60" />
    </div>

    <br>

    <div class="header">
        <div class="title">GOBIERNO AUTÓNOMO MUNICIPAL DE EL ALTO</div>
        <hr width="70%">
        <div class="subtitle">MEDICINA TRADICIONAL Y TERAPIAS ALTERNATIVAS <br>DIRECCIÓN GENERAL DE MEDICINA TRADICIONAL
        </div>
        <div class="title">REGISTRO DE SERVICIO DE MEDICINA TRACIONAL</div>
    </div>

    <div class="content">
        <?php
        $fecha_actual = date('Y-m-d');
        ?>
        <div class="cabezera">
            <p><b>FECHA:</b> {{ $fecha_actual }}</p>
        </div>
        <br>
        <p>I. DATOS GENERALES DEL PACIENTE:</p>
        <div class="roman">
            <p><b>NOMBRES Y APELLIDOS:</b> {{ $paciente->nombre }} {{ $paciente->ap_paterno }}
                {{ $paciente->ap_materno }}</p>
            <p><b>CARNER DE IDENTIDAD:</b> {{ $paciente->ci }} {{ $paciente->emitido }} </p>

            <?php
            // Se obtiene la fecha de nacimiento del objeto $adulto y se almacena en $fecha_nacimiento
            $fecha_nacimiento = $paciente->nacimiento;
            // Se crea un nuevo objeto DateTime usando la fecha de nacimiento
            $fecha_nacimiento = new DateTime($fecha_nacimiento);
            // Se obtiene el año actual y se almacena en $anio_actual
            $anio_actual = date('Y');
            // Se extrae el año de nacimiento de $fecha_nacimiento y se almacena en $anio_nacimiento
            $anio_nacimiento = $fecha_nacimiento->format('Y');
            // Se calcula la edad restando el año de nacimiento del año actual
            $edad = $anio_actual - $anio_nacimiento;
            ?>

            <p><b>EDAD:</b> {{ $edad }} años</p>

            <?php
            // Creamos una variable para almacenar el género en forma de texto
            $genero_texto = '';
            
            // Si el género es igual a 1, asignamos "MASCULINO" a $genero_texto
            if ($paciente->genero == 1) {
                $genero_texto = 'MASCULINO';
            }
            // Si el género es igual a 0, asignamos "FEMENINO" a $genero_texto
            elseif ($paciente->genero == 0) {
                $genero_texto = 'FEMENINO';
            }
            // Si la variable no es ni 0 ni 1, podríamos manejarlo de otra manera, como mostrar un mensaje de error o dejarlo en blanco.
            else {
                $genero_texto = 'GÉNERO DESCONOCIDO';
            }
            ?>



            <p><b>GÉNERO:</b> {{ $genero_texto }} </p>
            <p><b>NÚMERO DE CELULAR:</b> {{ $paciente->celular }} </p>
            <p><b>PROFESION:</b> {{ $paciente->profesion }} </p>
            <p><b>COMUNIDAD Y/O LUGAR DE ORIGEN:</b> {{ $paciente->procedencia }} </p>
        </div>

        <p>II. REGISTRO DE SERVICIO DE MEDICINA TRACIONAL </p>
        <div class="roman">
            @if ($consultas)

                <p><b>REFERENCIA Y RETORNO:</b>
                    @if ($consultas->ref_cont === 1)
                        REFERENCIA
                    @elseif ($consultas->ref_cont === 0)
                        RETORNO
                    @else
                        Sin especificar
                    @endif
                </p>

                <p><b>TRATAMIENTO</b>
                    @if (isset($consultas->tratamiento))
                        {{ $consultas->tratamiento }}
                    @else
                        Sin especificar
                    @endif
                </p>

                <p><b>OBSERVACIONES</b>
                    @if (isset($consultas->observaciones))
                        {{ $consultas->observaciones }}
                    @else
                        Sin especificar
                    @endif

                </p>
            @else
                <p>No hay registros de consulta para este paciente.</p>
            @endif

        </div>

        <p>III. REGISTRO DE SERVICIO DE MEDICINA TRACIONAL PARA EL CONTROL DE EMBARAZO, PARTO, PUERPERIO Y RECIÉN NACIDO
        </p>
        <div class="roman">
            @if ($prenatales)
                <p><b>CONTROL PRENATAL:</b>
                    @if ($prenatales->control_prenatal === 1)
                        ESTABLECIMIENTO
                    @elseif ($prenatales->control_prenatal === 0)
                        DOMICILIO
                    @else
                        Sin especificar
                    @endif
                </p>

                <p><b>PARTO EN ESTABLECIMIENTO:</b>
                    @if ($prenatales->parto_establecimiento === 1)
                        NACIDO VIVO
                    @elseif ($prenatales->control_prenatal === 0)
                        NACIDO MUERTO
                    @else
                        Sin especificar
                    @endif
                </p>

                <p><b>PARTO EN DOMICILIO:</b>
                    @if ($prenatales->parto_establecimiento === 1)
                        NACIDO VIVO
                    @elseif ($prenatales->control_prenatal === 0)
                        NACIDO MUERTO
                    @else
                        Sin especificar
                    @endif
                </p>

                <p>
                    <b>CONTROL DEL RECIÉN NACIDO:</b>
                    @if ($prenatales->control_nacido === 1)
                        <img src="img/check.png" alt="SI" class="check-img">
                    @elseif ($prenatales->control_nacido === 0)
                        <img src="img/cross.png" alt="NO" class="cross-img">
                    @endif
                </p>

                <p><b>CONTROL DE LA MADRE:</b>
                    @if ($prenatales->control_madre === 1)
                        <img src="img/check.png" alt="SI" class="check-img">
                    @elseif ($prenatales->control_madre === 0)
                        <img src="img/cross.png" alt="NO" class="cross-img">
                    @endif
                </p>

                <p><b>DECESO RECIÉN NACIDO:</b>
                    @if ($prenatales->deceso_nacido === 1)
                        <img src="img/check.png" alt="SI" class="check-img">
                    @elseif ($prenatales->deceso_nacido === 0)
                        <img src="img/cross.png" alt="NO" class="cross-img">
                    @endif
                </p>

                <p><b>DECESO MADRE:</b>
                    @if ($prenatales->deceso_madre === 1)
                        <img src="img/check.png" alt="SI" class="check-img">
                    @elseif ($prenatales->deceso_madre === 0)
                        <img src="img/cross.png" alt="NO" class="cross-img">
                    @endif
                </p>

                <p><b>REFERENCIA Y RETORNO:</b>
                    @if ($prenatales->ref_cont === 1)
                        REFERENCIA
                    @elseif ($prenatales->ref_cont === 0)
                        RETORNO
                    @else
                        Sin especificar
                    @endif
                </p>

                <p><b>OBSERVACIONES</b>
                    @if (isset($prenatales->observaciones))
                        {{ $prenatales->observaciones }}
                    @else
                        Sin especificar
                    @endif
                </p>
            @else
                <p>No hay registros de consulta para este paciente.</p>
            @endif
        </div>
        <p>IV. ENFERMDADES DEL PACIENTE </p>
        <div class="roman">
            @if ($consultas)
                <p><b>ENFERMEDADES:</b></p>
                @if ($consultas->enfermedades->isNotEmpty())
                    <ul>
                        @foreach ($consultas->enfermedades as $enfermedad)
                            <li>{{ $enfermedad->nombre }}</li>
                        @endforeach
                    </ul>
                @else
                    <p>No se encontraron enfermedades registradas para este paciente.</p>
                @endif
            @else
                <p>No hay registros de consulta para este paciente.</p>
            @endif
        </div>
    </div>
</body>

</html>
