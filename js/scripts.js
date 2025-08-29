// Validar que los campos de registro no estén vacíos
function validateRegisterForm() {
  const nombre = document.forms["registerForm"]["nombre"].value;
  const rut = document.forms["registerForm"]["rut"].value;
  const correo = document.forms["registerForm"]["correo"].value;
  const contrasena = document.forms["registerForm"]["contrasena"].value;

  if (nombre === "" || rut === "" || correo === "" || contrasena === "") {
    alert("Todos los campos son obligatorios");
    return false;
  }
}

// Validar que los campos de inicio de sesión no estén vacíos
function validateLoginForm() {
  const correo = document.forms["loginForm"]["correo"].value;
  const contrasena = document.forms["loginForm"]["contrasena"].value;

  if (correo === "" || contrasena === "") {
    alert("Por favor, completa ambos campos");
    return false;
  }
}
