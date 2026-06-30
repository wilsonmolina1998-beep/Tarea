<?php
// Configuración de la base de datos 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tarea"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error crítico de conexión a la terminal: " . $conn->connect_error);
}

$registro_exitoso = false;
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $apellido = $conn->real_escape_string($_POST['apellido']);
    $rut = $conn->real_escape_string($_POST['rut']);

    // Ajusta el nombre de la tabla si no se llama 'usuarios'
    $sql = "INSERT INTO usuarios (nombre, apellido, rut) VALUES ('$nombre', '$apellido', '$rut')";

    if ($conn->query($sql) === TRUE) {
        $registro_exitoso = true;
    } else {
        $error_msg = "Error al escribir en el registro: " . $conn->error;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terminal Reward - Rust Oil Rig</title>
    <link rel="stylesheet" href="css/style/registrar.css">
</head>
<body>

    <img src="css/image/portada.png" class="fondo-pantalla" alt="Portada Rust">

    <div class="contenedor-respuesta">
        <div class="pantalla-crt">
            
            <?php if ($registro_exitoso): ?>
                <div class="cabecera-terminal">System: Registry Success</div>
                <div class="mensaje-cuerpo">
                    ¡Felicidades, tus datos han sido registrados correctamente!<br>
                    <span style="color: #b88e4c; font-weight: bold;">Obtén una recompensa de la siguiente caja.</span>
                </div>

                <div class="zona-premio" id="zonaRecompensa">
                    <div class="caja-premio" id="cajaInteractiva" onclick="hackearPremio(this)">
                        <div class="timer-pantalla" id="timerPremio">LOCK: 00:10</div>
                    </div>
                </div>

            <?php else: ?>
                <div class="cabecera-terminal error">System: Failure</div>
                <div class="mensaje-cuerpo" style="color: #ff6666;">
                    <?php echo !empty($error_msg) ? $error_msg : "Error: No se recibieron datos válidos."; ?>
                </div>
                <a href="index.html" class="btn-error">Regresar al Formulario</a>
            <?php endif; ?>

        </div>
    </div>

    <script>
        // Todos los objetos posibles que contiene la caja petrolera (sin espacios)
        const itemsPetrolera = [
            { nombre: "Rifle Bolt", img: "css/image/riflebolt.png", color: "#ffb000" },
            { nombre: "Máscara de Metal", img: "css/image/mascarademetal.png", color: "#a335ee" },
            { nombre: "Explosivo C4", img: "css/image/c4.png", color: "#ff4500" },
            { nombre: "Rifle AK", img: "css/image/rifleak.png", color: "#ff4500" } // Premio final
        ];

        function hackearPremio(elemento) {
            if (elemento.dataset.hackeando === "true") return;
            elemento.dataset.hackeando = "true";

            const timer = document.getElementById('timerPremio');
            timer.style.display = "block";

            let tiempoRestante = 10;
            timer.innerText = `LOCK: 00:${tiempoRestante < 10 ? '0' : ''}${tiempoRestante}`;

            const cuentaRegresiva = setInterval(() => {
                tiempoRestante--;

                if (tiempoRestante <= 0) {
                    clearInterval(cuentaRegresiva);
                    timer.style.display = "none";

                    // Reemplazamos la caja por la explosión e iniciamos la ruleta de ítems
                    const zona = document.getElementById('zonaRecompensa');
                    zona.innerHTML = "<span style='font-size: 55px;'>💥</span>";

                    // Crear contenedor visual para los ítems que van a cambiar rápido
                    const dropVisual = document.createElement('div');
                    dropVisual.className = 'loot-drop-ak';
                    zona.appendChild(dropVisual);

                    // --- EFECTO RULETA: Muestra todos los objetos rápido ---
                    let iteracion = 0;
                    const velocidadRuleta = 150; // milisegundos por cambio
                    
                    const ruletaInterval = setInterval(() => {
                        // Elige un ítem al azar para ir mostrando el cambio en la pantalla
                        const itemActual = itemsPetrolera[iteracion % itemsPetrolera.length];
                        
                        dropVisual.style.borderColor = itemActual.color;
                        dropVisual.innerHTML = `
                            <img src="${itemActual.img}" alt="${itemActual.nombre}">
                            <span class="item-nombre" style="color: ${itemActual.color}">${itemActual.nombre}</span>
                        `;
                        
                        iteracion++;
                        
                        // Detener la ruleta después de mostrar varios objetos (12 cambios)
                        if (iteracion >= 12) {
                            clearInterval(ruletaInterval);
                            
                            // Forzar que el premio final definitivo sea SIEMPRE el Rifle AK
                            const premioFinal = itemsPetrolera[3]; // El Rifle AK en el array
                            
                            dropVisual.style.borderColor = premioFinal.color;
                            dropVisual.innerHTML = `
                                <img src="${premioFinal.img}" alt="${premioFinal.nombre}">
                                <span class="item-nombre" style="color: ${premioFinal.color}">${premioFinal.nombre}</span>
                            `;
                            
                            // Activamos la animación de flotar y desaparecer del CSS
                            dropVisual.classList.add('ganado');

                            // Redirección automática al index de origen tras finalizar la animación completa
                            setTimeout(() => {
                                window.location.href = 'index.html';
                            }, 3500);
                        }
                    }, velocidadRuleta);

                } else {
                    timer.innerText = `LOCK: 00:${tiempoRestante < 10 ? '0' : ''}${tiempoRestante}`;
                }
            }, 1000);
        }
    </script>
</body>
</html>