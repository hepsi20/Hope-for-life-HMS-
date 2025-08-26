<?php
// Database connection
include '../Backend/config.php';

// Get counts for dashboard cards
// Count total doctors
$doctorQuery = "SELECT COUNT(*) as total_doctors FROM doctors";
$doctorResult = $conn->query($doctorQuery);
$doctorRow = $doctorResult->fetch_assoc();
$totalDoctors = $doctorRow['total_doctors'];

// Count total patients (unique patients from bookappointment)
$patientQuery = "SELECT COUNT(DISTINCT patient_name) as total_patients FROM bookappointment";
$patientResult = $conn->query($patientQuery);
$patientRow = $patientResult->fetch_assoc();
$totalPatients = $patientRow['total_patients'];

// Count total appointments
$scheduleQuery = "SELECT COUNT(*) as total_appointments FROM bookappointment";
$scheduleResult = $conn->query($scheduleQuery);
$scheduleRow = $scheduleResult->fetch_assoc();
$totalAppointments = $scheduleRow['total_appointments'];

// For beds available, we'll assume you have a beds table or use a placeholder
// Since we don't see a beds table in your schema, we'll leave it static for now
// You can replace this with actual data when you have that table
$bedsAvailable = 15;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible"
          content="IE=edge">
    <meta name="viewport" 
          content="width=device-width, 
                   initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" 
          href="Admin_Dashboard.css">
    <link rel="stylesheet" 
          href="Responsive.css">
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
          <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>

<body>
    <!-- for header part -->
    <header>
        <div class="logosec">
            <div class="logo"><i class="fas fa-heartbeat">hope for life</i></div>
            <!--<div class="logo">HOPE FOR LIFE</div>-->
            <img src="https://media.geeksforgeeks.org/wp-content/uploads/20221210182541/Untitled-design-(30).png"
                class="icn menuicn" 
                id="menuicn" 
                alt="menu-icon">
        </div>

        <div class="searchbar">
            <input type="text" 
                   placeholder="Search">
            <div class="searchbtn">
              <img src="https://media.geeksforgeeks.org/wp-content/uploads/20221210180758/Untitled-design-(28).png"
                    class="icn srchicn" 
                    alt="search-icon">
              </div>
        </div>

        <div class="message">
            <div class="dp">
              <img src="../images/d1.jpg.jpg"               
                    class="dpicn" 
                    alt="dp">
              </div>
        </div>
    </header>

    <div class="main-container">
        <div class="navcontainer">
            <nav class="nav">
                <div class="nav-upper-options">
                    <div class="nav-option option1">
                        <img src="https://media.geeksforgeeks.org/wp-content/uploads/20221210182148/Untitled-design-(29).png"
                            class="nav-img" 
                            alt="dashboard">
                            <h3><a href="dashboard.php">Dashboad</a></h3>
                    </div>

                    <div class="option2 nav-option">
                        <img src="https://img.icons8.com/?size=128&id=48189&format=png"
                            class="nav-img" 
                            alt="schedule">
                        <h3><a href="Schedule.php">Schedule</a></h3>
                    </div>


                    <div class="nav-option option4">
                        <img src="https://img.icons8.com/?size=100&id=9531&format=png"
                            class="nav-img" 
                            alt="patients">
                            <h3><a href="patients.php">Patients</a></h3>
                    </div>


                    <div class="nav-option logout">
                        <img src="https://media.geeksforgeeks.org/wp-content/uploads/20221210183321/7.png"
                            class="nav-img" 
                            alt="logout">
                        <h3><a href="logout.php">Logout</a></h3>
                    </div>
                </div>
            </nav>
        </div>
        <div class="main">
            <div class="searchbar2">
                <input type="text" 
                       name="" 
                       id="" 
                       placeholder="Search">
                <div class="searchbtn">
                  <img src="https://media.geeksforgeeks.org/wp-content/uploads/20221210180758/Untitled-design-(28).png"
                        class="icn srchicn" 
                        alt="search-button">
                  </div>
            </div>

            <div class="box-container">
                <div class="box box1">
                    <div class="text">
                        <h2 class="topic">Total Doctors</h2>
                        <h2 class="topic-heading"><?php echo $totalDoctors; ?></h2>
                    </div>
                    <img src="https://img.icons8.com/?size=96&id=tgkVMR2ZDo0Z&format=png"
                        alt="Views">
                </div>

                <div class="box box2">
                    <div class="text">
                        <h2 class="topic">Total Patients</h2>
                        <h2 class="topic-heading"><?php echo $totalPatients; ?></h2>
                    </div>
                    <img src="https://img.icons8.com/?size=96&id=14874&format=png" 
                         alt="total patients">
                </div>

                <div class="box box3">
                    <div class="text">
                        <h2 class="topic">Schedule</h2>
                        <h2 class="topic-heading"><?php echo $totalAppointments; ?></h2>
                    </div>
                    <img src="https://img.icons8.com/?size=128&id=48189&format=png"
                        alt="schedule">
                </div>

                <div class="box box4">
                    <div class="text">
                        <h2 class="topic">Beds Available</h2>
                        <h2 class="topic-heading"><?php echo $bedsAvailable; ?></h2>
                    </div>
                    <img src="https://img.icons8.com/?size=96&id=zVuzYLxp4Euc&format=png" 
                       alt="beds available">
                </div>
            </div>

            <div class="report-container">
                <div class="report-header">
                    <h1 class="recent-Articles">Recent Patients</h1>
                    <button class="view">View All</button>
                </div>

                <div class="report-body">
                    <div class="report-topic-heading">
                        <h3 class="t-op">Name</h3>
                        <h3 class="t-op">Date</h3>
                        <h3 class="t-op">Gender</h3>
                        <h3 class="t-op">Doctor</h3>
                        <h3 class="t-op">Status</h3>
                        <h3 class="t-op">Settings</h3>
                    </div>

                    <?php
                    // Query to get the 8 most recent appointments with doctor information
                    $sql = "SELECT b.book_id, b.patient_name, b.patient_gender, b.appointment_date, 
                            b.created_at, d.name as doctor_name
                            FROM bookappointment b
                            JOIN doctors d ON b.doctor_id = d.id
                            ORDER BY b.created_at DESC
                            LIMIT 8";
                    
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        // Output data for each row
                        while($row = $result->fetch_assoc()) {
                            $appointmentDate = date("d/m/Y", strtotime($row["appointment_date"]));
                            echo '<div class="item1">
                                <h3 class="t-op-nextlvl">' . $row["patient_name"] . '</h3>
                                <h3 class="t-op-nextlvl">' . $appointmentDate . '</h3>
                                <h3 class="t-op-nextlvl">' . $row["patient_gender"] . '</h3>
                                <h3 class="t-op-nextlvl">' . $row["doctor_name"] . '</h3>
                                <h3 class="t-op-nextlvl label-tag">Scheduled</h3>
                                <h3 class="t-op-nextlvl"><button><i class="fa-solid fa-trash"></i></button></h3>
                            </div>';
                        }
                    } else {
                        echo '<div class="item1"><h3 class="t-op-nextlvl">No recent appointments found</h3></div>';
                    }
                    
                    // Close the database connection
                    $conn->close();
                    ?>
                </div>
            </div>
        </div>
    </div>

    <script src="./dashboard.js"></script>
</body>
</html>