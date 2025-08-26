<?php
include "../Backend/config.php";
session_start(); // Start the session to access user data

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit();
}

// Get logged in user's ID
$user_id = $_SESSION['user_id'];

// Get doctor information from the database
$doctor_id = 104; // Dr. Lia's ID
$doctor = [];

$sql = "SELECT * FROM doctors WHERE id = '$doctor_id'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $doctor = $result->fetch_assoc();
} else {
    die("Error: Doctor not found.");
}

// Handle form submission
$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_name = $conn->real_escape_string($_POST['name']);
    $patient_email = $conn->real_escape_string($_POST['email']);
    $patient_gender = $conn->real_escape_string($_POST['gender']); // Added gender
    $appointment_date = $conn->real_escape_string($_POST['date']);
    $appointment_time = $conn->real_escape_string($_POST['time']);
    $doctor_id = $doctor['id'];
    
    // Include user_id in the INSERT query
    $sql = "INSERT INTO bookappointment (doctor_id, patient_name, patient_email, patient_gender, appointment_date, appointment_time, user_id) 
            VALUES ('$doctor_id', '$patient_name', '$patient_email', '$patient_gender', '$appointment_date', '$appointment_time', '$user_id')";
    
    if ($conn->query($sql) === TRUE) {
        $message = "Appointment booked successfully!";
    } else {
        $message = "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Fetch appointments for this doctor
$doctor_id = $doctor['id'];
$appointments = [];
$sql = "SELECT patient_name, patient_email, patient_gender, appointment_date, appointment_time FROM bookappointment 
        WHERE doctor_id = '$doctor_id' ORDER BY appointment_date, appointment_time";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Appointment Booking</title>
    <link rel="stylesheet" href="bookappointments.css">
</head>
<body>

    <header>
        <div class="header-container">
            <a href="department.php" class="back-button">
                <i class="fas fa-arrow-left"></i> Back to Book Appointment
            </a>
            <h1>Hospital Department Management</h1>
        </div>
    </header>

    
    <h2>Doctor Appointment Booking</h2>

    <?php if($message): ?>
    <div class="message <?php echo strpos($message, 'Error') !== false ? 'error' : 'success'; ?>">
        <?php echo $message; ?>
    </div>
    <?php endif; ?>

    <!-- Doctor Details -->
    <div class="doctor-card">
        <img src="<?php echo $doctor['image']; ?>" alt="Doctor">
        <h3><?php echo $doctor['name']; ?></h3>
        <p>Specialist: <?php echo $doctor['specialty']; ?></p>
        <p>Experience: <?php echo $doctor['experience']; ?></p>
        <p>Timing: <?php echo $doctor['timing']; ?></p>
    </div>

    <!-- Appointment Booking Form -->
    <div class="form-container">
        <h3>Book an Appointment</h3>
        <form id="appointmentForm" method="POST" action="">
            <label for="name">Your Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Your Email:</label>
            <input type="email" id="email" name="email" required>
            
            <label>Gender:</label>
            <div class="radio-group">
                <input type="radio" id="male" name="gender" value="Male" required>
                <label for="male">Male</label>
                
                <input type="radio" id="female" name="gender" value="Female">
                <label for="female">Female</label>
                
                <input type="radio" id="other" name="gender" value="Other">
                <label for="other">Other</label>
            </div>

            <label for="date">Select Date:</label>
            <input type="date" id="date" name="date" required>

            <label for="time">Select Time:</label>
            <select id="time" name="time" required>
                <option value="10:00 AM">10:00 AM</option>
                <option value="11:00 AM">11:00 AM</option>
                <option value="12:00 PM">12:00 PM</option>
                <option value="02:00 PM">02:00 PM</option>
                <option value="03:00 PM">03:00 PM</option>
            </select>

            <button type="submit">Book Appointment</button>
        </form>
    </div>

    <!-- Appointment List -->
    <h3 style="text-align: center;">Booked Appointments</h3>
    <table id="appointmentTable">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Gender</th>
                <th>Date</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($appointments as $appointment): ?>
            <tr>
                <td><?php echo htmlspecialchars($appointment['patient_name']); ?></td>
                <td><?php echo htmlspecialchars($appointment['patient_email']); ?></td>
                <td><?php echo htmlspecialchars($appointment['patient_gender']); ?></td>
                <td><?php echo htmlspecialchars($appointment['appointment_date']); ?></td>
                <td><?php echo htmlspecialchars($appointment['appointment_time']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>