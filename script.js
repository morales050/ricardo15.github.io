const form = document.getElementById("form-persona");
const mensaje = document.getElementById("mensaje");

function actualizarTotales() {
    fetch("totales.php")
        .then(res => res.json())
        .then(data => {
            document.getElementById("total-si").innerText = data.si;
            document.getElementById("total-no").innerText = data.no;
        });
}

actualizarTotales();

form.addEventListener("submit", function(e) {
    e.preventDefault();

    const datos = {
        nombre: document.getElementById("nombre").value,
        apellido: document.getElementById("apellido").value,
        email: document.getElementById("email").value,
        telefono: document.getElementById("telefono").value,
        direccion: document.getElementById("direccion").value,
        respuesta_si_no: document.querySelector('input[name="respuesta_si_no"]:checked').value
    };

    fetch("conexion.php", {
        method: "POST",
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(datos)
    })
    .then(res => res.text())
    .then(respuesta => {
        mensaje.innerText = respuesta;
        form.reset();
        actualizarTotales();
    })
    .catch(err => {
        mensaje.innerText = "Error al registrar: " + err;
    });
});