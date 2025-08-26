<?php
require_once __DIR__ . '/../config/database.php'; // Incluye configuración de base de datos
require_once __DIR__ . '/../models/Usuario.php'; // Incluye modelo Usuario

// Obtener acción de la URL
$action = $_GET['action'] ?? 'listar'; // Obtiene acción o 'listar' por defecto
$id = $_GET['id'] ?? ''; // Obtiene ID o string vacío por defecto

// Instanciar modelo
$usuario = new Usuario(); // Crea instancia del modelo Usuario

// Variables para mensajes
$mensaje = $_GET['mensaje'] ?? ''; // Mensaje de éxito desde URL
$error = $_GET['error'] ?? ''; // Mensaje de error desde URL

// Manejo de acciones
switch($action) { // Switch para manejar diferentes acciones
    case 'crear': // Si la acción es crear
        header("Location: crear.php"); // Redirige a formulario de creación
        exit(); // Termina ejecución después del redirect
        break;
        
    case 'editar': // Si la acción es editar
        header("Location: editar.php?id=" . $id); // Redirige a formulario de edición con ID
        exit(); // Termina ejecución
        break;
        
    case 'eliminar': // Si la acción es eliminar
        if($id && $usuario->eliminar($id)) { // Verifica ID y ejecuta eliminación
            header("Location: index.php?mensaje=Usuario eliminado exitosamente"); // Redirect con éxito
        } else { // Si falla la eliminación
            header("Location: index.php?error=Error al eliminar usuario"); // Redirect con error
        }
        exit(); // Termina ejecución
        break;
        
    case 'listar': // Si la acción es listar
    default: // O acción por defecto
        // Obtener todos los usuarios
        $usuarios = $usuario->obtenerTodos(); // Obtiene lista completa de usuarios
        break;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"> <!-- Codificación de caracteres UTF-8 -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsive design -->
    <title>Sistema de Usuarios</title> <!-- Título de la página -->
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> <!-- CDN de Bootstrap 5 -->
</head>
<body>
    <div class="container mt-4"> <!-- Container Bootstrap con margen superior -->
        <h1 class="mb-4">Sistema de Gestión de Usuarios</h1> <!-- Título con margen inferior -->
        
        <!-- Mensajes -->
        <?php if(!empty($mensaje)): ?> <!-- Si existe mensaje de éxito -->
            <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div> <!-- Alert verde de Bootstrap -->
        <?php endif; ?>
        
        <?php if(!empty($error)): ?> <!-- Si existe mensaje de error -->
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div> <!-- Alert rojo de Bootstrap -->
        <?php endif; ?>
        
        <!-- Botón crear -->
        <a href="index.php?action=crear" class="btn btn-success mb-3">+ Nuevo Usuario</a> <!-- Botón verde con margen inferior -->
        
        <!-- Tabla de usuarios -->
        <table class="table table-striped table-hover"> <!-- Tabla Bootstrap con estilos -->
            <thead class="table-dark"> <!-- Encabezado oscuro -->
                <tr>
                    <th>ID</th> <!-- Columna ID -->
                    <th>Nombre</th> <!-- Columna Nombre -->
                    <th>Email</th> <!-- Columna Email -->
                    <th>Teléfono</th> <!-- Columna Teléfono -->
                    <th>Fecha Creación</th> <!-- Columna Fecha -->
                    <th>Acciones</th> <!-- Columna Acciones -->
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($usuarios)): ?> <!-- Si existen usuarios -->
                    <?php foreach($usuarios as $user): ?> <!-- Itera cada usuario -->
                        <tr>
                            <td><?= $user['id'] ?></td> <!-- Muestra ID sin escapar (es entero) -->
                            <td><?= htmlspecialchars($user['nombre']) ?></td> <!-- Muestra nombre escapado -->
                            <td><?= htmlspecialchars($user['email']) ?></td> <!-- Muestra email escapado -->
                            <td><?= htmlspecialchars($user['telefono'] ?? '') ?></td> <!-- Muestra teléfono escapado o vacío -->
                            <td><?= date('d/m/Y H:i', strtotime($user['fecha_creacion'])) ?></td> <!-- Formatea fecha -->
                            <td>
                                <a href="index.php?action=editar&id=<?= $user['id'] ?>" class="btn btn-warning btn-sm">Editar</a> <!-- Botón editar amarillo pequeño -->
                                <a href="index.php?action=eliminar&id=<?= $user['id'] ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirmarEliminacion('<?= htmlspecialchars($user['nombre']) ?>')">Eliminar</a> <!-- Botón eliminar rojo con confirmación -->
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?> <!-- Si no hay usuarios -->
                    <tr>
                        <td colspan="6" class="text-center text-muted">No hay usuarios registrados</td> <!-- Mensaje centrado -->
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> <!-- JavaScript de Bootstrap -->
    <script>
        function confirmarEliminacion(nombre) { // Función JavaScript para confirmación
            return confirm('¿Está seguro de eliminar al usuario "' + nombre + '"?\nEsta acción no se puede deshacer.'); // Muestra diálogo de confirmación
        }
    </script>
</body>
</html>