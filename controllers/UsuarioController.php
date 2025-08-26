<?php
require_once __DIR__ . '/../models/Usuario.php'; // Incluye el modelo Usuario una sola vez

class UsuarioController { // Controlador que maneja todas las operaciones de usuarios
    private $usuarioModel; // Propiedad privada para almacenar instancia del modelo

    public function __construct() { // Constructor que se ejecuta al crear el controlador
        $this->usuarioModel = new Usuario(); // Inicializa el modelo Usuario
    }

    // ✅ Listar usuarios
    public function index() { // Método para mostrar lista de usuarios
        $usuarios = $this->usuarioModel->obtenerTodos(); // Obtiene todos los usuarios de la BD
        $mensaje = $_GET['mensaje'] ?? ''; // Captura mensaje de éxito de la URL o string vacío
        $error = $_GET['error'] ?? ''; // Captura mensaje de error de la URL o string vacío

        require __DIR__ . '/../views/usuarios/index.php'; // Carga la vista de listado
    }

    // ✅ Crear usuario
    public function crear() { // Método para crear nuevos usuarios
        if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Verifica si es petición POST (envío de formulario)
            $nombre = $_POST['nombre'] ?? ''; // Obtiene nombre del formulario o string vacío
            $email = $_POST['email'] ?? ''; // Obtiene email del formulario o string vacío
            $telefono = $_POST['telefono'] ?? ''; // Obtiene teléfono del formulario o string vacío

            if ($this->usuarioModel->crear($nombre, $email, $telefono)) { // Intenta crear usuario
                header("Location: index.php?mensaje=Usuario creado exitosamente"); // Redirige con mensaje de éxito
            } else { // Si falla la creación
                header("Location: index.php?error=Error al crear usuario"); // Redirige con mensaje de error
            }
            exit; // Detiene ejecución después del redirect
        } else { // Si es petición GET (mostrar formulario)
            require __DIR__ . '/../views/usuarios/crear.php'; // Carga vista del formulario de creación
        }
    }

    // ✅ Editar usuario
    public function editar() { // Método para mostrar formulario de edición
        if (isset($_GET['id'])) { // Verifica que exista el parámetro ID en la URL
            $id = $_GET['id']; // Obtiene el ID del usuario a editar
            $usuario = $this->usuarioModel->obtenerPorId($id); // Busca usuario por ID

            if (!$usuario) { // Si no encuentra el usuario
                header("Location: index.php?error=Usuario no encontrado"); // Redirige con error
                exit; // Detiene ejecución
            }

            require __DIR__ . '/../views/usuarios/editar.php'; // Carga vista de edición con datos del usuario
        }
    }

    // ✅ Actualizar usuario
    public function actualizar() { // Método para procesar actualización de usuario
        if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Verifica que sea petición POST
            $id = $_POST['id']; // Obtiene ID del usuario del formulario
            $nombre = $_POST['nombre']; // Obtiene nuevo nombre del formulario
            $email = $_POST['email']; // Obtiene nuevo email del formulario
            $telefono = $_POST['telefono']; // Obtiene nuevo teléfono del formulario

            if ($this->usuarioModel->actualizar($id, $nombre, $email, $telefono)) { // Intenta actualizar
                header("Location: index.php?mensaje=Usuario actualizado correctamente"); // Redirige con éxito
            } else { // Si falla la actualización
                header("Location: index.php?error=Error al actualizar usuario"); // Redirige con error
            }
            exit; // Detiene ejecución después del redirect
        }
    }

    // ✅ Eliminar usuario
    public function eliminar() { // Método para eliminar usuario
        if (isset($_GET['id'])) { // Verifica que exista ID en la URL
            $id = $_GET['id']; // Obtiene ID del usuario a eliminar
            if ($this->usuarioModel->eliminar($id)) { // Intenta eliminar usuario
                header("Location: index.php?mensaje=Usuario eliminado exitosamente"); // Redirige con éxito
            } else { // Si falla la eliminación
                header("Location: index.php?error=Error al eliminar usuario"); // Redirige con error
            }
            exit; // Detiene ejecución después del redirect
        }
    }
}