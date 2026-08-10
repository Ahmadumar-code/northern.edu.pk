<?php
// export_faculty_data.php
require_once 'config.php';

header('Content-Type: application/json');

$conn = getDBConnection();

// Get all faculty profiles with their related data
$sql = "SELECT * FROM faculty_profiles ORDER BY name";
$result = $conn->query($sql);

$faculty_data = [];

while ($row = $result->fetch_assoc()) {
    $faculty_id = $row['id'];
    
    // Get education details
    $education_sql = "SELECT * FROM faculty_education WHERE faculty_id = ? ORDER BY year DESC";
    $education_stmt = $conn->prepare($education_sql);
    $education_stmt->bind_param("i", $faculty_id);
    $education_stmt->execute();
    $education_result = $education_stmt->get_result();
    
    $education = [];
    while ($edu_row = $education_result->fetch_assoc()) {
        $education[] = $edu_row;
    }
    
    // Get experience details
    $experience_sql = "SELECT * FROM faculty_experience WHERE faculty_id = ? ORDER BY id";
    $experience_stmt = $conn->prepare($experience_sql);
    $experience_stmt->bind_param("i", $faculty_id);
    $experience_stmt->execute();
    $experience_result = $experience_stmt->get_result();
    
    $experience = [];
    while ($exp_row = $experience_result->fetch_assoc()) {
        $experience[] = $exp_row;
    }
    
    // Get contact information
    $contact_sql = "SELECT * FROM faculty_contact_info WHERE faculty_id = ?";
    $contact_stmt = $conn->prepare($contact_sql);
    $contact_stmt->bind_param("i", $faculty_id);
    $contact_stmt->execute();
    $contact_result = $contact_stmt->get_result();
    
    $contact_info = [];
    while ($contact_row = $contact_result->fetch_assoc()) {
        $contact_info[] = $contact_row;
    }
    
    $faculty_data[] = [
        'profile' => $row,
        'education' => $education,
        'experience' => $experience,
        'contact_info' => $contact_info
    ];
}

$conn->close();

// Output as JSON
echo json_encode($faculty_data, JSON_PRETTY_PRINT);

// Also save to file
file_put_contents('faculty_data_export.json', json_encode($faculty_data, JSON_PRETTY_PRINT));
echo "\n\nData also saved to faculty_data_export.json\n";
?>