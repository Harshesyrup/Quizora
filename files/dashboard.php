<?php
    session_start();
    if(!isset($_SESSION['student_details'])) {
        header("Location: ../index.php");
        exit();
    }
    if(isset($_SESSION['test_ongoing'])) {
        header("Location: quiz.php");
        exit();
    }
?>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quizora - Dashboard</title>
    <link rel="icon" type="image/png" href="../admin/assets/img/favicon.png">
    <link rel="stylesheet" type="text/css" href="../vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../css/header.css">
    <link rel="stylesheet" type="text/css" href="../css/util.css">
    <link rel="stylesheet" type="text/css" href="../css/main.css">
    <script src="../vendor/jquery/jquery-3.2.1.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="../vendor/tilt/tilt.jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/js-cookie@beta/dist/js.cookie.min.js"></script>

</head>

<body>
    <!-- Header -->
    <header class="header1">
        <!-- Header desktop -->
        <div class="container-menu-header">
            <div class="wrap_header">
                <!-- Logo -->
                <a href="../index.php" class="logo">
                    <img src="../images/icons/logo.png" alt="IMG-LOGO">
                </a>

                <!-- Header Icon -->
                <div class="header-icons">
                    <a href="#" class="header-wrapicon1 dis-block">
                        <img src="../images/icons/logout.png" class="header-icon1" alt="ICON" onclick='logout()'>
                    </a>
                </div>
            </div>
        </div>

        <!-- Header Mobile -->
        <div class="wrap_header_mobile">
            <!-- Logo moblie -->
            <a href="../index.php" class="logo-mobile">
                <img src="../images/icons/logo.png" alt="IMG-LOGO">
            </a>

            <!-- Button show menu -->
            <div class="btn-show-menu">
                <!-- Header Icon mobile -->
                <div class="header-icons-mobile">
                    <a href="#" class="header-wrapicon1 dis-block">
                        <img src="../images/icons/logout.png" class="header-icon1" alt="ICON" onclick = 'logout()'>
                    </a>
                </div>
            </div>
        </div>
        </div>
    </header>
    <section>
        <div class="limiter">
            <div class="container-login100" style="display:block;">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="card" style="padding-bottom: 20px;">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-12" id="tests_container">
                                            <!-- Tests will be added here dynamically -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function isEmpty(str) {
            return (!str || 0 === str.length);
        }

        $(document).ready(function () {
            $.ajax({
                type: 'POST',
                url: 'get_dashboard_contents.php',
                dataType: 'json',
                success: function (response) {
                    console.log('Response:', response); // This is your log, it's good!
                    
                    // This is the main div that holds all the test cards
                    const testsContainer = $('#tests_container');
                    testsContainer.empty(); // Clear it out

                    // ---- FIX 1: Added 'response.tests.length > 0' ----
                    // This checks if the 'tests' array actually has items in it.
                    if(response.status === "success" && response.tests && response.tests.length > 0) {
                        
                        response.tests.forEach(function(item) {
                            const test = item.test;
                            const card = $('<div class="card" style="background: #ededed;margin:20px 10px 0px 10px;">');
                            const cardBody = $('<div class="card-body">');
                            
                            // ---- FIX 2: Renamed this variable ----
                            // Changed 'container' to 'bootstrapContainer' to avoid the conflict
                            const bootstrapContainer = $('<div class="container">');
                            const row = $('<div class="row">');
                            
                            // Test info column
                            const infoCol = $('<div class="col-md-8">');
                            infoCol.append(`<h5>${test.name}</h5>`);
                            
                            // Check if subject exists before appending
                            if(test.subject) {
                                infoCol.append(`<p>Subject: ${test.subject}</p>`);
                            }
                            
                            // Action column
                            const actionCol = $('<div class="col-md-4">');
                            if(item.status === "available") {
                                actionCol.append('<a href="quiz.php"><button type="button" class="btn btn-success" style="float:right;">Start Test</button></a>');
                            } else if(item.status === "completed") {
                                // Check if score exists
                                const scoreText = test.score !== undefined ? `Score: ${test.score}` : 'Completed';
                                actionCol.append(`<p class="text-success" style="float:right;">${scoreText}</p>`);
                            }
                            
                            row.append(infoCol).append(actionCol);
                            bootstrapContainer.append(row); // Append row to the inner container
                            cardBody.append(bootstrapContainer); // Append inner container to cardBody
                            card.append(cardBody); // Append cardBody to the card
                            
                            // ---- FIX 3: Appending to the correct container ----
                            // Appends the finished card to 'testsContainer' (the main div)
                            testsContainer.append(card); 
                        });
                    } else {
                        // This will now run correctly if 'tests' is empty
                        testsContainer.html('<div class="alert alert-info m-3">No tests available at the moment.</div>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error:", error);
                    console.log("Status:", status);
                    console.log("Response:", xhr.responseText);
                    // Show a user-friendly error
                    $('#tests_container').html('<div class="alert alert-danger m-3">Error loading tests. Please try again later.</div>');
                }
            });
        });

        function logout() {
            $.ajax({
                type: 'POST',
                url: 'end_session.php',
                data: {
                    'message': '1',
                },
                success: function (msg) {
                    alert(msg);
                    Cookies.remove('last_question_was_answered');
                    Cookies.remove('last_question');
                    Cookies.set('test_submitted_status', msg.toString());
                    window.location.replace("test_finished.php");
                }
            });
        }
    </script>
</body>

</html>