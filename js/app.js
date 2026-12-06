/* ============================================================
   app.js — AVS.04.04.01 Carga de una aplicación web en un host
   Versión de demostración para Netlify (hosting estático).

   IMPORTANTE: Netlify solo sirve archivos estáticos (HTML, CSS
   y JavaScript). No ejecuta PHP ni aloja MySQL. Por eso, en
   esta versión publicada, el inicio de sesión y el registro
   se validan en el navegador con JavaScript, usando los
   mismos usuarios de prueba de la base de datos bd_awmixto.

   La versión completa con PHP y MySQL es la de la práctica
   AVS.03.06.01 y sigue funcionando en local con Apache y MariaDB
   instalados en CachyOS (carpeta /srv/http/AVS_03_06_01).
   ============================================================ */

// Usuarios de prueba, iguales a los de la tabla `usuarios`.
// En la aplicación real, estos datos viven en MySQL y los
// compara login.php con PHP; aquí se comparan en el navegador.
var USUARIOS_PRUEBA = [
  {
    clave: "admin",
    correo: "admin@utez.edu.mx",
    contra: "Admin123*",
    perfil: 1,
    perfilNombre: "Administrador"
  },
  {
    clave: "usuario",
    correo: "usuario@utez.edu.mx",
    contra: "User123*",
    perfil: 2,
    perfilNombre: "Usuario"
  }
];

// Usuarios registrados desde el formulario (se guardan solo
// en este navegador, con localStorage, como demostración).
function obtenerRegistrados() {
  try {
    return JSON.parse(localStorage.getItem("usuarios_registrados")) || [];
  } catch (e) {
    return [];
  }
}

function guardarRegistrado(usuario) {
  var lista = obtenerRegistrados();
  lista.push(usuario);
  localStorage.setItem("usuarios_registrados", JSON.stringify(lista));
}

// Muestra un mensaje dentro del cuadro #mensaje de la página.
function mostrarMensaje(texto, tipo) {
  var caja = document.getElementById("mensaje");
  if (!caja) return;
  caja.textContent = texto;
  caja.className = "mensaje " + tipo; // "error" o "exito"
}

// Guarda quién inició sesión y abre la pantalla principal.
function entrarComo(usuario) {
  sessionStorage.setItem("sesion_usuario", JSON.stringify(usuario));
  window.location.href = "principal.html";
}

/* ---------- 1. INICIO DE SESIÓN (index.html) ---------- */
var formLogin = document.getElementById("formLogin");
if (formLogin) {
  formLogin.addEventListener("submit", function (evento) {
    evento.preventDefault(); // No recargar la página

    var correo = document.getElementById("correo").value.trim();
    var contra = document.getElementById("contra").value;

    // Validación 1: campos vacíos
    if (correo === "" || contra === "") {
      mostrarMensaje("Escribe tu correo y tu contraseña.", "error");
      return;
    }

    // Validación 2: formato del correo
    if (correo.indexOf("@") === -1 || correo.indexOf(".") === -1) {
      mostrarMensaje("Escribe un correo válido, por ejemplo: nombre@utez.edu.mx.", "error");
      return;
    }

    // Búsqueda del usuario: primero en los de prueba, luego en los registrados
    var todos = USUARIOS_PRUEBA.concat(obtenerRegistrados());
    var encontrado = null;
    for (var i = 0; i < todos.length; i++) {
      if (todos[i].correo === correo && todos[i].contra === contra) {
        encontrado = todos[i];
        break;
      }
    }

    if (!encontrado) {
      mostrarMensaje("Correo o contraseña incorrectos. Revisa tus datos.", "error");
      return;
    }

    entrarComo(encontrado);
  });
}

/* ---------- 2. REGISTRO DE USUARIO (registro.html) ---------- */
var formRegistro = document.getElementById("formRegistro");
if (formRegistro) {
  formRegistro.addEventListener("submit", function (evento) {
    evento.preventDefault();

    var clave = document.getElementById("clave").value.trim();
    var correo = document.getElementById("correo").value.trim();
    var contra = document.getElementById("contra").value;
    var perfil = document.getElementById("perfil").value;

    // Los 4 campos son obligatorios
    if (clave === "" || correo === "" || contra === "" || perfil === "") {
      mostrarMensaje("Llena los 4 campos para registrarte.", "error");
      return;
    }

    if (correo.indexOf("@") === -1 || correo.indexOf(".") === -1) {
      mostrarMensaje("Escribe un correo válido, por ejemplo: nombre@utez.edu.mx.", "error");
      return;
    }

    if (contra.length < 6) {
      mostrarMensaje("La contraseña debe tener al menos 6 caracteres.", "error");
      return;
    }

    // El correo no debe estar registrado antes
    var todos = USUARIOS_PRUEBA.concat(obtenerRegistrados());
    for (var i = 0; i < todos.length; i++) {
      if (todos[i].correo === correo) {
        mostrarMensaje("Ese correo ya está registrado. Inicia sesión.", "error");
        return;
      }
    }

    var nuevo = {
      clave: clave,
      correo: correo,
      contra: contra,
      perfil: parseInt(perfil, 10),
      perfilNombre: perfil === "1" ? "Administrador" : "Usuario"
    };
    guardarRegistrado(nuevo);

    mostrarMensaje("Registro exitoso. Ahora inicia sesión con tu correo.", "exito");
    formRegistro.reset();

    // Después de 2 segundos, lleva al inicio de sesión
    setTimeout(function () {
      window.location.href = "index.html";
    }, 2000);
  });
}

/* ---------- 3. PANTALLA PRINCIPAL (principal.html) ---------- */
var nombreUsuario = document.getElementById("nombreUsuario");
if (nombreUsuario) {
  var sesion = null;
  try {
    sesion = JSON.parse(sessionStorage.getItem("sesion_usuario"));
  } catch (e) {
    sesion = null;
  }

  // Sin sesión no se puede ver esta pantalla: regreso al inicio
  if (!sesion) {
    window.location.href = "index.html";
  } else {
    // Foto de perfil: la inicial de la clave del usuario
    var foto = document.getElementById("fotoPerfil");
    if (foto) foto.textContent = sesion.clave.charAt(0).toUpperCase();
    nombreUsuario.textContent = sesion.clave + " (" + sesion.perfilNombre + ")";
    document.getElementById("tituloPrincipal").textContent =
      "Bienvenido, " + sesion.clave;
  }
}

// Botón "Cerrar sesión": borra la sesión y vuelve al inicio
var btnSalir = document.getElementById("btnSalir");
if (btnSalir) {
  btnSalir.addEventListener("click", function () {
    sessionStorage.removeItem("sesion_usuario");
    window.location.href = "index.html";
  });
}
