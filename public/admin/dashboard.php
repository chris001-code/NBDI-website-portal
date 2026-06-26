<?php
session_start();
require_once '../../core/init.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

$role = $_SESSION['admin_role'];

if($role == 'super_admin'){
    include 'dashboards/super_admin.php';
}

elseif($role == 'registrar'){
    include 'dashboards/registrar.php';
}

elseif($role == 'exam_officer'){
    include 'dashboards/exam.php';
}

elseif($role == 'bursar'){
    include 'dashboards/bursar.php';
}

else{
    echo "Unauthorized";
}