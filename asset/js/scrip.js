const btntheme = document.querySelector('#theme-toggle');
const body = document.body;

// Recuperar preferencia guardada
const temausuario = localStorage.getItem('theme');
if (temausuario === 'dark') {
    body.classList.add('dark-mode');
}

// Escuchar el evento click del tema
if (btntheme) {
    btntheme.addEventListener('click', () => {
        body.classList.toggle('dark-mode');
        localStorage.setItem('theme', body.classList.contains('dark-mode') ? 'dark' : 'light');
    });
}

function copiarEmail() {
    const email = document.getElementById('user-email').innerText;
    navigator.clipboard.writeText(email);
}
function validar_cedula(cedula){

    let digitos = cedula.split('').map(Number);

    if(digitos.length !== 10) return false;


    let provincias = (digitos[0] * 10) + digitos[1];
    if(provincias < 1 || provincias > 24) return false;
 
    let suma = 0;

    for(let i = 0; i < 9; i++){
        let multi = 0;
        if(i % 2 === 0){
            multi = 2;
        } else {
            multi = 1;
        }

        let resultado = digitos[i] * multi;

        if(resultado > 9){
            resultado = resultado - 9;
        }
        suma = suma + resultado;
        
    } 

    let total = (10 - (suma % 10)) % 10;        

    if(total === digitos[9]){
        return "Es valido";
    } else {
        return "Invalido";
    }
}
const form = document.querySelector('#formContacto');

if (form) {
    console.log("Formulario encontrado, listo para validar."); 

    form.addEventListener('submit', function (e) {
        e.preventDefault(); // Detiene el refresco de la página

        const nombre = document.querySelector('#nombre').value;
        const email = document.querySelector('#email').value;
        const cedula = document.querySelector('#cedula').value;
        const telefono = document.querySelector('#telefono').value;
        const mensaje = document.querySelector('#mensaje').value;

        const resultadoCedula = validar_cedula(cedula);

        if (resultadoCedula === "Es valido") {
            // 1. Preparamos los datos para enviarlos al servidor
            const datos = new FormData();
            datos.append('nombre', nombre);
            datos.append('email', email);
            datos.append('cedula', cedula);
            datos.append('telefono', telefono);
            datos.append('mensaje', mensaje);

            // 2. Usamos AJAX (Fetch) para guardar en el archivo de texto
            fetch('guardar_contacto.php', {
                method: 'POST',
                body: datos
            })
            .then(res => res.text())
            .then(respuesta => {
                // 3. Cuando el servidor responde, mostramos el alert
                const resumen = `
                    ¡DATOS GUARDADOS CON ÉXITO!
                    ---------------------------
                    Nombre: ${nombre}
                    Email: ${email}
                    Cédula: ${cedula} (VÁLIDA)
                    Respuesta Servidor: ${respuesta}
                `;
                alert(resumen);
                form.reset(); // Limpia el formulario
            })
            .catch(error => {
                alert("Error al conectar con el servidor");
                console.error(error);
            });

        } else {
            alert("Error: La cédula ingresada no es válida. Revisa los datos.");
        }
    });
}