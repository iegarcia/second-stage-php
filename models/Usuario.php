<?php

require_once __DIR__ . '/../services/PasswordCrypto.php';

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
   * La contraseña en BD está encriptada de forma reversible (sodium
   * secretbox). Para validar, se desencripción y se compara con el
   * input del usuario.
   *
   * @param string $email Email del usuario
   * @param string $password Contraseña (plain text)
   * @return array|null Datos del usuario si es válido, null si no
   */
  public static function validarLogin($email, $password)
  {
   global $pdo;

   $sql = "SELECT * FROM " . db_table_prefix() . "second_stage_usuarios
           WHERE email = :email
           LIMIT 1";

   $stmt = $pdo->prepare($sql);
   $stmt->execute([':email' => $email]);
   $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

   if (!$usuario) {
    return null;
   }

   $passwordMatch = false;
   if (!empty($usuario['password_encrypted']) && !empty($usuario['nonce']) && !empty($usuario['key'])) {
    $plain = passwordDecrypt(
     $usuario['password_encrypted'],
     $usuario['nonce'],
     $usuario['key']
    );
    if ($plain !== false && hash_equals($plain, $password)) {
     $passwordMatch = true;
    }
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

  /**
   * Obtiene todos los usuarios (jueces y auditores)
   * 
   * @return array Lista de usuarios con sus categorías decodificadas
   */
  public static function obtenerTodos()
  {
   global $pdo;
   
   $sql = "SELECT id, nombre, email, rol, categorias, primer_login, creado_el
        FROM " . db_table_prefix() . "second_stage_usuarios
        ORDER BY rol ASC, nombre ASC";
   
   $stmt = $pdo->prepare($sql);
   $stmt->execute();
   $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
   
   // Decodificar categorías JSON
   foreach ($usuarios as &$usuario) {
    $cats = json_decode($usuario['categorias'], true);
    $usuario['categorias'] = is_array($cats) ? $cats : [];
    $usuario['rol'] = (int) $usuario['rol'];
    $usuario['primer_login'] = (int) $usuario['primer_login'];
   }
   unset($usuario);
   
   return $usuarios;
  }

  /**
   * Obtiene un usuario por email.
   *
   * Usado para refrescar la sesion en cada request y reflejar cambios
   * hechos por el admin (categorias, rol, etc.) sin forzar re-login.
   *
   * @param string $email
   * @return array|null Datos del usuario o null si no existe
   */
  public static function obtenerPorEmail($email)
  {
   global $pdo;

   $sql = "SELECT id, nombre, email, rol, categorias, primer_login
        FROM " . db_table_prefix() . "second_stage_usuarios
        WHERE email = :email
        LIMIT 1";

   $stmt = $pdo->prepare($sql);
   $stmt->execute([':email' => $email]);
   $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

   if (! $usuario) {
    return null;
   }

   $cats = json_decode($usuario['categorias'], true);
   $usuario['categorias']    = is_array($cats) ? $cats : [];
   $usuario['rol']           = (int) $usuario['rol'];
   $usuario['primer_login']  = (int) $usuario['primer_login'];

   return $usuario;
  }

  /**
   * Crea un nuevo usuario
   *
   * La contraseña se encripta con sodium_crypto_secretbox (reversible).
   * Esto permite recuperarla más tarde para envío de credenciales por mail,
   * replicando el comportamiento del sistema React original.
   *
   * @param string $nombre
   * @param string $email
   * @param string $password Password en plain text
   * @param int $rol ROLE_ADMIN, ROLE_JUEZ, ROLE_AUDITOR
   * @param array $categorias Lista de categorías asignadas
   * @return bool true si creó, false si email duplicado
   */
  public static function crear($nombre, $email, $password, $rol, array $categorias)
  {
   global $pdo;

   $encrypted    = passwordEncrypt($password);
   $categoriasJson = json_encode($categorias, JSON_UNESCAPED_UNICODE);

   $sql = "INSERT INTO " . db_table_prefix() . "second_stage_usuarios
        (nombre, email, password_encrypted, nonce, `key`, rol, categorias, primer_login)
        VALUES (:nombre, :email, :password_encrypted, :nonce, :key, :rol, :categorias, 1)";

   $stmt = $pdo->prepare($sql);

   try {
    return $stmt->execute([
     ':nombre'             => $nombre,
     ':email'              => $email,
     ':password_encrypted' => $encrypted['cipher'],
     ':nonce'              => $encrypted['nonce'],
     ':key'                => $encrypted['key'],
     ':rol'                => $rol,
     ':categorias'         => $categoriasJson,
    ]);
   } catch (PDOException $e) {
    // Email duplicado u otro error
    return false;
   }
  }

  /**
   * Actualiza un usuario existente (sin contraseña)
   * 
   * @param int $id ID del usuario
   * @param string $nombre
   * @param string $email
   * @param int $rol
   * @param array $categorias
   * @return bool true si actualizó, false si email duplicado u otro error
   */
  public static function actualizar($id, $nombre, $email, $rol, array $categorias)
  {
   global $pdo;
   
   $categoriasJson = json_encode($categorias, JSON_UNESCAPED_UNICODE);
   
   $sql = "UPDATE " . db_table_prefix() . "second_stage_usuarios
        SET nombre = :nombre,
            email = :email,
            rol = :rol,
            categorias = :categorias
        WHERE id = :id";
   
   $stmt = $pdo->prepare($sql);
   
   try {
    return $stmt->execute([
     ':id'         => $id,
     ':nombre'     => $nombre,
     ':email'      => $email,
     ':rol'        => $rol,
     ':categorias' => $categoriasJson,
    ]);
   } catch (PDOException $e) {
    return false;
   }
  }

  /**
   * Cambia la contraseña de un usuario (sin tocar primer_login)
   *
   * Re-encripta la nueva clave con sodium (cada cambio genera un nonce nuevo).
   *
   * @param int $id
   * @param string $newPassword Plain text
   * @return bool
   */
  public static function cambiarPassword($id, $newPassword)
  {
   global $pdo;

   $encrypted = passwordEncrypt($newPassword);

   $sql = "UPDATE " . db_table_prefix() . "second_stage_usuarios
        SET password_encrypted = :encrypted,
            nonce    = :nonce,
            `key`     = :key
        WHERE id = :id";

   $stmt = $pdo->prepare($sql);
   return $stmt->execute([
    ':id'       => $id,
    ':encrypted' => $encrypted['cipher'],
    ':nonce'    => $encrypted['nonce'],
    ':key'      => $encrypted['key'],
   ]);
  }

  /**
   * Obtiene la contraseña plain text de un usuario (para envío de mail).
   * Usa la desencriptación reversible con sodium.
   *
   * @param int $id
   * @return string|null Plain text o null si falla
   */
  public static function obtenerPlainPassword($id)
  {
   global $pdo;

   $sql = "SELECT password_encrypted, nonce, `key`
        FROM " . db_table_prefix() . "second_stage_usuarios
        WHERE id = :id
        LIMIT 1";
   $stmt = $pdo->prepare($sql);
   $stmt->execute([':id' => $id]);
   $row = $stmt->fetch(PDO::FETCH_ASSOC);

   if (!$row || empty($row['password_encrypted'])) {
    return null;
   }

   return passwordDecrypt($row['password_encrypted'], $row['nonce'], $row['key']) ?: null;
  }

  /**
   * Elimina un usuario por ID
   * 
   * @param int $id
   * @return bool
   */
  public static function eliminar($id)
  {
   global $pdo;
   
   $sql = "DELETE FROM " . db_table_prefix() . "second_stage_usuarios WHERE id = :id";
   $stmt = $pdo->prepare($sql);
   return $stmt->execute([':id' => $id]);
  }
 }