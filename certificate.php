<?php
$conn = mysqli_connect("localhost", "root", "", "certificate_software");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name              = $_POST['name'] ?? '';
    $reg               = $_POST['register'] ?? '';
    $batch             = $_POST['batch'] ?? '';
    $academic_year     = $_POST['academic_year'] ?? '';
    $year              = $_POST['year'] ?? '';
    $sem               = $_POST['semester'] ?? '';
    $campus            = $_POST['campus'] ?? '';
    $certificate_type  = $_POST['certificate_type'] ?? '';
    $certificate_title = $_POST['certificate_title'] ?? '';
    $status            = $_POST['cer_status'] ?? '';
    $from_date         = $_POST['from_date'] ?? '';
    $to_date           = $_POST['to_date'] ?? '';
    $pdfFile = $_FILES['certificate_pdf'] ?? null;
    $pdfPath = '';

    // Validate required fields
    if (empty($name) || empty($reg) || empty($certificate_type) || empty($certificate_title)) {
        echo "Error: Required fields are missing.";
        exit;
    }

    // Handle PDF upload
    if ($pdfFile && $pdfFile['error'] === UPLOAD_ERR_OK) {
        // Check if file is a PDF
        $fileType = mime_content_type($pdfFile['tmp_name']);
        if ($fileType !== 'application/pdf') {
            echo "Error: Only PDF files are allowed.";
            exit;
        }

        // Create upload directory if it doesn't exist
        $uploadDir = 'pdfs/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Generate unique filename
        $pdfName = uniqid() . '_' . preg_replace("/[^a-zA-Z0-9._-]/", "_", $pdfFile['name']);
        $targetPath = $uploadDir . $pdfName;

        // Move uploaded file
        if (move_uploaded_file($pdfFile['tmp_name'], $targetPath)) {
            // Store the relative path in database
            $pdfPath = $targetPath;
        } else {
            echo "Error uploading PDF file.";
            exit;
        }
    } else {
        echo "PDF file is required.";
        exit;
    }

    // Insert all required fields including from_date and to_date, including status and pdf
    $sql = "INSERT INTO `certificate_detail`(`name`, `register`, `batch`, `academic_year`, `year`, `semester`, `campus`, `certificate_type`, `certificate_title`, `from_date`, `to_date`, `cer_status`, `certificate_pdf`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        echo "Prepare failed: " . $conn->error;
    } else {
        $stmt->bind_param(
            "sssssssssssss",
            $name,
            $reg,
            $batch,
            $academic_year,
            $year,
            $sem,
            $campus,
            $certificate_type,
            $certificate_title,
            $from_date,
            $to_date,
            $status,
            $pdfPath
        );

        if ($stmt->execute()) {
            $last_id = $conn->insert_id;
            echo "Record inserted successfully! <br>";
            echo "View certificate: <a href='view_certificate.php?id=$last_id' target='_blank'>View Certificate Details</a>";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
    $conn->close();
}
?>