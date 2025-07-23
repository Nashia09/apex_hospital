<?php
include "../config/db.php";

// Get json input
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Get data from json
$patient_name = $data['name'];
$patient_email = $data['email'];
$patient_phone = $data['phone'];
$patient_address = $data['address'];
$patient_blood_group = $data['blood_group'];
$patient_gender = $data['gender'];
$patient_weight = $data['weight'];
$patient_genotype = $data['genotype'];
$patient_nin = $data['nin'];


// sql statement

$sql = "INSERT INTO patients(Name,Email,Phone,Address,
 Blood_Group, Gender, Weight, GenoType, NIN) 
 VALUES (?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssss", $patient_name,$patient_email,$patient_phone,$patient_address
,$patient_blood_group,$patient_gender,
$patient_weight,$patient_genotype,$patient_nin);


//execute the query
if($stmt->execute()){
    http_response_code(201);
    echo json_encode([
        "success"=>true,
        "message"=>"New patient created successfully"
    ]);
}

else{
    http_response_code(500);
    echo json_encode([
        "success"=>false,
        "message"=>"Something went wrong". $conn->error
    ]);
}



?>