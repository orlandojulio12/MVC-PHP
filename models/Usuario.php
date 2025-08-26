<?php
require_once __DIR__ . '/../config/database.php'; // Incluye la clase Database para conexión

class Usuario { // Modelo que representa la entidad Usuario y maneja datos
    private $conn; // Propiedad para almacenar conexión PDO
    private $table = "usuarios"; // Nombre de la tabla en la base de datos

    public function __construct() { // Constructor que inicializa la conexión
        $database = new Database(); // Crea instancia de la clase Database
        $this->conn = $database->conectar(); // Obtiene y almacena la conexión PDO
    }

    // ✅ Obtener todos los usuarios
    public function obtenerTodos() { // Método para recuperar todos los usuarios
        $query = "SELECT * FROM " . $this->table . " ORDER BY fecha_creacion DESC"; // SQL para obtener todos ordenados por fecha
        $stmt = $this->conn->prepare($query); // Prepara la consulta SQL
        $stmt->execute(); // Ejecuta la consulta preparada
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Retorna todos los resultados como array asociativo
    }

    // ✅ Crear usuario
    public function crear($nombre, $email, $telefono) { // Método para insertar nuevo usuario
        $query = "INSERT INTO " . $this->table . " (nombre, email, telefono, fecha_creacion)
                  VALUES (:nombre, :email, :telefono, NOW())"; // SQL con parámetros nombrados y fecha actual
        $stmt = $this->conn->prepare($query); // Prepara la consulta de inserción
        $stmt->bindParam(":nombre", $nombre); // Vincula parámetro nombre de forma segura
        $stmt->bindParam(":email", $email); // Vincula parámetro email de forma segura
        $stmt->bindParam(":telefono", $telefono); // Vincula parámetro teléfono de forma segura
        return $stmt->execute(); // Ejecuta y retorna true/false según el resultado
    }

    // ✅ Obtener usuario por ID
    public function obtenerPorId($id) { // Método para buscar usuario específico por ID
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id"; // SQL con condición WHERE
        $stmt = $this->conn->prepare($query); // Prepara consulta de búsqueda
        $stmt->bindParam(":id", $id, PDO::PARAM_INT); // Vincula ID como entero para mayor seguridad
        $stmt->execute(); // Ejecuta la consulta
        return $stmt->fetch(PDO::FETCH_ASSOC); // Retorna un solo registro como array asociativo
    }

    // ✅ Actualizar usuario
    public function actualizar($id, $nombre, $email, $telefono) { // Método para modificar usuario existente
        $query = "UPDATE " . $this->table . " 
                  SET nombre = :nombre, email = :email, telefono = :telefono 
                  WHERE id = :id"; // SQL UPDATE con múltiples campos y condición WHERE
        $stmt = $this->conn->prepare($query); // Prepara consulta de actualización
        $stmt->bindParam(":nombre", $nombre); // Vincula nuevo nombre
        $stmt->bindParam(":email", $email); // Vincula nuevo email
        $stmt->bindParam(":telefono", $telefono); // Vincula nuevo teléfono
        $stmt->bindParam(":id", $id, PDO::PARAM_INT); // Vincula ID como entero
        return $stmt->execute(); // Ejecuta y retorna resultado de la operación
    }

    // ✅ Eliminar usuario
    public function eliminar($id) { // Método para borrar usuario de la base de datos
        $query = "DELETE FROM " . $this->table . " WHERE id = :id"; // SQL DELETE con condición
        $stmt = $this->conn->prepare($query); // Prepara consulta de eliminación
        $stmt->bindParam(":id", $id, PDO::PARAM_INT); // Vincula ID como entero
        return $stmt->execute(); // Ejecuta y retorna true/false según resultado
    }
}