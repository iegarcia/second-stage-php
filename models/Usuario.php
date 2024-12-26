<?php

class Usuario
{
 public $name;
 public $email;
 public $password;
 public $role;
 public $categories;

 public function __construct($name, $email, $password, $role, $categories)
 {
  $this->setName($name);
  $this->setEmail($email);
  $this->setPassword($password);
  $this->setRole($role);
  $this->setCategories($categories);
 }

// Setter para 'name'
 public function setName($name)
 {
//   if (!is_string($name) || empty($name)) {
  //    throw new Exception("El nombre debe ser una cadena no vacía.");
  //   }
  $this->name = $name;
 }

// Setter para 'email'
 public function setEmail($email)
 {
//   if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  //    throw new Exception("El correo electrónico no es válido.");
  //   }
  $this->email = $email;
 }

// Setter para 'password'
 public function setPassword($password)
 {
//   if (strlen($password) < 6) {
  //    throw new Exception("La contraseña debe tener al menos 6 caracteres.");
  //   }
  //   $this->password = password_hash($password, PASSWORD_BCRYPT);
  $this->password = $password;
 }

// Setter para 'role'
 public function setRole($role)
 {
//   $validRoles = ['admin', 'user', 'editor']; // Ejemplo de roles válidos
  //   if (!in_array($role, $validRoles)) {
  //    throw new Exception("El rol proporcionado no es válido.");
  //   }
  $this->role = $role;
 }

// Setter para 'categories'
 public function setCategories($categories)
 {
//   if (!is_array($categories)) {
  //    throw new Exception("Las categorías deben ser un arreglo.");
  //   }
  $this->categories = $categories;
 }

 public function getCategories()
 {
  return $this->categories;
 }
}
