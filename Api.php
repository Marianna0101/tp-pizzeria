<?php
$db_con = mysqli_init();
mysqli_ssl_set($db_con, NULL, NULL, __DIR__ . "/ca.pem", NULL, NULL);
@mysqli_real_connect($db_con, getenv("DB_HOST"), getenv("DB_USER"), getenv("DB_PASSWORD"),"pizzeria", (int)getenv("DB_PORT"), NULL, MYSQLI_CLIENT_SSL);
$response = array();
header('Content-Type: application/json');
if(mysqli_connect_errno())
{
    $response["error"] = TRUE;
    $response["message"] ="Faild to connect to database";
    echo json_encode($response);
    exit;
}
$response["error"] = FALSE;
$response["message"] = "Connexion OK";
echo json_encode($response);
?>
