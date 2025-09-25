<?php
session_start(); // Iniciar sesión

// Verificar si el usuario está autenticado
if (!isset($_SESSION['verificar']) || $_SESSION['verificar'] !== true) {
    header("Location: index.html"); // Redirigir si no está autenticado
    exit;
}

include './bd.php';
include './paises.php';
// include './paises2.php';
?>

<!DOCTYPE html>
<html lang="es" class="dark-mode">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dump AXESS</title>
    <!-- Se elimina la meta refresh para controlar el auto logout con JavaScript -->
    <!-- <meta http-equiv="refresh" content="300; url=logout.php"> -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap-theme.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/estilo.css">
    <script>
        // Forzar modo oscuro siempre
        (function() {
            document.documentElement.classList.add('dark-mode');
            localStorage.setItem('darkMode', 'true');
        })();
    </script>
    <style>
        /* Estilo del label del temporizador en modo claro */
        #session-timer {
            position: fixed;
            top: 10px;
            left: 10px;
            background: #f8f8f8;
            color: #000;
            padding: 5px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            z-index: 1000;
        }
        /* Estilo del label del temporizador en modo oscuro */
        .dark-mode #session-timer {
            background: #333;
            color: #fff;
            border: 1px solid #555;
        }
    </style>
</head>
<body>
    <!-- Botón de modo oscuro/claro -->
    <button id="theme-toggle">Modo Claro</button>

    <!-- Botón de Logout -->
    <form method="post" action="logout.php" style="position: absolute; top: 10px; right: 10px;">
        <input type="submit" class="btn-logout" value="Logout">
    </form>

    <!-- Label para mostrar el tiempo restante para expirar la sesión -->
    <div id="session-timer">Tiempo para que expire la sesión: 5m 00s</div>

    <h3 align="center">Generación Dump AXESS</h3>
    <table align="center" border="3">
        <!-- Contenido de la tabla (Guatemala, El Salvador, Honduras, Nicaragua) -->
        <tr>
            <td width="100" align="center" height="50"><h4>Guatemala</h4></td>
            <td width="100" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="GT4" />
                    <input type="submit" id="gt" name="gt" class="btn-custom" value="Internet v2">
                </form>
            </td>					
            <td width="100" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="GT2" />
                    <input type="submit" id="gt" name="gt" class="btn-custom" value="Voz">
                </form>
            </td>
            <td width="100" align="center" height="40">
                <form method="post">
                    <input type="hidden" name="pais" value="GT3" />
                    <input type="submit" id="gt" name="gt" class="btn-custom" value="IP Pública">
                </form>
            </td>										
            <td width="160" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="GT5" />
                    <input type="submit" id="gt" name="gt" class="btn-custom" value="Valores Pendientes">
                </form>
            </td>										
            <td width="160" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="GT6" />
                    <input type="submit" id="gt" name="gt" class="btn-custom" value="Reporte para VOC GT">
                </form>
            </td>										
        </tr>
        <tr>
            <td width="100" align="center" height="50"><h4>El Salvador</h4></td>
            <td width="100" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="SV4" />
                    <input type="submit" id="sv" name="sv" class="btn-custom" value="Internet v2">
                </form>
            </td>					
            <td width="100" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="SV2" />
                    <input type="submit" id="sv" name="sv" class="btn-custom" value="Voz">
                </form>						
            </td>
            <td width="100" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="SV3" />
                    <input type="submit" id="sv" name="sv" class="btn-custom" value="IP Pública">
                </form>
            </td>
            <td width="160" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="SV5" />
                    <input type="submit" id="sv" name="sv" class="btn-custom" value="Valores Pendientes">
                </form>
            </td>
            <td width="160" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="SV6" />
                    <input type="submit" id="sv" name="sv" class="btn-custom" value="Reporte Firmware SV">
                </form>
            </td>					
        </tr>
        <tr>
            <td width="100" align="center" height="50"><h4>Honduras</h4></td>
            <td width="100" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="HN4" />
                    <input type="submit" id="hn" name="hn" class="btn-custom" value="Internet v2">
                </form>
            </td>					
            <td width="100" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="HN2" />
                    <input type="submit" id="hn" name="hn" class="btn-custom" value="Voz">
                </form>						
            </td>
            <td width="100" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="HN3" />
                    <input type="submit" id="hn" name="hn" class="btn-custom" value="IP Pública">
                </form>
            </td>
            <td width="160" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="HN5" />
                    <input type="submit" id="hn" name="hn" class="btn-custom" value="Valores Pendientes">
                </form>
            </td>					
        </tr>
        <tr>
            <td width="100" align="center" height="50"><h4>Nicaragua</h4></td>
            <td width="100" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="NI4" />
                    <input type="submit" id="ni" name="ni" class="btn-custom" value="Internet v2">
                </form>
            </td>					
            <td width="100" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="NI2" />
                    <input type="submit" id="ni" name="ni" class="btn-custom" value="Voz">
                </form>						
            </td>
            <td width="100" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="NI3" />
                    <input type="submit" id="ni" name="ni" class="btn-custom" value="IP Pública">
                </form>
            </td>
            <td width="160" align="center" height="50">
                <form method="post">
                    <input type="hidden" name="pais" value="NI5" />
                    <input type="submit" id="ni" name="ni" class="btn-custom" value="Valores Pendientes">
                </form>
            </td>					
        </tr>								
    </table>

    <script src="bootstrap/js/jquery-3.3.1.js"></script>
    <script>
        // Script para alternar entre modo oscuro y claro
        const themeToggle = document.getElementById('theme-toggle');
        const htmlElement = document.documentElement;

        function updateTheme() {
            const isDarkMode = htmlElement.classList.contains('dark-mode');
            themeToggle.textContent = isDarkMode ? 'Modo Claro' : 'Modo Oscuro';
            localStorage.setItem('darkMode', isDarkMode);
        }

        themeToggle.addEventListener('click', () => {
            htmlElement.classList.toggle('dark-mode');
            updateTheme();
        });

        // Inicializar texto del botón
        updateTheme();

        // Configuración del temporizador para auto logout (300 segundos = 5 minutos)
        const sessionTimeout = 300; // segundos
        let remainingTime = sessionTimeout;
        let timerInterval;

        function updateTimerDisplay() {
            const minutes = Math.floor(remainingTime / 60);
            let seconds = remainingTime % 60;
            seconds = seconds < 10 ? '0' + seconds : seconds;
            document.getElementById('session-timer').innerText =
                "Tiempo para que expire la sesión: " + minutes + "m " + seconds + "s";
        }

        function resetTimer() {
            remainingTime = sessionTimeout;
            updateTimerDisplay();
        }

        function startTimer() {
            timerInterval = setInterval(() => {
                remainingTime--;
                if (remainingTime <= 0) {
                    clearInterval(timerInterval);
                    window.location.href = "logout.php";
                }
                updateTimerDisplay();
            }, 1000);
        }

        // Reinicia el contador con cualquier actividad del usuario
        ['mousemove', 'keydown', 'scroll', 'touchstart'].forEach(event => {
            document.addEventListener(event, resetTimer, false);
        });

        startTimer();
    </script>
</body>
</html>
