<?php 
include "../config/db.php";

// Get json input
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// $appointment_id = $data['id'];
$patient_id = $data['patient_id'];
// $doctor_id = $data['doctor_id'];
$status = $data['status'];
$description = $data['description'];
$category = $data['category'];
$schedule = $data['schedule'];

// check if the patient_id exist in the database
$check_patient = "Select * from patients where Id=?";
$check_patient_stmt = $conn->prepare($check_patient);
$check_patient_stmt->bind_param("i", $patient_id);
$check_patient_stmt->execute();
$check_patient_result = $check_patient_stmt->get_result();
 

if($check_patient_result ->num_rows == 0){
    http_response_code(404);
    echo json_encode([
        "success" => false,
        "message" => "Patient not found"]);
        exit();
}


// create an appointment
$sql = "INSERT INTO appointment (patient_id, status,
 descripton, category, sche) VALUES (?, ?, ?, ?, ?)";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("issss", $patient_id, $status, $description, $category, $schedule);

 
 if($stmt->execute()){
    http_response_code(201);
    echo json_encode([
        "success" => true,
        "message" => "Appointment created successfully"
        
    ]);
        exit();
 }else{
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Appointment not created"
]);
        exit();
 }
?>
