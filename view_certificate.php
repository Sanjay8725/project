<?php
// view_certificate.php
$conn = mysqli_connect("localhost", "root", "", "certificate_software");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Get certificate ID from URL parameter
$certificate_id = $_GET['id'] ?? 0;

if ($certificate_id) {
    $stmt = $conn->prepare("SELECT * FROM certificate_detail WHERE id = ?");
    $stmt->bind_param("i", $certificate_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $certificate = $result->fetch_assoc();
        
        // Generate full URL for the PDF
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
        $domain = $_SERVER['HTTP_HOST'];
        $pdfUrl = $protocol . $domain . '/' . $certificate['certificate_pdf'];
        
        echo "<h1>Certificate Details</h1>";
        echo "<p><strong>Name:</strong> " . htmlspecialchars($certificate['name']) . "</p>";
        echo "<p><strong>Register Number:</strong> " . htmlspecialchars($certificate['register']) . "</p>";
        echo "<p><strong>Batch:</strong> " . htmlspecialchars($certificate['batch']) . "</p>";
        echo "<p><strong>Academic Year:</strong> " . htmlspecialchars($certificate['academic_year']) . "</p>";
        echo "<p><strong>Year:</strong> " . htmlspecialchars($certificate['year']) . "</p>";
        echo "<p><strong>Semester:</strong> " . htmlspecialchars($certificate['semester']) . "</p>";
        echo "<p><strong>Campus:</strong> " . htmlspecialchars($certificate['campus']) . "</p>";
        echo "<p><strong>Certificate Type:</strong> " . htmlspecialchars($certificate['certificate_type']) . "</p>";
        echo "<p><strong>Certificate Title:</strong> " . htmlspecialchars($certificate['certificate_title']) . "</p>";
        echo "<p><strong>From Date:</strong> " . htmlspecialchars($certificate['from_date']) . "</p>";
        echo "<p><strong>To Date:</strong> " . htmlspecialchars($certificate['to_date']) . "</p>";
        echo "<p><strong>Status:</strong> " . htmlspecialchars($certificate['cer_status']) . "</p>";
        echo "<p><strong>Certificate PDF:</strong> <a href='" . $pdfUrl . "' target='_blank'>View PDF</a></p>";
    } else {
        echo "Certificate not found.";
    }
    
    $stmt->close();
} else {
    echo "Invalid certificate ID.";
}

$conn->close();
?>