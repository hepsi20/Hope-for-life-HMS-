<?php

include "../Backend/config.php";

// Fetch all doctors from the doctors table
$doctorsSql = "SELECT id, name, specialty FROM doctors";
$doctorsResult = $conn->query($doctorsSql);

$doctorInfo = [];
if ($doctorsResult && $doctorsResult->num_rows > 0) {
    while($doctor = $doctorsResult->fetch_assoc()) {
        $doctorInfo[$doctor['id']] = [
            'name' => $doctor['name'],
            'department' => $doctor['specialty']
        ];
    }
}

// Fetch appointment data with doctor names and departments from doctors table
$sql = "SELECT b.book_id, b.patient_name, b.patient_email, b.appointment_date, b.appointment_time, 
        b.doctor_id, d.name as doctor_name, d.specialty as department
        FROM bookappointment b 
        LEFT JOIN doctors d ON b.doctor_id = d.id 
        ORDER BY b.appointment_date";

// If filters are applied via GET parameters
if(isset($_GET['doctor']) && $_GET['doctor'] != 'all') {
    $doctor = $conn->real_escape_string($_GET['doctor']);
    if(strpos($sql, 'WHERE') !== false) {
        $sql .= " AND d.name = '$doctor'";
    } else {
        $sql .= " WHERE d.name = '$doctor'";
    }
}

if(isset($_GET['department']) && $_GET['department'] != 'all') {
    $department = $conn->real_escape_string($_GET['department']);
    if(strpos($sql, 'WHERE') !== false) {
        $sql .= " AND d.specialty = '$department'";
    } else {
        $sql .= " WHERE d.specialty = '$department'";
    }
}

if(isset($_GET['date']) && $_GET['date'] != 'all') {
    $date = $conn->real_escape_string($_GET['date']);
    if($date == 'upcoming') {
        if(strpos($sql, 'WHERE') !== false) {
            $sql .= " AND b.appointment_date >= CURDATE()";
        } else {
            $sql .= " WHERE b.appointment_date >= CURDATE()";
        }
    } else if($date == 'past') {
        if(strpos($sql, 'WHERE') !== false) {
            $sql .= " AND b.appointment_date < CURDATE()";
        } else {
            $sql .= " WHERE b.appointment_date < CURDATE()";
        }
    } else {
        if(strpos($sql, 'WHERE') !== false) {
            $sql .= " AND b.appointment_date = '$date'";
        } else {
            $sql .= " WHERE b.appointment_date = '$date'";
        }
    }
}

$result = $conn->query($sql);

// Extract unique doctor names and departments for the filters
$doctors = [];
$departments = [];

// Get unique doctors and departments from the doctors table
$doctorFilterSql = "SELECT DISTINCT name, specialty FROM doctors ORDER BY name";
$doctorFilterResult = $conn->query($doctorFilterSql);

if ($doctorFilterResult && $doctorFilterResult->num_rows > 0) {
    while($row = $doctorFilterResult->fetch_assoc()) {
        $doctors[$row['name']] = $row['specialty'];
        if (!in_array($row['specialty'], $departments)) {
            $departments[] = $row['specialty'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Schedule</title>
    <link rel="stylesheet" href="Schedule.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="logosec">
            <div class="logo"><img src="images/heartbeat_logo.png" alt="logo">HOPE FOR LIFE</div>
            <img src="https://media.geeksforgeeks.org/wp-content/uploads/20221210182541/Untitled-design-(30).png"
                class="icn menuicn" 
                id="menuicn" 
                alt="menu-icon">
        </div>
        <div class="searchbar">
            <input type="text" placeholder="Search" id="searchInput">
            <div class="searchbtn">
                <img src="https://media.geeksforgeeks.org/wp-content/uploads/20221210180758/Untitled-design-(28).png"
                    class="icn srchicn" 
                    alt="search-icon">
            </div>
        </div>

        <div class="message">
            <div class="dp">
                <img src="images/d1.jpg.jpg" class="dpicn" alt="dp">
            </div>
        </div>
    </header>

    <div class="main-container">
        <!-- Navigation Section -->
        <div class="navcontainer" id="navcontainer">
            <nav class="nav">
                <div class="nav-upper-options">
                    <div class="nav-option option1">
                        <img src="https://media.geeksforgeeks.org/wp-content/uploads/20221210182148/Untitled-design-(29).png"
                            class="nav-img" 
                            alt="dashboard">
                        <h3><a href="Admin_Dashboard.php">Dashboard</a></h3>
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
                        <h3><a href="logout.html">Logout</a></h3>
                    </div>
                </div>
            </nav>
        </div>

        <!-- Main Content Section -->
        <div class="main" id="main">
            <div class="searchbar2">
                <input type="text" placeholder="Search" id="mobileSearchInput">
                <div class="searchbtn">
                    <img src="https://media.geeksforgeeks.org/wp-content/uploads/20221210180758/Untitled-design-(28).png"
                        class="icn srchicn" 
                        alt="search-button">
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-container">
                <form action="" method="GET" id="filterForm">
                    <select id="departmentFilter" name="department" onchange="this.form.submit()">
                        <option value="all">All Departments</option>
                        <?php foreach($departments as $dept): ?>
                            <option value="<?php echo $dept; ?>" <?php echo (isset($_GET['department']) && $_GET['department'] == $dept) ? 'selected' : ''; ?>>
                                <?php echo $dept; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    
                    <select id="doctorFilter" name="doctor" onchange="this.form.submit()">
                        <option value="all">All Doctors</option>
                        <?php foreach($doctors as $doctor => $dept): ?>
                            <option value="<?php echo $doctor; ?>" <?php echo (isset($_GET['doctor']) && $_GET['doctor'] == $doctor) ? 'selected' : ''; ?>>
                                <?php echo $doctor; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    
                    <select id="dateFilter" name="date" onchange="this.form.submit()">
                        <option value="all">All Dates</option>
                        <option value="<?php echo date('Y-m-d'); ?>" <?php echo (isset($_GET['date']) && $_GET['date'] == date('Y-m-d')) ? 'selected' : ''; ?>>
                            Today (<?php echo date('F j'); ?>)
                        </option>
                        <option value="upcoming" <?php echo (isset($_GET['date']) && $_GET['date'] == 'upcoming') ? 'selected' : ''; ?>>Upcoming</option>
                        <option value="past" <?php echo (isset($_GET['date']) && $_GET['date'] == 'past') ? 'selected' : ''; ?>>Past</option>
                    </select>
                </form>
            </div>

            <!-- Schedule Container -->
            <div class="report-container">
                <div class="report-header">
                    <h2>Scheduled List</h2>
                    <button id="viewAllBtn" class="view-all-btn">View All</button>
                </div>
                <div class="table-responsive">
                    <table class="schedule-table">
                        <thead>
                            <tr>
                                <th>Patient ID</th>
                                <th>Patient Name</th>
                                <th>Department</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Doctor</th>
                                <th>Visit Purpose</th>
                            </tr>
                        </thead>
                        <tbody id="scheduleTableBody">
                            <?php
                            if ($result && $result->num_rows > 0) {
                                // Output data of each row
                                while($row = $result->fetch_assoc()) {
                                    $formattedDate = date('M d, Y', strtotime($row["appointment_date"]));
                                    
                                    // Generate a placeholder for visit purpose
                                    $visitPurpose = "Regular checkup";
                                    
                                    echo "<tr>";
                                    echo "<td>" . $row["book_id"] . "</td>";
                                    echo "<td>" . $row["patient_name"] . "</td>";
                                    echo "<td>" . $row["department"] . "</td>";
                                    echo "<td>" . $formattedDate . "</td>";
                                    echo "<td>" . $row["appointment_time"] . "</td>";
                                    echo "<td>" . ($row["doctor_name"] ?? "Unassigned") . "</td>";
                                    echo "<td>" . $visitPurpose . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='7'>No appointments found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for View All -->
    <div id="viewAllModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h2>Full Schedule</h2>
            <div class="filter-container">
                <form action="" method="GET" id="modalFilterForm">
                    <select id="modalDepartmentFilter" name="department">
                        <option value="all">All Departments</option>
                        <?php foreach($departments as $dept): ?>
                            <option value="<?php echo $dept; ?>"><?php echo $dept; ?></option>
                        <?php endforeach; ?>
                    </select>
                    
                    <select id="modalDoctorFilter" name="doctor">
                        <option value="all">All Doctors</option>
                        <?php foreach($doctors as $doctor => $dept): ?>
                            <option value="<?php echo $doctor; ?>"><?php echo $doctor; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="button" id="applyModalFilters">Apply Filters</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="schedule-table" id="fullScheduleTable">
                    <thead>
                        <tr>
                            <th>Patient ID</th>
                            <th>Patient Name</th>
                            <th>Department</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Doctor</th>
                            <th>Visit Purpose</th>
                            <th>Doctor's Review</th>
                        </tr>
                    </thead>
                    <tbody id="modalTableBody">
                        <?php
                        // Reset the result pointer to beginning
                        if ($result) {
                            $result->data_seek(0);
                            while($row = $result->fetch_assoc()) {
                                $formattedDate = date('M d, Y', strtotime($row["appointment_date"]));
                                
                                // Generate placeholders
                                $visitPurpose = "Regular checkup";
                                $doctorReview = "Pending";
                                
                                echo "<tr>";
                                echo "<td>" . $row["book_id"] . "</td>";
                                echo "<td>" . $row["patient_name"] . "</td>";
                                echo "<td>" . $row["department"] . "</td>";
                                echo "<td>" . $formattedDate . "</td>";
                                echo "<td>" . $row["appointment_time"] . "</td>";
                                echo "<td>" . ($row["doctor_name"] ?? "Unassigned") . "</td>";
                                echo "<td>" . $visitPurpose . "</td>";
                                echo "<td>" . $doctorReview . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8'>No appointments found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        // Modal functionality
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('viewAllModal');
            const viewAllBtn = document.getElementById('viewAllBtn');
            const closeBtn = document.querySelector('.close-btn');
            const menuIcon = document.getElementById('menuicn');
            const navContainer = document.getElementById('navcontainer');
            const mainContent = document.getElementById('main');
            const searchInput = document.getElementById('searchInput');
            const mobileSearchInput = document.getElementById('mobileSearchInput');
            
            // Open modal
            viewAllBtn.addEventListener('click', function() {
                modal.style.display = 'block';
            });
            
            // Close modal
            closeBtn.addEventListener('click', function() {
                modal.style.display = 'none';
            });
            
            // Close modal when clicking outside
            window.addEventListener('click', function(event) {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            });
            
            // Toggle sidebar
            if (menuIcon) {
                menuIcon.addEventListener('click', function() {
                    navContainer.classList.toggle('navclose');
                    mainContent.classList.toggle('main-expanded');
                });
            }
            
            // Search functionality
            function filterTable(input, tableBodyId) {
                const filter = input.value.toUpperCase();
                const tableBody = document.getElementById(tableBodyId);
                const rows = tableBody.getElementsByTagName('tr');
                
                for (let i = 0; i < rows.length; i++) {
                    let found = false;
                    const cells = rows[i].getElementsByTagName('td');
                    
                    for (let j = 0; j < cells.length; j++) {
                        const cell = cells[j];
                        if (cell) {
                            const textValue = cell.textContent || cell.innerText;
                            if (textValue.toUpperCase().indexOf(filter) > -1) {
                                found = true;
                                break;
                            }
                        }
                    }
                    
                    rows[i].style.display = found ? '' : 'none';
                }
            }
            
            if (searchInput) {
                searchInput.addEventListener('keyup', function() {
                    filterTable(this, 'scheduleTableBody');
                });
            }
            
            if (mobileSearchInput) {
                mobileSearchInput.addEventListener('keyup', function() {
                    filterTable(this, 'scheduleTableBody');
                });
            }
            
            // Modal filter functionality
            const applyModalFilters = document.getElementById('applyModalFilters');
            if (applyModalFilters) {
                applyModalFilters.addEventListener('click', function() {
                    const department = document.getElementById('modalDepartmentFilter').value;
                    const doctor = document.getElementById('modalDoctorFilter').value;
                    
                    const rows = document.getElementById('modalTableBody').getElementsByTagName('tr');
                    
                    for (let i = 0; i < rows.length; i++) {
                        const cells = rows[i].getElementsByTagName('td');
                        if (cells.length > 0) {
                            const rowDepartment = cells[2].textContent || cells[2].innerText;
                            const rowDoctor = cells[5].textContent || cells[5].innerText;
                            
                            let departmentMatch = department === 'all' || rowDepartment === department;
                            let doctorMatch = doctor === 'all' || rowDoctor === doctor;
                            
                            rows[i].style.display = (departmentMatch && doctorMatch) ? '' : 'none';
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>
<?php
// Close connection
$conn->close();
?>