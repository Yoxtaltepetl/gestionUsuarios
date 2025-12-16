<?php include 'includes/header.php'; ?>

<h1>Bienvenido al Sistema</h1>

<?php if(isset($_SESSION['user_id'])): ?>
    <div style="background: #e3f2fd; padding: 20px; border-radius: 5px;">
        <h3>¡Hola de nuevo, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h3>
        <p>Has iniciado sesión correctamente.</p>
        <p>Tu rol es: <strong><?php echo $_SESSION['role']; ?></strong></p>
        
        <a href="update.php"><button style="width: auto; background: #28a745;">Editar mi Perfil</button></a>
    </div>

<?php else: ?>
    <p>Por favor, inicia sesión o regístrate para acceder al panel.</p>
    <a href="login.php"><button style="width: auto;">Iniciar Sesión</button></a>
    <a href="register.php"><button style="width: auto; background: #6c757d;">Registrarse</button></a>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>