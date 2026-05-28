<?php
/**
 * Página principal de navegación de la Tarea 9.
 * Permite acceder a todos los apartados de la tarea.
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tarea 9 - DWES</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f7f7f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            color: #1a1a1a;
        }

        header {
            text-align: center;
            margin-bottom: 64px;
        }

        header .etiqueta {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: #999;
            margin-bottom: 16px;
        }

        header h1 {
            font-size: 2.2rem;
            font-weight: 300;
            letter-spacing: 1px;
            color: #1a1a1a;
        }

        header h1 span {
            font-weight: 700;
        }

        .divisor {
            width: 40px;
            height: 2px;
            background: #1a1a1a;
            margin: 20px auto 0;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2px;
            max-width: 900px;
            width: 100%;
            border: 1px solid #e0e0e0;
        }

        .tarjeta {
            background: #fff;
            padding: 44px 36px;
            border-right: 1px solid #e0e0e0;
            border-bottom: 1px solid #e0e0e0;
            transition: background 0.25s;
        }

        .tarjeta:hover { background: #f0f0ee; }

        .tarjeta .ra {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #bbb;
            margin-bottom: 20px;
        }

        .tarjeta .icono {
            font-size: 1.6rem;
            margin-bottom: 16px;
        }

        .tarjeta h2 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #1a1a1a;
        }

        .tarjeta p {
            font-size: 0.82rem;
            color: #888;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .btn {
            display: inline-block;
            padding: 9px 22px;
            border: 1px solid #1a1a1a;
            color: #1a1a1a;
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.25s;
        }

        .btn:hover {
            background: #1a1a1a;
            color: #fff;
        }

        .btn.secundario {
            border-color: #ddd;
            color: #aaa;
        }

        .btn.secundario:hover {
            background: #1a1a1a;
            color: #fff;
            border-color: #1a1a1a;
        }

    </style>
</head>
<body>

    <header>
        <div class="etiqueta">Tarea 9 - DWES</div>
        <h1>Tarea <span>9</span></h1>
        <div class="divisor"></div>
    </header>

    <div class="grid">

        <!-- RA9_d -->
        <div class="tarjeta">
            <div class="ra">RA9_D</div>
            <div class="icono">⬡</div>
            <h2>Repositorio GitHub</h2>
            <p>Código fuente de la tarea publicado en un repositorio público de GitHub.</p>
            <a href="https://github.com/AlumnoAdrian/tarea9-daw" target="_blank" class="btn">Ver repositorio</a>
        </div>

        <!-- RA9_f - Buscador de Razas -->
        <div class="tarjeta">
            <div class="ra">RA9_F</div>
            <div class="icono">◈</div>
            <h2>Buscador de Razas</h2>
            <p>Aplicación que consume la API Dog CEO mediante cURL y muestra imágenes de razas de perros.</p>
            <a href="perros.php" class="btn">Ver aplicación</a>
        </div>

        <!-- RA9_h -->
        <div class="tarjeta">
            <div class="ra">RA9_H</div>
            <div class="icono">◻</div>
            <h2>Documentación</h2>
            <p>Documentación generada con PHPDocumentor a partir de los comentarios del código fuente.</p>
            <a href="doc/index.html" target="_blank" class="btn secundario">Ver documentación</a>
        </div>

    </div>

</body>
</html>