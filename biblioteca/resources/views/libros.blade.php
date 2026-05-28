<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Búsqueda de libros</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f9f9f9; color: #333; }

        .container { max-width: 600px; margin: 60px auto; padding: 0 20px; }

        h1 { font-size: 28px; font-weight: 300; color: #222; margin-bottom: 8px; }
        p.subtitulo { color: #888; font-size: 14px; margin-bottom: 30px; }

        .buscador { position: relative; }
        input[type="text"] {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            background: white;
            transition: border 0.2s;
            outline: none;
        }
        input[type="text"]:focus { border-color: #555; }

        #error {
            color: #e74c3c;
            font-size: 13px;
            margin-top: 8px;
            min-height: 18px;
        }

        #resultados { margin-top: 20px; }

        .libro {
            background: white;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 14px 18px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: box-shadow 0.2s;
        }
        .libro:hover { box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .libro-titulo { font-size: 15px; font-weight: 500; }
        .libro-fecha { font-size: 13px; color: #aaa; }

        .no-resultados { color: #aaa; font-size: 14px; text-align: center; margin-top: 30px; }

        .contador { font-size: 13px; color: #aaa; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Búsqueda de libros</h1>
    <p class="subtitulo">Escribe para buscar en el catálogo de la biblioteca</p>

    <div class="buscador">
        <input type="text" id="texto" placeholder="Título del libro..." autocomplete="off" />
    </div>
    <div id="error"></div>
    <div id="resultados"></div>
</div>

<script>
    const input = document.getElementById('texto');
    const error = document.getElementById('error');
    const resultados = document.getElementById('resultados');
    let timeout = null;

    input.addEventListener('keyup', function () {
        const valor = input.value;

        const soloLetras = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]*$/;
        if (!soloLetras.test(valor)) {
            input.value = valor.slice(0, -1);
            error.textContent = 'Solo se permiten letras.';
            return;
        } else {
            error.textContent = '';
        }

        if (valor.length > 0 && valor.length < 2) {
            error.textContent = 'Introduce al menos 2 caracteres.';
            resultados.innerHTML = '';
            return;
        } else {
            error.textContent = '';
        }

        clearTimeout(timeout);
        timeout = setTimeout(function () {
            if (valor.length >= 2) {
                fetch('/buscar?texto=' + encodeURIComponent(valor))
                    .then(response => response.json())
                    .then(data => {
                        if (data.length === 0) {
                            resultados.innerHTML = '<p class="no-resultados">No se encontraron libros.</p>';
                        } else {
                            let html = `<p class="contador">${data.length} resultado${data.length > 1 ? 's' : ''} encontrado${data.length > 1 ? 's' : ''}</p><div>`;
                            data.forEach(libro => {
                                html += `
                                <div class="libro">
                                    <span class="libro-titulo">${libro.titulo}</span>
                                    <span class="libro-fecha">${libro.f_publicacion}</span>
                                </div>`;
                            });
                            html += '</div>';
                            resultados.innerHTML = html;
                        }
                    });
            } else {
                resultados.innerHTML = '';
            }
        }, 400);
    });
</script>

</body>
</html>