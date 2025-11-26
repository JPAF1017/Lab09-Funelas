<?php
const HOST = 'localhost'; //this nigga is DB location
const USER = 'root';
const PWD = '';
const DBNAME = 'salecodb';

function ConnectDB (){

    $conn = new mysqli(HOST, USER, PWD, DBNAME);
    if ($conn->connect_error){
        die('Error Connection');
        exit;
    }

    return $conn;
}
