<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/db.php';

$message = '';
$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];

    if (empty($email)) {
        $message = "<div class='error'>El correo no puede estar vacío.</div>";
    } else {

        if (!empty($new_password)) {

            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET email = ?, password = ? WHERE id = ?");
            $stmt->bind_param("ssi", $email, $hashed, $user_id);
        } else {

            $stmt = $conn->prepare("UPDATE users SET email = ? WHERE id = ?");
            $stmt->bind_param("si", $email, $user_id);
        }

        if ($stmt->execute()) {
            $message = "<div class='success'>Datos actualizados correctamente.</div>";
        } else {
            $message = "<div class='error'>Error al actualizar: " . $conn->error . "</div>";
        }
        $stmt->close();
    }
}


$stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($current_username, $current_email);
$stmt->fetch();
$stmt->close();
?>

<?php include 'includes/header.php'; ?>

<h2>Editar Perfil</h2>
<?php echo $message; ?>

<div style="background: #fff; padding: 20px; border: 1px solid #ddd;">
    <p><strong>Usuario:</strong> <?php echo htmlspecialchars($current_username); ?> (No editable)</p>

    <form action="update.php" method="POST">
        <label for="email">Correo Electrónico:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($current_email); ?>" required>

        <label for="new_password">Nueva Contraseña (déjalo en blanco para no cambiarla):</label>
        <input type="password" name="new_password" placeholder="Escribe para cambiarla...">

        <button type="submit">Guardar Cambios</button>
    </form>
    
    <br>
    <a href="index.php">Volver al Inicio</a>
</div>

<?php include 'includes/footer.php'; ?>