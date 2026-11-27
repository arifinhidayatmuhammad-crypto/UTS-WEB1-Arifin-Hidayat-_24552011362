<?php
// CRUD API sederhana. Semua data berasal dari MySQL, bukan file JavaScript.
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

$resource = $_GET['resource'] ?? '';
$id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : null;
$tables = [
  'doctors' => ['name','specialty','schedule','room'],
  'appointments' => ['patient_name','doctor_id','service','appointment_date','appointment_time','status']
];
if (!isset($tables[$resource])) {
  http_response_code(400);
  echo json_encode(['success'=>false,'message'=>'resource harus doctors atau appointments']); exit;
}
$table = $resource;
$allowed = $tables[$resource];
$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) $input = [];

function respond($status, $payload) {
  http_response_code($status);
  echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
  exit;
}
function validate_payload($input, $allowed, $partial=false) {
  $errors=[];
  foreach ($allowed as $field) {
    if ($partial && !array_key_exists($field,$input)) continue;
    if (!array_key_exists($field,$input) || $input[$field] === '' || $input[$field] === null) {
      $errors[]="$field wajib diisi"; continue;
    }
    if ($field==='doctor_id' && (!filter_var($input[$field], FILTER_VALIDATE_INT) || (int)$input[$field]<1)) {
      $errors[]='doctor_id harus berupa angka positif';
    }
    if ($field!=='doctor_id' && !is_string($input[$field])) $errors[]="$field harus berupa teks";
  }
  return $errors;
}
try {
  if ($method==='GET') {
    if ($id) {
      $stmt=$pdo->prepare("SELECT * FROM `$table` WHERE id=?");
      $stmt->execute([$id]); $row=$stmt->fetch();
      if (!$row) respond(404,['success'=>false,'message'=>'Data tidak ditemukan']);
      respond(200,['success'=>true,'data'=>$row]);
    }
    $rows=$pdo->query("SELECT * FROM `$table` ORDER BY id")->fetchAll();
    respond(200,['success'=>true,'total'=>count($rows),'data'=>$rows]);
  }
  if ($method==='POST') {
    $errors=validate_payload($input,$allowed);
    if ($errors) respond(422,['success'=>false,'errors'=>$errors]);
    $columns=$allowed;
    $sql="INSERT INTO `$table` (`".implode('`,`',$columns)."`) VALUES (".implode(',',array_fill(0,count($columns),'?')).")";
    $stmt=$pdo->prepare($sql);
    $stmt->execute(array_map(fn($key)=>$input[$key],$columns));
    $newId=(int)$pdo->lastInsertId();
    $stmt=$pdo->prepare("SELECT * FROM `$table` WHERE id=?"); $stmt->execute([$newId]);
    respond(201,['success'=>true,'message'=>'Data berhasil ditambahkan','data'=>$stmt->fetch()]);
  }
  if (in_array($method,['PUT','PATCH'],true)) {
    if (!$id) respond(400,['success'=>false,'message'=>'Parameter id wajib diisi']);
    $stmt=$pdo->prepare("SELECT * FROM `$table` WHERE id=?"); $stmt->execute([$id]); $existing=$stmt->fetch();
    if (!$existing) respond(404,['success'=>false,'message'=>'Data tidak ditemukan']);
    $errors=validate_payload($input,$allowed,$method==='PATCH');
    if ($errors) respond(422,['success'=>false,'errors'=>$errors]);
    $data=$method==='PUT' ? array_intersect_key($input,array_flip($allowed)) : array_merge($existing,array_intersect_key($input,array_flip($allowed)));
    if ($method==='PUT' && count($data)!==count($allowed)) respond(422,['success'=>false,'message'=>'PUT membutuhkan seluruh field']);
    $sets=[]; $values=[];
    foreach ($allowed as $field) { if (array_key_exists($field,$data)) { $sets[]="`$field`=?"; $values[]=$data[$field]; } }
    $values[]=$id;
    $stmt=$pdo->prepare("UPDATE `$table` SET ".implode(',',$sets)." WHERE id=?"); $stmt->execute($values);
    $stmt=$pdo->prepare("SELECT * FROM `$table` WHERE id=?"); $stmt->execute([$id]);
    respond(200,['success'=>true,'message'=>'Data berhasil diperbarui','data'=>$stmt->fetch()]);
  }
  if ($method==='DELETE') {
    if (!$id) respond(400,['success'=>false,'message'=>'Parameter id wajib diisi']);
    $stmt=$pdo->prepare("SELECT * FROM `$table` WHERE id=?"); $stmt->execute([$id]); $row=$stmt->fetch();
    if (!$row) respond(404,['success'=>false,'message'=>'Data tidak ditemukan']);
    try {
      $stmt=$pdo->prepare("DELETE FROM `$table` WHERE id=?"); $stmt->execute([$id]);
    } catch (PDOException $e) {
      respond(409,['success'=>false,'message'=>'Data dokter masih digunakan oleh janji konsultasi dummy. Hapus data janji terkait terlebih dahulu.']);
    }
    respond(200,['success'=>true,'message'=>'Data berhasil dihapus','data'=>$row]);
  }
  header('Allow: GET, POST, PUT, PATCH, DELETE');
  respond(405,['success'=>false,'message'=>'Method tidak diizinkan']);
} catch (PDOException $e) {
  respond(500,['success'=>false,'message'=>'Terjadi kesalahan database. Periksa konfigurasi dan data request.']);
}
