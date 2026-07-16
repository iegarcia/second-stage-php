<?php

class Usuario
{
 public $name;
 public $email;
 public $role;
 public $categories;
 public $primer_login;

 public function __construct($name, $email, $role, $categories, $primer_login = 0)
 {
  $this->setName($name);
  $this->setEmail($email);
  $this->setRole($role);
  $this->setCategories($categories);
  $this->setPrimerLogin($primer_login);
 }

 // Setter para 'name'
 public function setName($name)
 {
  $this->name = $name;
 }

 // Setter para 'email'
 public function setEmail($email)
 {
  $this->email = $email;
 }

 // Setter para 'role'
 public function setRole($role)
 {
  $this->role = $role;
 }

 // Setter para 'categories'
 public function setCategories($categories)
 {
  $this->categories = $categories;
 }

 // Setter para 'primer_login'
 public function setPrimerLogin($primer_login)
 {
  $this->primer_login = $primer_login;
 }

 public function getCategories()
 {
  return $this->categories;
 }

 /**
  * Valida las credenciales de un usuario contra la BD
  * 
  * @param string $email Email del usuario
  * @param string $password Contraseña (plain text)
  * @return array|null Datos del usuario si es válido, null si no
  */
 public static function validarLogin($email, $password)
 {
  global $pdo;
  
  $sql = "SELECT * FROM wp_second_stage_usuarios 
          WHERE email = :email 
          LIMIT 1";
  
  $stmt = $pdo->prepare($sql);
  $stmt->execute([':email' => $email]);
  $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
  
  if (!$usuario) {
   return null;
  }
  
  // Verificar contraseña
  $passwordMatch = false;
  if (strlen($usuario['password_hash']) == 60 && password_verify($password, $usuario['password_hash'])) {
   // bcrypt hash detectado
   $passwordMatch = true;
  } elseif ($usuario['password_hash'] === $password) {
   // plain text (temporal)
   $passwordMatch = true;
  }
  
  if (!$passwordMatch) {
   return null;
  }
  
  // Decodificar categorías si es JSON
  $categorias = json_decode($usuario['categorias'], true);
  if (json_last_error() !== JSON_ERROR_NONE) {
   $categorias = [];
  }
  
  return [
   'name' => $usuario['nombre'],
   'email' => $usuario['email'],
   'role' => (int) $usuario['rol'],
   'categories' => $categorias,
   'primer_login' => (int) $usuario['primer_login'],
  ];
 }
}