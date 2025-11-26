<?php

///For products page

include 'connect.php';

function getAllProducts(){
    $query = "SELECT * FROM product";

    $cn = ConnectDB(); //connect to DB
    $result = $cn -> query ($query); //Execute SQL

    $data = [];
    while($row = $result -> fetch_assoc()){
        $data[] = $row;
    }

    return $data;
}