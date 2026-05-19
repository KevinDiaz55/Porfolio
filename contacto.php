<?php include 'includes/header.php';?>

<section class="hero">
    <div class="hero-content">
        <h1>Contactame</h1>
        <p>Complete los campos para comunicarme contigo</p>
        <form id="formContacto" class="cta-group">
            <label for="nombre">Nombre Completo: </label>
            <input type="text" id="nombre" name="nombre" placeholder="Ej. Carlos Viteri">
            <span id="error" class="msj-error"></span>

            <label for="email">Correo Electronico: </label>
            <input type="email" id="email" name="email" placeholder="Ej. kevin@gmail.com">
            <span id="error" class="msj-error"></span>

            <label for="cedula">Cedula: </label>
            <input type="number" id="cedula" name="cedula" placeholder="1234567890">
            <span id="error" class="msj-error"></span>

            <label for="telefono">Telefono: </label>
            <input type="number" id="telefono" name="telefono" min="0" max="9999999999" placeholder="Ej. 0999999999">
            <span id="error" class="msj-error"></span>

            <textarea name="mensaje" id="mensaje">Mensaje</textarea>
            <span id="error" class="msj-error"></span>

            <button type="submit" id="enviar" name="enviar">Enviar</button>
</form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php';?>