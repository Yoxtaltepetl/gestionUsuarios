<?php

session_start();


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

require_once 'config/db.php';


$sql = "SELECT id, username, email, role, created_at FROM users";
$result = $conn->query($sql);
?>

<?php 

include 'includes/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fa-solid fa-users-gear"></i> Gestión de Usuarios</h2>
</div>

<div class="card p-3 border-0 bg-transparent">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle shadow-sm" style="border-radius: 10px; overflow: hidden;">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td class="fw-bold"><?php echo htmlspecialchars($row['username']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td>
                                <?php if($row['role'] == 'admin'): ?>
                                    <span class="badge bg-warning text-dark">Admin</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">User</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                            <td>
                                <?php if($row['id'] != $_SESSION['user_id']): ?>
                                    <a href="delete_user.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('¿Estás SEGURO de eliminar a este usuario? Esta acción no se puede deshacer.');"
                                       title="Eliminar usuario">
                                       <i class="fa-solid fa-trash"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted fst-italic"><small>Tu cuenta</small></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center py-3">No hay usuarios registrados.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>