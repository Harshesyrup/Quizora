<?php
        session_start();
        include '../database/config.php';
        
        // 1. Set the content type header to tell the browser this is JSON
        header('Content-Type: application/json');

        // 2. Prepare a standard response structure
        $response = [
            'status' => 'error',
            'tests' => []
        ];

        if(isset($_SESSION['student_details'])){
            $data = $_SESSION['student_details'];
            $student_data = json_decode($data);
            $found_tests = [];

            foreach($student_data as $obj){
                // $obj->test_id is the test assigned to the student
                // $obj->status is the student's status (0 = not taken, 1 = completed)
                // $obj->score is the student's score
                
                // Fetch details for the test assigned to the student
                $result = mysqli_query($conn, "Select * from tests where id = '".$obj->test_id."'");
                
                if (mysqli_num_rows($result) > 0){
                    $row = mysqli_fetch_assoc($result);
                    
                    // 3. Build the 'test' object
                    $test_data = [
                        'name' => $row['name'],
                        // Assuming your 'tests' table has a 'subject' column, like in your JS
                        'subject' => $row['subject'] ?? 'General' 
                    ];

                    $item_status = "";

                    // 4. Determine if the test is 'available' or 'completed'
                    // Check if test is active (status_id 2) AND student has not completed (status 0)
                    if($row['status_id'] == 2 && $obj->status == 0){
                        $item_status = "available";
                        $_SESSION['test_id'] = $row['id']; // Set the active test_id for quiz.php
                    } else {
                        // Either test is not active, or student already completed it
                        $item_status = "completed";
                        $test_data['score'] = $obj->score; // Add the score for completed tests
                    }

                    // 5. Add this test to our list
                    $found_tests[] = [
                        'status' => $item_status,
                        'test' => $test_data
                    ];
                }     
            }

            if(!empty($found_tests)){
                $response['status'] = 'success';
                $response['tests'] = $found_tests;
            } else {
                $response['status'] = 'no_tests_found';
            }
            
            // 6. Echo the final response as a JSON string
            echo json_encode($response);

        }else{
            $response['status'] = 'not_logged_in';
            echo json_encode($response);
        }

        mysqli_close($conn);
?>