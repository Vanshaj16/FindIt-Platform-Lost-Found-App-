<?php
session_start();
header('Content-Type: application/json');
if(!isset($_SESSION['userid'])){ echo json_encode(['success'=>false,'message'=>'Not authenticated.']); exit; }
require_once '../config.php';
$uid = (int)$_SESSION['userid'];
$old = $_POST['old_password'] ?? '';
$new = $_POST['new_password'] ?? '';
if($old===''||$new===''){ echo json_encode(['success'=>false,'message'=>'Missing fields.']); exit; }
if(strlen($new) < 6){ echo json_encode(['success'=>false,'message'=>'New password must be at least 6 characters.']); exit; }
$oldHash = hash('sha256',$old);
$stmt = $con->prepare('SELECT id FROM userdata WHERE id=? AND password=? LIMIT 1');
$stmt->bind_param('is',$uid,$oldHash);
$stmt->execute();
$res = $stmt->get_result();
if(!$res || $res->num_rows===0){ echo json_encode(['success'=>false,'message'=>'Current password incorrect.']); exit; }
$stmt->close();
$newHash = hash('sha256',$new);
$u = $con->prepare('UPDATE userdata SET password=? WHERE id=? LIMIT 1');
$u->bind_param('si',$newHash,$uid);
if($u->execute()){
    echo json_encode(['success'=>true,'message'=>'Password updated successfully.']);
} else {
    echo json_encode(['success'=>false,'message'=>'Failed to update password.']);
}
$u->close();
?>