<?php
/* Database credentials for Aiven MySQL */
define('DB_SERVER', 'mysql-802a873-amirarbrts-4457.k.aivencloud.com');
define('DB_PORT', 22581);
define('DB_USERNAME', 'avnadmin');
define('DB_PASSWORD', 'AVNS_l4bOwQurPwUhVSjN_BW');
define('DB_NAME', 'crud_app');

/* Build connection string with SSL disabled */
$server_with_port = DB_SERVER . ':' . DB_PORT;

/* Attempt connection */
$link = mysqli_connect(
    $server_with_port,
    DB_USERNAME,
    DB_PASSWORD,
    DB_NAME,
    null,
    null
);

/* Check connection */
if ($link === false) {
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
?>