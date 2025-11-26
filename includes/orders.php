<?php

///For products page

include 'connect.php';

function getAllOrders(){
    $query = "SELECT invoice.*, CONCAT(customer.cus_fname, ' ', IFNULL(customer.cus_initial,''), ' ', customer.cus_lname) AS customer_name
              FROM invoice
              INNER JOIN customer ON invoice.cus_code = customer.cus_code";

    $cn = ConnectDB(); //connect to DB
    $result = $cn -> query ($query); //Execute SQL

    $data = [];
    while($row = $result -> fetch_assoc()){
        $data[] = $row;
    }

    return $data;
}