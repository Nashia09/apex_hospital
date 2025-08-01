<?php  
include "../config/db.php";

// search for appointment based on appointment id
if(isset($_GET["appointment_id"])){
    $appointment_id = $_GET["appointment_id"];
    $sql = "Select * from appointment where Id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $appointment_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointment = $result->fetch_assoc(); 

    if($result->num_rows > 0){
        http_response_code(200);
        echo json_encode([
            "success"=>true,
            "data"=> $appointment
        ]);
        exit();
    }
    else{
         http_response_code(404);
        echo json_encode([
            "success"=>false,
            "message"=>"appointment not found"
        ]);
        exit();
    }
}

// search for appointment based on patient id
else if(isset($_GET["patient_id"])){
    $patient_id = $_GET["patient_id"];
    $sql = "Select * from appointment where Patient_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointment = $result->fetch_assoc(); 

    if($result->num_rows > 0){
        http_response_code(200);
        echo json_encode([
            "success"=>true,
            "data"=> $appointment
        ]);
        exit();
    }
    else{
         http_response_code(404);
        echo json_encode([
            "success"=>false,
            "message"=>"appointment not found"
        ]);
        exit();
    }
}

// search for appointment based on doctor id
else if(isset($_GET["doctor_id"])){
    $doctor_id = $_GET["doctor_id"];
    $sql = "Select * from appointment where Doctors_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $doctor_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointment = $result->fetch_assoc(); 

    if($result->num_rows > 0){
        http_response_code(200);
        echo json_encode([
            "success"=>true,
            "data"=> $appointment
        ]);
        exit();
    }
    else{
         http_response_code(404);
        echo json_encode([
            "success"=>false,
            "message"=>"appointment not found"
        ]);
        exit();
    }
}

else{
    $sql = "Select * from appointment";
    $stmt= $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointment = $result->fetch_assoc(); 

    if($result->num_rows > 0){
        http_response_code(200);
        echo json_encode([
            "success"=>true,
            "data"=>$appointment
        ]);
        exit();
        $conn->close();
    }

}




?>
