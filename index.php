<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Practica PHP y MySQL</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container">
    <section class="panel">
      <h1>Registro basico</h1>
      <p>Guarda personas en una base de datos MySQL usando PHP.</p>

      <form id="formPersona">
        <label>
          Nombre
          <input type="text" name="nombre" placeholder="Ej. Ana Lopez" required>
        </label>

        <label>
          Correo
          <input type="email" name="correo" placeholder="ana@email.com" required>
        </label>

        <button type="submit">Guardar</button>
      </form>

      <p id="mensaje" class="mensaje"></p>
    </section>

    <section class="panel">
      <h2>Personas guardadas</h2>
      <ul id="listaPersonas" class="lista"></ul>
    </section>
  </main>

  <script src="script.js"></script>
</body>
</html>
