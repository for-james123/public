-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS boquitacome;
USE boquitacome;

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    puntos INT DEFAULT 0
);

-- Tabla de direcciones
CREATE TABLE IF NOT EXISTS direcciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    direccion TEXT,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Tabla de restaurantes
CREATE TABLE IF NOT EXISTS restaurantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    imagen VARCHAR(255)
);

-- Tabla de platos
CREATE TABLE IF NOT EXISTS platos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2),
    restaurante_id INT,
    imagen VARCHAR(255),
    FOREIGN KEY (restaurante_id) REFERENCES restaurantes(id) ON DELETE CASCADE
);

-- Tabla de pedidos
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    direccion_id INT,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (direccion_id) REFERENCES direcciones(id)
);

-- Detalles de los pedidos (carrito)
CREATE TABLE IF NOT EXISTS detalles_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT,
    plato_id INT,
    cantidad INT,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (plato_id) REFERENCES platos(id)
);

-- Tabla de recompensas
CREATE TABLE IF NOT EXISTS recompensas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    puntos_requeridos INT NOT NULL
);

-- Recompensas de ejemplo
INSERT INTO recompensas (nombre, descripcion, puntos_requeridos) VALUES
('Gaseosa', 'Una bebida refrescante para acompañar tu comida', 100),
('Postre', 'Un delicioso postre para disfrutar después de tu comida', 150),
('Combo Hamburguesa', 'Combo con hamburguesa, papas y bebida', 300),
('Pizza Personal', 'Pizza individual a tu gusto', 250),
('Hamburguesa Sencilla', 'Hamburguesa con carne y pan', 200),
('Combo Familiar', 'Combo grande para 4 personas', 500),
('Postre de Chocolate', 'Brownie o pastel de chocolate', 180),
('Gaseosa', 'Pepsi de 500ml', 90);

-- Usuario de prueba (contraseña en texto plano: 123456)
INSERT INTO usuarios (nombre, correo, contrasena, puntos) VALUES
('Daniel', 'daniel@example.com', '123456', 500);

-- Dirección de prueba
INSERT INTO direcciones (usuario_id, direccion) VALUES
(1, 'Av. Siempre Viva 742');

-- Restaurantes de ejemplo
INSERT INTO restaurantes (nombre, descripcion, imagen) VALUES
('BurgerLand', 'Especialistas en hamburguesas', ''),
('PizzaRápida', 'Pizzas en tiempo récord', ''),
('Chifa Lindo', 'Deliciosa comida china', '');

-- Platos de ejemplo
INSERT INTO platos (nombre, descripcion, precio, restaurante_id, imagen) VALUES
('Hamburguesa Clásica', 'Carne, lechuga, tomate y queso', 15.00, 1, ''),
('Combo Hamburguesa', 'Hamburguesa, papas y gaseosa', 25.00, 1, ''),
('Pizza Familiar', 'Pizza grande para compartir', 35.00, 2, ''),
('Pizza Personal', 'Tamaño individual con 2 ingredientes', 18.00, 2, ''),
('Arroz Chaufa', 'Clásico chaufa con pollo', 20.00, 3, ''),
('Tallarín Saltado', 'Tallarín con verduras y carne', 22.00, 3, '');

--entrar al modo de administrador
UPDATE usuarios SET rol = 'admin' WHERE email = 'juan@gmail.com';

--crear la columna rol en la tabla usuario

ALTER TABLE usuarios ADD rol VARCHAR(20) DEFAULT 'cliente';

ALTER TABLE usuarios ADD rol VARCHAR(20) NOT NULL DEFAULT 'usuario';




UPDATE usuarios SET rol = 'admin' WHERE email = 'juan@gmail.com';




--cambiar login para ingresar a modo admin
<?php
session_start();
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password, rol FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_password, $rol);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['usuario_id'] = $id;
            $_SESSION['rol'] = $rol;
            header("Location: direccion.php");
            exit();
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado";
    }
}
?>
