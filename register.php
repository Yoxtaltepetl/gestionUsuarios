<?php

require_once 'config/db.php';


$error = '';
$success = '';


if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($email) || empty($password)) {
        $error = "Por favor completa todos los campos.";
    } elseif ($password !== $confirm_password) {
        $error = "Las contraseñas no coinciden.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $email, $username); 
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "El usuario o correo ya están registrados.";
        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insert_stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $insert_stmt->bind_param("sss", $username, $email, $hashed_password);

            if ($insert_stmt->execute()) {
                $success = "¡Registro exitoso! Ahora puedes iniciar sesión.";
            } else {
                $error = "Error al registrar: " . $conn->error;
            }
            $insert_stmt->close();
        }
        $stmt->close();
    }
}
?>

<?php include 'includes/header.php'; ?>

<h2>Crear Cuenta</h2>

<?php if ($error): ?>
    <div class="error" style="background: #ffcccc; padding: 10px; margin-bottom: 10px; border: 1px solid red;">
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="success" style="background: #ccffcc; padding: 10px; margin-bottom: 10px; border: 1px solid green;">
        <?php echo $success; ?>
        <p><a href="login.php">Ir a Iniciar Sesión</a></p>
    </div>
<?php endif; ?>

<form action="register.php" method="POST">
    <div class="mb-3">
        <label for="username" class="form-label tex">Nombre de Usuario:</label>
        <div class="input-group">
            <span class="input-group-text bg-dark text-light border-secondary"><i
                    class="fa-solid fa-user"></i></span>
            <input type="text" name="username" id="username" class="form-control" required
                value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>">
        </div>

    </div>

    <div class="mb-4">

        <label for="email">Correo Electrónico:</label>
        <div class="input-group">
            <span class="input-group-text bg-dark text-light border-secondary"><i
                    class="fa-solid fa-envelope"></i></span>
            <input type="email" name="email" id="email" class="form-control" required
                value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
        </div>

    </div>

    <div class="mb-4">

        <label for="password">Contraseña:</label>
        <div class="input-group">
            <span class="input-group-text bg-dark text-light border-secondary"><i
                    class="fa-solid fa-lock"></i></span>
            <input type="password" name="password" id="password" class="form-control" required minlength="6">
        </div>

    </div>


    <div class="mb-4">

        <label for="confirm_password">Confirmar Contraseña:</label>
        <div class="input-group">
            <span class="input-group-text bg-dark text-light border-secondary"><i
                    class="fa-solid fa-lock"></i></span>
            <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
        </div>

    </div>








    <button type="submit">Registrarse</button>
</form>

<p>¿Ya tienes cuenta? <a href="login.php">Inicia Sesión aquí</a></p>

<?php include 'includes/footer.php'; ?>