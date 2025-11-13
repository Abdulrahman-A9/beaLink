<?php
$file = 'ads.json';
$ads = json_decode(file_get_contents($file), true) ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if($input) {
        $ads[] = $input;
        file_put_contents($file, json_encode($ads, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        echo json_encode(['status'=>'success']);
    } else {
        echo json_encode(['status'=>'error', 'msg'=>'Invalid input']);
    }
    exit;
}

if (isset($_GET['delete'])) {
    $index = intval($_GET['delete']);
    if(isset($ads[$index])) {
        array_splice($ads, $index, 1);
        file_put_contents($file, json_encode($ads, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        echo json_encode(['status'=>'deleted']);
    } else {
        echo json_encode(['status'=>'error', 'msg'=>'Index not found']);
    }
    exit;
}
?>
