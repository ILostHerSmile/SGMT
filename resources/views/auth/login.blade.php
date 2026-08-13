<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ingreso al Sistema</title>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="login-container">

    <div class="logo-box">
        <img src="{{ asset('img/logo.jpeg') }}" alt="Logo">
    </div>

    <h1>Ingreso al Sistema</h1>

    <form method="POST" action="/login" class="login-form">
        @csrf

        <label>Rol</label>
        <select name="role" required>
            <option value="" disabled selected>Seleccione</option>
            <option value="ADMIN">Administrador</option>
            <option value="CAJERO">Cajero</option>
        </select>

        <label>Contraseña</label>
        <div class="password-box">
            <input type="password" name="password" id="password" required>
            <button type="button" class="eye" onclick="togglePassword()">👁</button>
        </div>

        @if($errors->any())
            <small style="color:red">{{ $errors->first() }}</small>
        @endif

        <button class="btn-login">Ingresar</button>
    </form>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
