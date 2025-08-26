<?php
// Etiqueta de apertura de PHP - indica que empieza código PHP

class Database {
    // Declaración de la clase Database - encapsula toda la lógica de conexión
    
    private $host = 'localhost'; // Propiedad privada que almacena la dirección del servidor de base de datos , 'localhost' significa que la BD está en el mismo servidor que la aplicación
    private $db_name = 'sistema_usuarios'; // Propiedad privada con el nombre de la base de datos específica a usar , En este caso nuestra BD se llama 'sistema_usuarios'

    private $username = 'root'; // Propiedad privada con el nombre de usuario para conectarse a MySQL , 'root' es el usuario administrador por defecto en instalaciones locales
    
    private $password = ''; // Propiedad privada con la contraseña del usuario de BD , Vacía porque en desarrollo local 'root' no suele tener contraseña
    
    private $conn; // Propiedad privada que almacenará el objeto de conexión PDO, Inicialmente sin valor, se asignará en el método conectar()
    
    public function conectar() {
        // Método público que establece y retorna la conexión a la base de datos, 'public' permite que otras clases puedan llamar este método
        
        $this->conn = null;
        // Inicializa la conexión como null antes de intentar conectar, Buena práctica para limpiar cualquier conexión previa

        try {
            // Inicia bloque try-catch para manejar errores de conexión, Si algo falla en el try, se ejecuta el catch
            
            // DSN - Data Source Name
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8"; // Construye el DSN (cadena de conexión) concatenando las propiedades
            // charset=utf8 asegura soporte para caracteres especiales (ñ, acentos, etc.)
            
            // Crear conexión PDO
            $this->conn = new PDO($dsn, $this->username, $this->password);
            // Crea nueva instancia de PDO usando el DSN, usuario y contraseña
            // PDO es la clase nativa de PHP para conexiones de base de datos
            
            // Configurar manejo de errores
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Configura PDO para que lance excepciones cuando haya errores, Esto permite capturar errores SQL en bloques try-catch, ERRMODE_EXCEPTION es más robusto que el modo silencioso por defecto

            // Configurar charset para caracteres especiales
            $this->conn->exec("set names utf8"); //Ejecuta comando SQL para establecer UTF-8 como charset de la conexión , Garantiza que caracteres especiales se manejen correctamente, Comando directo a MySQL para establecer codificación

        } catch(PDOException $e) {
            // $e contiene información detallada del error ocurrido

            echo "Error de conexión: " . $e->getMessage(); // Muestra mensaje de error concatenando texto fijo con el mensaje de la excepción, getMessage() retorna descripción legible del error
        }
        
        return $this->conn;
        // Retorna el objeto de conexión PDO (exitoso o null si falló)
        // Permite que otras clases usen esta conexión para hacer consultas
    }
}
// Cierre de la clase Database

?>