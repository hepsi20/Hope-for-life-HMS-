<?php

include '../Backend/config.php';

// Initialize variables
$appointment_data = null;
$message = "";

// Check if book_id is provided
if (isset($_GET['book_id']) && !empty($_GET['book_id'])) {
    $book_id = $conn->real_escape_string($_GET['book_id']);
    
    // Get appointment details
    $query = "SELECT ba.*, d.name as doctor_name 
              FROM bookappointment ba 
              LEFT JOIN doctors d ON ba.doctor_id = d.id 
              WHERE ba.book_id = '$book_id'";
    
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $appointment_data = $result->fetch_assoc();
    } else {
        $message = "Appointment not found!";
    }
} else {
    $message = "Book ID is required!";
}

// Process form submission
if (isset($_POST['submit_problem'])) {
    $book_id = $conn->real_escape_string($_POST['book_id']);
    $problem = $conn->real_escape_string($_POST['problem']);
    
    // Update the problem field in the bookappointment table
    $update_query = "UPDATE bookappointment SET problem = '$problem' WHERE book_id = '$book_id'";
    
    if ($conn->query($update_query) === TRUE) {
        $message = "Problem submitted successfully!";
        // Refresh appointment data
        $query = "SELECT ba.*, d.name as doctor_name 
                  FROM bookappointment ba 
                  LEFT JOIN doctors d ON ba.doctor_id = d.id 
                  WHERE ba.book_id = '$book_id'";
        $result = $conn->query($query);
        if ($result && $result->num_rows > 0) {
            $appointment_data = $result->fetch_assoc();
        }
    } else {
        $message = "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treatment Details</title>

    <!--font awesome cdn link-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!--custom css file link-->
    <link rel="stylesheet" href="homepage.css">
    
</head>
<body>
    <!--header section starts-->
    <header class="header">
        <a href="#" class="logo"> <i class="fas fa-heartbeat">hope for life</i> </a>
        <nav class="navbar">
            <a href="Department.php">Book Appointment</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="../ADMIN/admin_login.php"><i class='bx bxs-user' ></i>Admin</a>
            <a href="logout.php"><i class='bx bx-log-out'></i>Logout</a>
        </nav>

        <div id="menu-btn" class="fas fa-bars"></div>
    </header>
    <!--header section ends-->

    <div class="treatment-container">
        <h2 class="treatment-title">Treatment Details</h2>
        
        <?php if (!empty($message)): ?>
            <div class="message <?php echo (strpos($message, 'Error') !== false || strpos($message, 'not found') !== false) ? 'error' : 'success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($appointment_data): ?>
            <div class="treatment-card">
                <div class="detail-row">
                    <div class="detail-label">Booking ID:</div>
                    <div class="detail-value"><?php echo $appointment_data['book_id']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Patient Name:</div>
                    <div class="detail-value"><?php echo $appointment_data['patient_name']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Doctor:</div>
                    <div class="detail-value"><?php echo $appointment_data['doctor_name']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Gender:</div>
                    <div class="detail-value"><?php echo $appointment_data['patient_gender']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Appointment Date:</div>
                    <div class="detail-value"><?php echo $appointment_data['appointment_date']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Appointment Time:</div>
                    <div class="detail-value"><?php echo $appointment_data['appointment_time']; ?></div>
                </div>
                
                <form method="POST" action="">
                    <input type="hidden" name="book_id" value="<?php echo $appointment_data['book_id']; ?>">
                    
                    <h3 class="section-title">Your Problem</h3>
                    <textarea name="problem" class="problem-box" placeholder="Please describe your problem here..."><?php echo $appointment_data['problem'] ?? ''; ?></textarea>
                    
                    <h3 class="section-title">Doctor's Diagnosis</h3>
                    <div class="treatment-box"><?php echo $appointment_data['description'] ? $appointment_data['description'] : 'Not yet provided'; ?></div>
                    
                    <h3 class="section-title">Treatment Solution</h3>
                    <div class="treatment-box"><?php echo $appointment_data['solution'] ? $appointment_data['solution'] : 'Not yet provided'; ?></div>
                    
                    <button type="submit" name="submit_problem" class="submit-btn">Submit Problem</button>
                </form>
            </div>
            
            <a href="dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
            <div class="treatment-actions">
            <a href="generate_report.php?book_id=<?php echo $appointment_data['book_id']; ?>" class="download-btn">
    <i class="fas fa-download"></i> Download Report
</a>
        </div>
        <?php else: ?>
            <p style="text-align: center; font-size: 1.8rem;">
                Cannot find the requested appointment.
                <br><br>
                <a href="dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
            </p>
        <?php endif; ?>
    </div>

    <!--custom js file link-->
    <script>
        let menu = document.querySelector('#menu-btn');
        let navbar = document.querySelector('.navbar');

        menu.onclick = () => {
            menu.classList.toggle('fa-times');
            navbar.classList.toggle('active');
        }

        window.onscroll = () => {
            menu.classList.remove('fa-times');
            navbar.classList.remove('active');
        }
    </script>
</body>
</html>