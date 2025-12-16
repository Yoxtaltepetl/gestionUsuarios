<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require_once 'config/db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Por favor completa todos los campos.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $username, $hashed_password, $role);
            $stmt->fetch();

 
            if (password_verify($password, $hashed_password)) {
           
                
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $role;

                header("Location: index.php");
                exit; 
            } else {
                $error = "La contraseña es incorrecta.";
            }
        } else {
            $error = "No existe una cuenta con ese correo.";
        }
        $stmt->close();
    }
}
?>

<?php include 'includes/header.php'; ?>

<h2>Iniciar Sesión</h2>

<?php if($error): ?>
    <div class="error" style="background: #ffcccc; padding: 10px; border: 1px solid red;">
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<div class="row justify-content-center mt-5">
    
    <div class="col-12 col-md-6 col-lg-4">
        
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5">
                
                <div class="text-center mb-4">
                    <h3 class="fw-bold"><i class="fa-solid fa-user-circle"></i> Iniciar Sesión</h3>
                    <p class="text-muted small">Ingresa tus credenciales para acceder</p>
                </div>

                <?php if($error): ?>
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        <div><?php echo $error; ?></div>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label text-secondary">Correo Electrónico</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark text-light border-secondary"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control" id="email" placeholder="nombre@ejemplo.com" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label text-secondary">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark text-light border-secondary"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="password" class="form-control" id="password" placeholder="******" required>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold">Entrar</button>
                    </div>
                </form>

            </div>
            <div class="card-footer text-center py-3 border-0 bg-transparent">
                <small class="text-muted">¿No tienes cuenta? <a href="register.php" class="text-decoration-none fw-bold text-info">Regístrate aquí</a></small>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>