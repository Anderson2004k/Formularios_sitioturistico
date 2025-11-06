<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Datos del Sitio Turístico - POST</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #FFD100;
      --secondary: #005C29;
      --accent: #EF3340;
      --dark: #1A1A1A;
      --light: #F8F9FA;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                  url('fondo.png');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      color: var(--light);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      padding: 40px 20px;
    }

    .container {
      background: rgba(255, 255, 255, 0.95);
      color: var(--dark);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.4);
      width: 100%;
      max-width: 750px;
      animation: fadeIn 0.6s ease;
    }

    h1 {
      text-align: center;
      color: var(--secondary);
      margin-bottom: 25px;
    }

    .data-item {
      background: var(--light);
      border-left: 5px solid var(--secondary);
      padding: 15px;
      margin: 10px 0;
      border-radius: 10px;
      box-shadow: 0 5px 10px rgba(0,0,0,0.1);
    }

    .data-item b {
      color: var(--accent);
    }

    img {
      display: block;
      margin: 20px auto;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
      max-width: 100%;
      height: auto;
    }

    .volver {
      display: inline-block;
      margin-top: 25px;
      background: var(--secondary);
      color: white;
      padding: 12px 25px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: all 0.3s ease;
    }

    .volver:hover {
      background: #00451f;
      transform: translateY(-3px);
      box-shadow: 0 5px 10px rgba(0,0,0,0.3);
    }

    footer {
      text-align: center;
      margin-top: 30px;
      color: var(--light);
      opacity: 0.8;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<div class='container'>";
    echo "<h1><i class='fas fa-check-circle'></i> Sitio Turístico Registrado</h1>";

    echo "<div class='data-item'><b>Nombre:</b> " . htmlspecialchars($_POST['nombre']) . "</div>";
    echo "<div class='data-item'><b>Descripción:</b> " . htmlspecialchars($_POST['descripcion']) . "</div>";
    echo "<div class='data-item'><b>Provincia:</b> " . htmlspecialchars($_POST['provincia']) . "</div>";
    echo "<div class='data-item'><b>Tipo de turismo:</b> " . htmlspecialchars($_POST['tipo']) . "</div>";

    if (!empty($_POST['servicios'])) {
        echo "<div class='data-item'><b>Servicios:</b> " . implode(", ", $_POST['servicios']) . "</div>";
    } else {
        echo "<div class='data-item'><b>Servicios:</b> Ninguno seleccionado</div>";
    }

    echo "<div class='data-item'><b>Correo de contacto:</b> " . htmlspecialchars($_POST['correo']) . "</div>";
    echo "<div class='data-item'><b>Fecha de registro:</b> " . htmlspecialchars($_POST['fecha']) . "</div>";

    // Procesamiento de imagen
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $carpeta = "uploads/";
        if (!file_exists($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        $nombreArchivo = basename($_FILES['imagen']['name']);
        $destino = $carpeta . $nombreArchivo;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
            echo "<div class='data-item'><b>Imagen cargada correctamente:</b></div>";
            echo "<img src='$destino' alt='Imagen del sitio turístico'>";
        } else {
            echo "<div class='data-item'><b>Error al subir la imagen.</b></div>";
        }
    } else {
        echo "<div class='data-item'><b>No se subió ninguna imagen.</b></div>";
    }

    echo "<a href='formulario_post.html' class='volver'><i class='fas fa-arrow-left'></i> Volver al formulario</a>";
    echo "</div>";
} else {
    echo "<p>No se recibieron datos del formulario.</p>";
}
?>

<footer>
  <p>© 2023 Ministerio de Turismo de Ecuador | Promoviendo los destinos más bellos de nuestro país</p>
</footer>

</body>
</html>
