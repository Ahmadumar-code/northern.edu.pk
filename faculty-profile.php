<?php
// faculty-profile.php
require_once 'config.php';

$faculty_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($faculty_id > 0) {
    $conn = getDBConnection();
    
    $sql = "SELECT * FROM faculty_profiles WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $faculty_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0) {
        $faculty = $result->fetch_assoc();
        
        // Get education
        $education_sql = "SELECT * FROM faculty_education WHERE faculty_id = ? ORDER BY year DESC";
        $education_stmt = $conn->prepare($education_sql);
        $education_stmt->bind_param("i", $faculty_id);
        $education_stmt->execute();
        $education_result = $education_stmt->get_result();
        
        $education = array();
        while($row = $education_result->fetch_assoc()) {
            $education[] = $row;
        }
        
        // Get experience
        $experience_sql = "SELECT * FROM faculty_experience WHERE faculty_id = ? ORDER BY id";
        $experience_stmt = $conn->prepare($experience_sql);
        $experience_stmt->bind_param("i", $faculty_id);
        $experience_stmt->execute();
        $experience_result = $experience_stmt->get_result();
        
        $experience = array();
        while($row = $experience_result->fetch_assoc()) {
            $experience[] = $row;
        }
        
        $conn->close();
        
        // Now display the faculty profile using the data from $faculty, $education, and $experience
        // You can adapt your existing HTML structure to use these variables
    } else {
        // Faculty not found
        echo "Faculty profile not found";
    }
} else {
    // Invalid faculty ID
    echo "Invalid faculty ID";
}
?>  