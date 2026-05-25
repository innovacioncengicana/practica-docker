const form = document.querySelector('#formPersona');
const lista = document.querySelector('#listaPersonas');
const mensaje = document.querySelector('#mensaje');

function mostrarMensaje(texto, tipo) {
  mensaje.textContent = texto;
  mensaje.className = `mensaje ${tipo}`;
}

async function cargarPersonas() {
  const respuesta = await fetch('api.php');
  const personas = await respuesta.json();

  lista.innerHTML = '';

  if (personas.length === 0) {
    lista.innerHTML = '<li>No hay personas guardadas.</li>';
    return;
  }

  personas.forEach((persona) => {
    const item = document.createElement('li');
    item.innerHTML = `
      <span>${persona.nombre}</span>
      <span class="correo">${persona.correo}</span>
    `;
    lista.appendChild(item);
  });
}

form.addEventListener('submit', async (event) => {
  event.preventDefault();

  const datos = new FormData(form);
  const respuesta = await fetch('api.php', {
    method: 'POST',
    body: datos,
  });

  const resultado = await respuesta.json();

  if (!respuesta.ok) {
    mostrarMensaje(resultado.error || 'Ocurrio un error.', 'error');
    return;
  }

  form.reset();
  mostrarMensaje('Persona guardada correctamente.', 'ok');
  cargarPersonas();
});

cargarPersonas();
