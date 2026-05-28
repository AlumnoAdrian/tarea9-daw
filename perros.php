<?php
/**
 * Archivo de búsqueda de razas de perros.
 * Consume la API de Dog CEO y muestra imágenes de la raza buscada.
 */

/**
 * Obtiene una imagen aleatoria de una raza de perro mediante cURL.
 *
 * @param string $raza Nombre de la raza a buscar.
 * @return array|null  Array con la respuesta de la API o null si falla.
 */
function obtenerImagenRaza($raza) {
    $raza = strtolower(trim($raza));
    $url  = "https://dog.ceo/api/breed/" . urlencode($raza) . "/images/random/6";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $respuesta = curl_exec($ch);

    if (curl_errno($ch)) {
        curl_close($ch);
        return null;
    }
    curl_close($ch);

    return json_decode($respuesta, true);
}

/**
 * Obtiene el listado completo de razas disponibles en la API.
 *
 * @return array Lista de razas disponibles.
 */
function obtenerRazas() {
    $url = "https://dog.ceo/api/breeds/list/all";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $respuesta = curl_exec($ch);
    curl_close($ch);

    $datos = json_decode($respuesta, true);
    return array_keys($datos['message'] ?? []);
}

// Si la petición es AJAX devolvemos JSON
if (isset($_GET['raza']) && !empty($_GET['raza'])) {
    $datos = obtenerImagenRaza($_GET['raza']);
    header('Content-Type: application/json');
    echo json_encode($datos);
    exit;
}

// Cargamos las razas para el autocompletado
$razas = obtenerRazas();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscador de Razas - Tarea 9</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f7f7f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 60px 20px;
            color: #1a1a1a;
        }

        header {
            text-align: center;
            margin-bottom: 48px;
        }

        header .etiqueta {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: #999;
            margin-bottom: 12px;
        }

        header h1 {
            font-size: 2rem;
            font-weight: 300;
            color: #1a1a1a;
        }

        header h1 span { font-weight: 700; }

        .divisor {
            width: 40px;
            height: 2px;
            background: #1a1a1a;
            margin: 16px auto 0;
        }

        .buscador {
            width: 100%;
            max-width: 560px;
            margin-bottom: 12px;
            position: relative;
        }

        input[type="text"] {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid #ddd;
            background: #fff;
            font-size: 1rem;
            outline: none;
            transition: border 0.2s;
            font-family: 'Segoe UI', sans-serif;
        }

        input[type="text"]:focus { border-color: #1a1a1a; }

        #error {
            font-size: 0.78rem;
            color: #c0392b;
            min-height: 20px;
            margin-bottom: 8px;
            width: 100%;
            max-width: 560px;
        }

        #sugerencias {
            width: 100%;
            max-width: 560px;
            background: #fff;
            border: 1px solid #e0e0e0;
            border-top: none;
            display: none;
        }

        #sugerencias div {
            padding: 10px 18px;
            font-size: 0.88rem;
            cursor: pointer;
            text-transform: capitalize;
            transition: background 0.15s;
        }

        #sugerencias div:hover { background: #f0f0ee; }

        #resultados {
            width: 100%;
            max-width: 900px;
            margin-top: 32px;
        }

        .grid-imagenes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 2px;
        }

        .grid-imagenes img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            transition: opacity 0.3s;
        }

        .grid-imagenes img:hover { opacity: 0.85; }

        .raza-titulo {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #999;
            margin-bottom: 16px;
            text-align: center;
        }

        .no-resultados {
            text-align: center;
            color: #aaa;
            font-size: 0.88rem;
            margin-top: 40px;
        }

        .volver {
            margin-top: 48px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #1a1a1a;
            text-decoration: none;
            border-bottom: 1px solid #1a1a1a;
            padding-bottom: 2px;
        }

        .volver:hover { color: #888; border-color: #888; }
    </style>
</head>
<body>

    <header>
        <div class="etiqueta">Dog CEO API · RA9_F</div>
        <h1>Buscador de <span>Razas</span></h1>
        <div class="divisor"></div>
    </header>

    <div class="buscador">
        <input type="text" id="texto" placeholder="Escribe una raza..." autocomplete="off" />
    </div>
    <div id="error"></div>
    <div id="sugerencias"></div>
    <div id="resultados"></div>

    <a href="index.php" class="volver">← Volver al inicio</a>

    <script>
        const input       = document.getElementById('texto');
        const error       = document.getElementById('error');
        const resultados  = document.getElementById('resultados');
        const sugerencias = document.getElementById('sugerencias');

        // Razas disponibles desde PHP
        const razas = <?= json_encode($razas) ?>;

        input.addEventListener('input', function () {
            const valor = input.value;

            // Solo letras
            const soloLetras = /^[a-zA-Z\s]*$/;
            if (!soloLetras.test(valor)) {
                input.value = valor.slice(0, -1);
                error.textContent = 'Solo se permiten letras.';
                return;
            } else {
                error.textContent = '';
            }

            // Autocompletado
            if (valor.length >= 2) {
                const filtradas = razas.filter(r => r.startsWith(valor.toLowerCase())).slice(0, 5);
                if (filtradas.length > 0) {
                    sugerencias.style.display = 'block';
                    sugerencias.innerHTML = filtradas.map(r =>
                        `<div onclick="seleccionarRaza('${r}')">${r}</div>`
                    ).join('');
                } else {
                    sugerencias.style.display = 'none';
                }
            } else {
                sugerencias.style.display = 'none';
                resultados.innerHTML = '';
            }

            // Búsqueda automática si coincide exactamente
            if (razas.includes(valor.toLowerCase())) {
                buscarRaza(valor.toLowerCase());
            }
        });

        function seleccionarRaza(raza) {
            input.value = raza;
            sugerencias.style.display = 'none';
            buscarRaza(raza);
        }

        function buscarRaza(raza) {
            resultados.innerHTML = '<p class="no-resultados">Cargando imágenes...</p>';

            fetch('perros.php?raza=' + encodeURIComponent(raza))
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'success' && data.message.length > 0) {
                        let html = `<div class="raza-titulo">${raza}</div>`;
                        html += '<div class="grid-imagenes">';
                        data.message.forEach(img => {
                            html += `<img src="${img}" alt="${raza}" loading="lazy">`;
                        });
                        html += '</div>';
                        resultados.innerHTML = html;
                    } else {
                        resultados.innerHTML = '<p class="no-resultados">Raza no encontrada.</p>';
                    }
                })
                .catch(() => {
                    resultados.innerHTML = '<p class="no-resultados">Error al conectar con la API.</p>';
                });
        }
    </script>

</body>
</html>