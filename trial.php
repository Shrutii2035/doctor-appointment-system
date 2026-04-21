<?php
$conn = new mysqli('localhost', 'root', '', 'project2');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to generate appointment ID based on the current date
function generateAppointmentId($conn, $appointment_date) {
    // Format the date as YYYYMMDD
    $datePrefix = $appointment_date->format('Ymd');

    // Query to count existing appointments for the given date
    $stmt = $conn->prepare("SELECT COUNT(*) FROM appointment WHERE DATE(time) = ?");
    $stmt->bind_param("s", $appointment_date->format('Y-m-d'));
    $stmt->execute();
    $stmt->bind_result($existingCount);
    $stmt->fetch();
    $stmt->close();

    // Generate the next sequential number
    $nextNumber = str_pad($existingCount + 1, 3, '0', STR_PAD_LEFT);

    // Create the appointment ID
    return "{$datePrefix}-{$nextNumber}";
}

// Example usage: Generate an appointment ID for a specific date
$appointment_date = new DateTime('2025-01-20'); // Set your desired appointment date
$appointment_id = generateAppointmentId($conn, $appointment_date);

// Now let's retrieve an appointment using the generated ID
$stmt = $conn->prepare("SELECT * FROM appointment WHERE id = ?");
$stmt->bind_param("s", $appointment_id); // Use "s" since the ID is now a string
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    ?>

    <!DOCTYPE HTML>
    <html>
    <head>
        <title>APPOINTMENT RECEIPT</title>
    </head>
    <body>
        <h1>Appointment Receipt</h1>
        <p><strong>Appointment ID : </strong><?php echo htmlspecialchars($row['id']); ?></p>
        <p><strong>Name : </strong><?php echo htmlspecialchars($row['name']); ?></p>
        <p><strong>Email : </strong><?php echo htmlspecialchars($row['email']); ?></p>
        <p><strong>Date : </strong><?php echo htmlspecialchars($row['date']); ?></p>

        <button onclick="window.print()">Print Receipt</button>
    </body>
    </html>

    <?php
} else {
    echo "No Appointment found.";
}

$stmt->close();
$conn->close();
?>
