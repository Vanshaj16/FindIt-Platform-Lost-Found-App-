<?php
session_start();
header('Content-Type: application/json');
if(!isset($_SESSION['userid'])){ echo json_encode(['success'=>false,'message'=>'Not authenticated.']); exit; }
require_once '../config.php';
$uid = (int)$_SESSION['userid'];
$newUsername = trim($_POST['new_username'] ?? '');
$avatarPath = '';

// Validate username
if($newUsername !== ''){
    if(!preg_match('/^[A-Za-z0-9_]{3,30}$/',$newUsername)){
        echo json_encode(['success'=>false,'message'=>'Username must be 3-30 chars (letters, numbers, underscore).']);
        exit;
    }
    // Check uniqueness excluding current user
    $stmt = $con->prepare('SELECT id FROM userdata WHERE username = ? AND id <> ? LIMIT 1');
    $stmt->bind_param('si',$newUsername,$uid);
    $stmt->execute();
    $dupe = $stmt->get_result();
    if($dupe && $dupe->num_rows>0){
        echo json_encode(['success'=>false,'message'=>'Username already taken.']);
        exit;
    }
    $stmt->close();
}

// Handle avatar upload if present
if(isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0){
    $allowed = ['jpg','jpeg','png','gif'];
    $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
    if(!in_array($ext,$allowed)){
        echo json_encode(['success'=>false,'message'=>'Invalid image type.']);
        exit;
    }
    if($_FILES['avatar']['size'] > 2*1024*1024){
        echo json_encode(['success'=>false,'message'=>'Image exceeds 2MB limit.']);
        exit;
    }
    $dir = '../uploads/avatars/';
    if(!is_dir($dir)) mkdir($dir,0777,true);
    $filename = 'ava_'.$uid.'_'.time().'.'.$ext;
    $fullPath = $dir.$filename;
    if(!move_uploaded_file($_FILES['avatar']['tmp_name'],$fullPath)){
        echo json_encode(['success'=>false,'message'=>'Failed to save avatar.']);
        exit;
    }
    $avatarPath = 'uploads/avatars/'.$filename;
}

// Build dynamic update
$fields = [];$params=[];$types='';
if($newUsername!==''){ $fields[]='username=?'; $params[]=$newUsername; $types.='s'; }
if($avatarPath!==''){ $fields[]='profile_pic=?'; $params[]=$avatarPath; $types.='s'; }

if(empty($fields)){
    echo json_encode(['success'=>true,'message'=>'Nothing to update.']);
    exit;
}
$params[] = $uid; $types.='i';
$sql = 'UPDATE userdata SET '.implode(',', $fields).' WHERE id=? LIMIT 1';
$stmt = $con->prepare($sql);
if(!$stmt){ echo json_encode(['success'=>false,'message'=>'Prepare failed: '.$con->error]); exit; }
$stmt->bind_param($types,...$params);
if($stmt->execute()){
    if($newUsername!==''){ $_SESSION['username']=$newUsername; }
    echo json_encode(['success'=>true,'message'=>'Profile updated successfully.', 'username'=>$newUsername?:null, 'avatar'=>$avatarPath?:null]);
} else {
    echo json_encode(['success'=>false,'message'=>'Update failed.']);
}
$stmt->close();
?>