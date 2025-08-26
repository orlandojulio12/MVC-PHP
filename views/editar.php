<?php
require_once __DIR__ . '/../config/database.php'; // Incluye configuración de base de datos
require_once __DIR__ . '/../models/Usuario.php'; // Incluye modelo Usuario

$errores = []; // Array para almacenar errores de validación
$usuario = new Usuario(); // Crea instancia del modelo Usuario

// Obtener ID del usuario
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0; // Obtiene ID de URL y convierte a entero

if($id <= 0) { // Valida que el ID sea válido
    header("Location: index.php?error=ID de usuario inválido"); // Redirige con error
    exit(); // Termina ejecución
}

// Cargar datos del usuario
$usuarioData = $usuario->obtenerPorId($id); // Busca usuario por ID en la base de datos
if(!$usuarioData) { // Si no encuentra el usuario
    header("Location: index.php?error=Usuario no encontrado"); // Redirige con error
    exit(); // Termina ejecución
}

// Variables para el formulario
$nombre = $usuarioData['nombre']; // Asigna nombre actual del usuario
$email = $usuarioData['email']; // Asigna email actual del usuario
$telefono = $usuarioData['telefono']; // Asigna teléfono actual del usuario

// Procesar formulario si es POST
if($_POST) { // Verifica si se enviaron datos por POST
    $nombre = trim($_POST['nombre']); // Obtiene nuevo nombre y elimina espacios
    $email = trim($_POST['email']); // Obtiene nuevo email y elimina espacios
    $telefono = trim($_POST['telefono']); // Obtiene nuevo teléfono y elimina espacios
    
    // Validaciones
    if(empty($nombre)) { // Verifica si el nombre está vacío
        $errores[] = "El nombre es obligatorio"; // Agrega error al array
    }
    
    if(empty($email)) { // Verifica si el email está vacío
        $errores[] = "El email es obligatorio"; // Agrega error al array
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) { // Valida formato de email
        $errores[] = "El email no es válido"; // Agrega error de formato
    }
    
    // Si no hay errores, actualizar usuario
    if(empty($errores)) { // Si el array de errores está vacío
        if($usuario->actualizar($id, $nombre, $email, $telefono)) { // Intenta actualizar usuario
            header("Location: index.php?mensaje=Usuario actualizado exitosamente"); // Redirige con éxito
            exit(); // Termina ejecución
        } else { // Si falla la actualización
            $errores[] = "Error al actualizar usuario"; // Agrega error de base de datos
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"> <!-- Codificación de caracteres UTF-8 -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsive design -->
    <title>Editar Usuario</title> <!-- Título de la página -->
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> <!-- CDN de Bootstrap 5 -->
</head>
<body>
    <div class="container mt-4"> <!-- Container Bootstrap con margen superior -->
        <div class="row justify-content-center"> <!-- Fila centrada -->
            <div class="col-md-6"> <!-- Columna responsive de 6/12 en escritorio -->
                <h1 class="mb-4">Editar Usuario</h1> <!-- Título con margen inferior -->
                
                <!-- Mostrar errores -->
                <?php if(!empty($errores)): ?> <!-- Si existen errores -->
                    <div class="alert alert-danger"> <!-- Alert rojo de Bootstrap -->
                        <ul class="mb-0"> <!-- Lista sin margen inferior -->
                            <?php foreach($errores as $error): ?> <!-- Itera cada error -->
                                <li><?= htmlspecialchars($error) ?></li> <!-- Muestra error escapado -->
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <!-- Formulario -->
                <form method="POST"> <!-- Formulario que envía a la misma página -->
                    <div class="mb-3"> <!-- Grupo de campo con margen inferior -->
                        <label for="nombre" class="form-label">Nombre *</label> <!-- Label de Bootstrap -->
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="<?= htmlspecialchars($nombre) ?>" required> <!-- Input Bootstrap con valor actual -->
                    </div>
                    
                    <div class="mb-3"> <!-- Grupo de campo -->
                        <label for="email" class="form-label">Email *</label> <!-- Label de email -->
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= htmlspecialchars($email) ?>" required> <!-- Input email Bootstrap con valor actual -->
                    </div>
                    
                    <div class="mb-3"> <!-- Grupo de campo -->
                        <label for="telefono" class="form-label">Teléfono</label> <!-- Label opcional -->
                        <input type="text" class="form-control" id="telefono" name="telefono" 
                               value="<?= htmlspecialchars($telefono) ?>"> <!-- Input teléfono con valor actual -->
                    </div>
                    
                    <div class="d-grid gap-2 d-md-block"> <!-- Grid responsive para botones -->
                        <button type="submit" class="btn btn-primary">Actualizar Usuario</button> <!-- Botón submit azul -->
                        <a href="index.php" class="btn btn-secondary">Cancelar</a> <!-- Botón cancelar gris -->
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> <!-- JavaScript de Bootstrap -->
</body>
</html>