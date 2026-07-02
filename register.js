function mostrarPassword(id) {
    var input = document.getElementById(id);
    if (input.type === "password") {
        input.type = "text";
    } else {
        input.type = "password";
    }
}

var password = document.getElementById("password");
var confirmar = document.getElementById("confirmar");
var barra = document.getElementById("barra");
var textoBarra = document.getElementById("textoBarra");
var coincide = document.getElementById("coincide");

password.addEventListener("input", function() {
    var valor = password.value;

    var tieneLargo = valor.length >= 8;
    var tieneMayuscula = /[A-Z]/.test(valor);
    var tieneMinuscula = /[a-z]/.test(valor);
    var tieneNumero = /[0-9]/.test(valor);
    var tieneSimbolo = /[^A-Za-z0-9]/.test(valor);

    cambiarRegla("r1", tieneLargo);
    cambiarRegla("r2", tieneMayuscula);
    cambiarRegla("r3", tieneMinuscula);
    cambiarRegla("r4", tieneNumero);
    cambiarRegla("r5", tieneSimbolo);

    var puntos = 0;
    if (tieneLargo) puntos = puntos + 1;
    if (tieneMayuscula) puntos = puntos + 1;
    if (tieneMinuscula) puntos = puntos + 1;
    if (tieneNumero) puntos = puntos + 1;
    if (tieneSimbolo) puntos = puntos + 1;

    actualizarBarra(puntos);
    revisarCoincidencia();
});

password.addEventListener("blur", function() {
    if (password.value != "" && password.value.length < 8) {
        alert("Tu contraseña es muy corta, te recomendamos al menos 8 caracteres");
    }
});

confirmar.addEventListener("input", revisarCoincidencia);

// Cuando el usuario SALE del campo de confirmar contraseña,
// avisamos si no coincide con la primera
confirmar.addEventListener("blur", function() {
    if (confirmar.value != "" && confirmar.value != password.value) {
        alert("Las contraseñas no coinciden, revisalas");
    }
});

function cambiarRegla(id, cumple) {
    var elemento = document.getElementById(id);
    if (cumple) {
        elemento.classList.add("bien");
        elemento.innerHTML = elemento.innerHTML.replace("✗", "✓");
    } else {
        elemento.classList.remove("bien");
        elemento.innerHTML = elemento.innerHTML.replace("✓", "✗");
    }
}

function actualizarBarra(puntos) {
    if (puntos == 0) {
        barra.style.width = "0%";
        textoBarra.innerHTML = "Escribe una contraseña segura";
    } else if (puntos == 1) {
        barra.style.width = "20%";
        barra.style.background = "red";
        textoBarra.innerHTML = "Muy debil";
    } else if (puntos == 2) {
        barra.style.width = "40%";
        barra.style.background = "orange";
        textoBarra.innerHTML = "Debil";
    } else if (puntos == 3) {
        barra.style.width = "60%";
        barra.style.background = "gold";
        textoBarra.innerHTML = "Regular";
    } else if (puntos == 4) {
        barra.style.width = "80%";
        barra.style.background = "deepskyblue";
        textoBarra.innerHTML = "Buena";
    } else {
        barra.style.width = "100%";
        barra.style.background = "green";
        textoBarra.innerHTML = "Contraseña segura";

        // Aqui SI tiene sentido un alert: la contraseña llego al maximo de seguridad
        alert("¡Excelente! Tu contraseña es muy segura");
    }
}

function revisarCoincidencia() {
    if (confirmar.value == "") {
        coincide.innerHTML = "";
    } else if (password.value == confirmar.value) {
        coincide.innerHTML = "✓ Las contraseñas coinciden";
        coincide.style.color = "green";
    } else {
        coincide.innerHTML = "✗ Las contraseñas no coinciden";
        coincide.style.color = "red";
    }
}