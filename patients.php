<?php
include '../Backend/config.php';

// Initialize variables
$patients_data = [];
$message = "";

// Fetch all patients' appointment data
$query = "SELECT ba.*, d.name as doctor_name 
          FROM bookappointment ba 
          LEFT JOIN doctors d ON ba.doctor_id = d.id
          ORDER BY ba.created_at DESC";

$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $patients_data[] = $row;
    }
} else {
    $message = "No appointments found!";
}

// Process form submission if on the details page
if (isset($_POST['submit_diagnosis'])) {
    $book_id = $conn->real_escape_string($_POST['book_id']);
    $description = $conn->real_escape_string($_POST['description']);
    $solution = $conn->real_escape_string($_POST['solution']);
    
    // Update the diagnosis and solution fields in the bookappointment table
    $update_query = "UPDATE bookappointment SET description = '$description', solution = '$solution' WHERE book_id = '$book_id'";
    
    if ($conn->query($update_query) === TRUE) {
        $message = "Diagnosis and treatment solution updated successfully!";
        // Redirect back to patients list
        header("Location: patients.php?success=1");
        exit();
    } else {
        $message = "Error updating record: " . $conn->error;
    }
}

// Check if viewing a specific patient's details
$viewing_details = false;
$patient_details = null;

if (isset($_GET['view_patient']) && !empty($_GET['view_patient'])) {
    $viewing_details = true;
    $book_id = $conn->real_escape_string($_GET['view_patient']);
    
    // Get specific patient details
    $query = "SELECT ba.*, d.name as doctor_name 
              FROM bookappointment ba 
              LEFT JOIN doctors d ON ba.doctor_id = d.id 
              WHERE ba.book_id = '$book_id'";
    
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $patient_details = $result->fetch_assoc();
    } else {
        $message = "Patient appointment not found!";
        $viewing_details = false;
    }
}

// Check for success message from redirect
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $message = "Diagnosis and treatment solution updated successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients - Hospital Management System</title>

    <!--font awesome cdn link-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!--custom css file link-->

    <style>
        /* Additional styles for patients list and details */
        .patients-container {
            width: 90%;
            margin: 8rem auto 2rem;
            padding: 2rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            border-radius: 0.5rem;
            background: #fff;
        }
        
        .patients-title {
            text-align: center;
            margin-bottom: 2rem;
            color: #16a085;
            font-size: 2.5rem;
        }
        
        .message {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 2rem;
            text-align: center;
            font-size: 1.6rem;
        }
        
        .success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .patients-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
        }
        
        .patients-table th, .patients-table td {
            padding: 1.2rem 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .patients-table th {
            background-color: #f8f9fa;
            color: #16a085;
            font-weight: bold;
        }
        
        .patients-table tr:hover {
            background-color: #f8f9fa;
        }
        
        .action-btn {
            display: inline-block;
            padding: 0.5rem 1.5rem;
            border-radius: 0.3rem;
            background-color: #16a085;
            color: #fff;
            text-decoration: none;
            font-size: 1.4rem;
            transition: all 0.3s ease;
        }
        
        .action-btn:hover {
            background-color: #128173;
            transform: translateY(-2px);
        }
        
        .patient-details-container {
            width: 90%;
            margin: 8rem auto 2rem;
            padding: 2rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            border-radius: 0.5rem;
            background: #fff;
        }
        
        .patient-details-title {
            text-align: center;
            margin-bottom: 2rem;
            color: #16a085;
            font-size: 2.5rem;
        }
        
        .patient-details-card {
            border: 1px solid #eee;
            border-radius: 0.5rem;
            padding: 2rem;
        }
        
        .detail-row {
            display: flex;
            margin-bottom: 1.5rem;
            border-bottom: 1px dashed #eee;
            padding-bottom: 1rem;
        }
        
        .detail-label {
            width: 30%;
            font-weight: bold;
            color: #444;
            font-size: 1.6rem;
        }
        
        .detail-value {
            width: 70%;
            font-size: 1.6rem;
        }
        
        .section-title {
            margin: 2rem 0 1rem;
            color: #16a085;
            font-size: 1.8rem;
        }
        
        .problem-box {
            padding: 1.5rem;
            background-color: #f8f9fa;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            min-height: 100px;
            font-size: 1.5rem;
        }
        
        .treatment-box {
            width: 100%;
            padding: 1.5rem;
            border: 1px solid #ddd;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            min-height: 120px;
            font-size: 1.5rem;
            resize: vertical;
        }
        
        .read-only {
            background-color: #f8f9fa;
            cursor: not-allowed;
        }
        
        .submit-btn {
            display: block;
            width: 100%;
            padding: 1.2rem;
            background-color: #16a085;
            color: #fff;
            border: none;
            border-radius: 0.5rem;
            font-size: 1.6rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 2rem;
        }
        
        .submit-btn:hover {
            background-color: #128173;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 2rem;
            color: #16a085;
            font-size: 1.6rem;
            text-decoration: none;
        }
        
        .back-link i {
            margin-right: 0.5rem;
        }
        
        .no-records {
            text-align: center;
            font-size: 1.8rem;
            margin: 2rem 0;
            color: #666;
        }
    </style>
    

</head>
<body>
    </header>
    <!--header section ends-->

    <?php if (!$viewing_details): ?>
    <!-- Patients List View -->
    <div class="patients-container">
        <h2 class="patients-title">Patients List</h2>
        
        <?php if (!empty($message)): ?>
            <div class="message <?php echo (strpos($message, 'Error') !== false || strpos($message, 'not found') !== false) ? 'error' : 'success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($patients_data)): ?>
            <table class="patients-table">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Patient Name</th>
                        <th>Doctor</th>
                        <th>Gender</th>
                        <th>Appointment Date</th>
                        <th>Appointment Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($patients_data as $patient): ?>
                        <tr>
                            <td><?php echo $patient['book_id']; ?></td>
                            <td><?php echo $patient['patient_name']; ?></td>
                            <td><?php echo $patient['doctor_name']; ?></td>
                            <td><?php echo $patient['patient_gender']; ?></td>
                            <td><?php echo $patient['appointment_date']; ?></td>
                            <td><?php echo $patient['appointment_time']; ?></td>
                            <td>
                                <a href="patients.php?view_patient=<?php echo $patient['book_id']; ?>" class="action-btn">Go</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-records">No patient appointments found!</p>
        <?php endif; ?>
    </div>
    
    <?php else: ?>
    <!-- Patient Details View -->
    <div class="patient-details-container">
        <h2 class="patient-details-title">Patient Details</h2>
        
        <?php if (!empty($message)): ?>
            <div class="message <?php echo (strpos($message, 'Error') !== false || strpos($message, 'not found') !== false) ? 'error' : 'success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($patient_details): ?>
            <div class="patient-details-card">
                <div class="detail-row">
                    <div class="detail-label">Booking ID:</div>
                    <div class="detail-value"><?php echo $patient_details['book_id']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Patient Name:</div>
                    <div class="detail-value"><?php echo $patient_details['patient_name']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Doctor:</div>
                    <div class="detail-value"><?php echo $patient_details['doctor_name']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Email:</div>
                    <div class="detail-value"><?php echo $patient_details['patient_email']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Gender:</div>
                    <div class="detail-value"><?php echo $patient_details['patient_gender']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Appointment Date:</div>
                    <div class="detail-value"><?php echo $patient_details['appointment_date']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Appointment Time:</div>
                    <div class="detail-value"><?php echo $patient_details['appointment_time']; ?></div>
                </div>
                
                <form method="POST" action="">
                    <input type="hidden" name="book_id" value="<?php echo $patient_details['book_id']; ?>">
                    
                    <h3 class="section-title">Patient's Problem</h3>
                    <div class="problem-box"><?php echo !empty($patient_details['problem']) ? $patient_details['problem'] : 'No problem specified yet'; ?></div>
                    
                    <h3 class="section-title">Doctor's Diagnosis</h3>
                    <textarea name="description" class="treatment-box" placeholder="Enter diagnosis here..."><?php echo $patient_details['description'] ?? ''; ?></textarea>
                    
                    <h3 class="section-title">Treatment Solution</h3>
                    <textarea name="solution" class="treatment-box" placeholder="Enter treatment solution here..."><?php echo $patient_details['solution'] ?? ''; ?></textarea>
                    
                    <button type="submit" name="submit_diagnosis" class="submit-btn">Save Diagnosis & Treatment</button>
                </form>
            </div>
            
            <a href="patients.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Patient List</a>
        <?php else: ?>
            <p class="no-records">
                Cannot find the requested patient appointment.
                <br><br>
                <a href="patients.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Patient List</a>
            </p>
        <?php endif; ?>
    </div>
    <?php endif; ?>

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