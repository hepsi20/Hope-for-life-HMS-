<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Complete Responsive Hospital Website Design</title>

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
        <a href="treatment.php">Treatment</a>
        <a href="../ADMIN/admin_login.php"><i class='bx bxs-user' ></i>Admin</a>
        <a href="logout.php"><i class='bx bx-log-out'></i>Logout</a>
    </nav>

    <div id="menu-btn" class="fas fa-bars"></div>
</header>
<!--header section ends-->

<div class="dashboard-container">
    <h2 class="dashboard-title">Appointment Dashboard</h2>
    
    <?php
    // Database connection
    include '../Backend/config.php';
    
    // SQL query to fetch data from bookappointment table
    $sql = "SELECT ba.book_id, ba.doctor_id, ba.patient_name, ba.patient_email, 
            ba.patient_gender, ba.appointment_date, ba.appointment_time, 
            ba.created_at, d.name as doctor_name
            FROM bookappointment ba
            LEFT JOIN doctors d ON ba.doctor_id = d.id
            ORDER BY ba.appointment_date, ba.appointment_time";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        echo "<table class='appointment-table'>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Patient Name</th>
                        <th>Doctor</th>
                        <th>Email</th>
                        <th>Gender</th>
                        <th>Appointment Date</th>
                        <th>Appointment Time</th>
                        <th>Booked On</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>";
        
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row["book_id"] . "</td>
                    <td>" . $row["patient_name"] . "</td>
                    <td>" . $row["doctor_name"] . "</td>
                    <td>" . $row["patient_email"] . "</td>
                    <td>" . $row["patient_gender"] . "</td>
                    <td>" . $row["appointment_date"] . "</td>
                    <td>" . $row["appointment_time"] . "</td>
                    <td>" . $row["created_at"] . "</td>
                    <td><a href='treatmentgo.php?book_id=" . $row["book_id"] . "' class='go-btn'>Go</a></td>
                </tr>";
        }
        echo "</tbody></table>";
    } else {
        echo "<p style='text-align: center; font-size: 1.8rem; margin-top: 2rem;'>No appointments found.</p>";
    }
    
    ?>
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