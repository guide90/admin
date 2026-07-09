<?php
$files = [
    'env' => '../.env',
    'ctrl' => '../app/admin/controller/Customer.php',
    'model' => '../app/admin/model/Customer.php',
    'view' => '../view/admin/customer/index.html',
    'config' => '../config/app.php'
];
$res = [];
foreach($files as $k => $f) {
    if(is_file($f)) $res[$k] = file_get_contents($f);
}
echo json_encode($res);
