var formularioLogin = document.querySelector("form");

formularioLogin.addEventListener("submit", function(evento) {
    var hayError = false;

    var correo = document.querySelector('[name="correo"]').value.trim();
    var password = document.querySelector('[name="password"]').value;

    // Validamos que el correo tenga formato correcto
    var formatoCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!formatoCorreo.test(correo)) {
        alert("El correo no es valido");
        hayError = true;
    }

    if (password == "") {
        alert("La contraseña es obligatoria");
        hayError = true;
    }

    if (hayError) {
        evento.preventDefault();
    }
});