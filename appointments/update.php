<?php
include "../config/db.php";



// Get json input
$json = file_get_contents('php://input');
$data = json_decode($json, true);


$appointment_id = $data['id'];
$doctor_id = $data['doctor_id'];



$check_appointment= "Select * from appointment where Id = ?";
$stmt = $conn->prepare($check_appointment);
$stmt->bind_param("i", $appointment_id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows == 0){
    http_response_code(404);
    echo json_encode([
        "success"=>false,
        "message"=>"Appointment not found"
    ]);
    exit();
}

// update the appointment
$sql = "Update  appointment set doctors_id=? , status='Booked' where Id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ii', $doctor_id,$appointment_id);

if($stmt->execute()){
    http_response_code(200);
    echo json_encode([
        "success"=>true,
        "message"=>"Appointment updated successfully"
    ]);
    exit();
}
else{
    http_response_code(500);
    echo json_decode([
        "success"=>false,
        "message"=>"Update failed"
    ]);
}



?>