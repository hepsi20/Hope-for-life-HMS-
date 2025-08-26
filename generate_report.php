<?php
// Start output buffering to prevent any content sending headers prematurely
ob_start();

// Include database connection
include '../Backend/config.php';

// Error handling wrapped in try-catch to prevent output before PDF generation
try {
    // Check if book_id is provided
    if (!isset($_GET['book_id']) || empty($_GET['book_id'])) {
        throw new Exception("No appointment selected.");
    }

    $book_id = $_GET['book_id'];

    // Fetch appointment details with problem, description, and solution
    $sql = "SELECT ba.*, d.name as doctor_name, d.specialty as doctor_specialty
            FROM bookappointment ba
            LEFT JOIN doctors d ON ba.doctor_id = d.id
            WHERE ba.book_id = ?";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        throw new Exception("Appointment not found.");
    }

    $appointment = $result->fetch_assoc();

    // Require TCPDF library
    require_once('tcpdf/tcpdf.php');

    // Create new PDF document
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // Set document information
    $pdf->SetCreator('Hope for Life Hospital');
    $pdf->SetAuthor('Hope for Life Hospital');
    $pdf->SetTitle('Patient Report');
    $pdf->SetSubject('Patient Report');

    // Remove header and footer
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);

    // Set default monospaced font
    $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

    // Set margins
    $pdf->SetMargins(15, 15, 15);

    // Set auto page breaks
    $pdf->SetAutoPageBreak(TRUE, 15);

    // Set image scale factor
    $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

    // Set font
    $pdf->SetFont('helvetica', '', 10);

    // Add a page
    $pdf->AddPage();

    // Get today's date for the report
    $report_date = date('F j, Y');

    // Define hospital header with blue background
    $hospital_header = '
    <table width="100%" cellpadding="5" style="border-collapse: collapse;">
        <tr bgcolor="#4682B4" style="color: white;">
            <td width="50%" style="font-size: 22px; font-weight: bold; padding: 10px;">Patient Report</td>
            <td width="50%" style="font-size: 22px; font-weight: bold; text-align: right; padding: 10px;">Hope for Life</td>
        </tr>
    </table>';

    // Write the header
    $pdf->writeHTML($hospital_header, true, false, true, false, '');

    $pdf->Ln(5);

    // Patient details section
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 10, 'Patient Details', 0, 1);
    $pdf->SetFont('helvetica', '', 10);

    // Create patient details table
    $patient_details = '
    <table border="1" cellpadding="5" style="border-collapse: collapse;">
        <tr bgcolor="#F5F5F5">
            <td width="30%"><b>Name</b></td>
            <td width="70%">' . $appointment['patient_name'] . '</td>
        </tr>
        <tr>
            <td><b>ID No.</b></td>
            <td>' . sprintf("%06d", $appointment['book_id']) . '</td>
        </tr>
        <tr bgcolor="#F5F5F5">
            <td><b>Visit Date</b></td>
            <td>' . date('F j, Y', strtotime($appointment['appointment_date'])) . '</td>
        </tr>
        <tr>
            <td><b>Visit Time</b></td>
            <td>' . $appointment['appointment_time'] . '</td>
        </tr>
        <tr bgcolor="#F5F5F5">
            <td><b>Gender</b></td>
            <td>' . $appointment['patient_gender'] . '</td>
        </tr>
        <tr>
            <td><b>Age</b></td>
            <td>35 years</td>
        </tr>
        <tr bgcolor="#F5F5F5">
            <td><b>Doctor Name</b></td>
            <td>' . $appointment['doctor_name'] . '</td>
        </tr>
        <tr>
            <td><b>Doctor Specialty</b></td>
            <td>' . $appointment['doctor_specialty'] . '</td>
        </tr>
    </table>';

    $pdf->writeHTML($patient_details, true, false, true, false, '');

    $pdf->Ln(5);

    // Medical Information
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 10, 'Medical Information', 0, 1);
    $pdf->SetFont('helvetica', '', 10);

    // Create medical information table
    $problem = !empty($appointment['problem']) ? $appointment['problem'] : 'Not specified';
    $diagnosis = !empty($appointment['description']) ? $appointment['description'] : 'Not yet provided';
    $solution = !empty($appointment['solution']) ? $appointment['solution'] : 'Not yet provided';

    $medical_info = '
    <table border="1" cellpadding="5" style="border-collapse: collapse;">
        <tr bgcolor="#F5F5F5">
            <td width="30%"><b>Patient\'s Problem</b></td>
            <td width="70%">' . $problem . '</td>
        </tr>
        <tr>
            <td><b>Doctor\'s Diagnosis</b></td>
            <td>' . $diagnosis . '</td>
        </tr>
        <tr bgcolor="#F5F5F5">
            <td><b>Treatment Solution</b></td>
            <td>' . $solution . '</td>
        </tr>
    </table>';

    $pdf->writeHTML($medical_info, true, false, true, false, '');

    // Footer
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'I', 8);
    $pdf->Cell(0, 10, 'Report generated on: ' . $report_date, 0, 1, 'L');
    $pdf->Cell(0, 10, 'Hope for Life Hospital - 1500 San Pablo Street', 0, 1, 'C');
    $pdf->Cell(0, 10, 'Contact: 1-800-765-7678', 0, 1, 'C');

    // Clean any output buffers before generating PDF
    ob_end_clean();

    // Close and output the PDF
    $pdf_name = 'Patient_Report_' . $appointment['book_id'] . '.pdf';
    $pdf->Output($pdf_name, 'D');
    
} catch (Exception $e) {
    // Clean output buffer
    ob_end_clean();
    
    // Display error message
    echo "<div style='color:red; padding:20px; text-align:center;'>";
    echo "<h3>Error</h3>";
    echo $e->getMessage();
    echo "<br><br><a href='javascript:history.back()'>Go Back</a>";
    echo "</div>";
}
?>