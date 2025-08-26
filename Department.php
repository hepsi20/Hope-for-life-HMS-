<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Department Management</title>
    <link rel="stylesheet" href="Department.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="header-container">
            <a href="dashboard.php" class="back-button">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <h1>Hospital Department Management</h1>
        </div>
    </header>

    <div class="container">
        <!-- Dermatologist -->
        <section id="Dermatologist">
            <div class="department-icon">
                <img src="https://tse2.mm.bing.net/th?id=OIP.pj0n-eT1dPPXff5V0u8UbgHaEv&pid=Api&P=0&h=180" alt="Dermatologist Image">
            </div>
            <div class="department-content">
                <h2>1. Dermatologist</h2>
                <p>A dermatologist is a type of doctor that diagnoses and treats conditions that affect your hair, skin, and nails. They also treat conditions that affect mucous membranes, or the delicate tissue that lines your nose, mouth, and eyelids.</p>
                <a href="https://my.clevelandclinic.org/health/articles/22277-neurologist" class="learn-more">Learn more</a>
                <a href="bookd.php" class="book-button">Book Appointment</a>
            </div>
        </section>

        <!-- Cardiologist -->
        <section id="Cardiologist">
            <div class="department-icon">
                <img src="https://media.istockphoto.com/vectors/cardiologist-listens-to-a-heartbeat-healthy-heart-cardiology-vector-id1195893397?k=6&m=1195893397&s=612x612&w=0&h=sv0LL21qkujp2dSdD14HFCLaA24PSSgwAGZym5Xc5V0=" alt="Cardiologist Image">
            </div>
            <div class="department-content">
                <h2>2. Cardiologist</h2>
                <p>A cardiologist is a physician who's an expert in the care of your heart and blood vessels. They can treat or help you prevent a number of cardiovascular problems. They can also specialize in specific areas, like abnormal heart rhythms, heart failure or heart problems you've had since birth.</p>
                <a href="https://my.clevelandclinic.org/health/articles/21983-cardiologist" class="learn-more">Learn more</a>
                <a href="Bookappointments.php" class="book-button">Book Appointment</a>
            </div>
        </section>

        <!-- Neurologist -->
        <section id="Neurologist">
            <div class="department-icon">
                <img src="https://media.istockphoto.com/id/1963742267/vector/human-brain-study-flat-vector-illustration-neurologist-diagnose-brain-functions-and-health.jpg?s=612x612&w=0&k=20&c=ND2y6QKigiW912CyodAJ8MZ4TS5QhjFGNPPcPWTJpC8=" alt="Neurologist Image">
            </div>
            <div class="department-content">
                <h2>3. Neurologist</h2>
                <p>A neurologist is a medical doctor who specializes in diagnosing and treating diseases of the brain, spinal cord and nerves. Neurological diseases and conditions can affect nearly every part of your body and affect both adults and children.</p>
                <a href="https://my.clevelandclinic.org/health/articles/22277-neurologist" class="learn-more">Learn more</a>
                <a href="bookN.php" class="book-button">Book Appointment</a>
            </div>
        </section>

        <!-- Ophthalmologist-->
        <section id="Ophthalmologist">
            <div class="department-icon">
                <img src="https://static.vecteezy.com/system/resources/previews/016/186/391/original/optometrist-with-ophthalmologist-checks-patient-sight-optical-eye-test-and-spectacles-technology-in-flat-cartoon-hand-drawn-templates-illustration-vector.jpg" alt="Ophthalmologist Image">
            </div>
            <div class="department-content">
                <h2>4. Ophthalmologist</h2>
                <p>An ophthalmologist diagnoses and treats all eye diseases, performs eye surgery, and prescribes and fits eyeglasses and contact lenses to correct vision problems. Many ophthalmologists are also involved in scientific research on the causes and cures for eye diseases and vision disorders.</p>
                <a href="https://www.aao.org/eye-health/tips-prevention/what-is-ophthalmologist" class="learn-more">Learn more</a>
                <a href="bookO.php" class="book-button">Book Appointment</a>
            </div>
        </section>
    </div>

    <!-- Modal for Actions -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2 id="modal-title">Module Action</h2>
            <p id="modal-description">Content for the selected module will appear here.</p>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>