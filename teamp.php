<?php
include 'db_connection.php'; // Database connection file

// Function to get department members
function getDepartmentMembers($dept_id, $dept_name, $conn) {
    echo '<h2 class="team-heading main-head-2" id="' . strtolower(str_replace(' ', '-', $dept_name)) . '">' . $dept_name . '</h2>';
    
    $sql = "SELECT tm.*, d.name as department_name 
            FROM team_members tm 
            LEFT JOIN departments d ON tm.department_id = d.id 
            WHERE tm.department_id = ? AND tm.is_active = 1 
            ORDER BY tm.display_order";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $dept_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            displayTeamMember($row, $conn);
        }
    }
    $stmt->close();
}

// Function to display single team member
function displayTeamMember($member, $conn) {
    echo '<div class="col-md-3 col-sm-6">';
    echo '<div class="our-team">';
    echo '<div class="pic">';
    echo '<img src="' . ($member['image_path'] ?: 'assets/img/faculty/dummy.jpeg') . '" alt="' . $member['full_name'] . '">';
    
    // Get education details
    $education = getMemberEducation($member['id'], $conn);
    echo '<div class="hover-text">' . $education . '</div>';
    
    echo '</div>';
    echo '<div class="team-content">';
    echo '<h3 class="title">' . $member['full_name'] . '</h3>';
    echo '<span class="post">' . $member['position'] . '</span>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
}

// Function to get member education
function getMemberEducation($member_id, $conn) {
    $sql = "SELECT * FROM education WHERE member_id = ? ORDER BY display_order";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $member_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $education_text = "";
    while ($row = $result->fetch_assoc()) {
        $education_text .= $row['degree'] . " " . ($row['field'] ? $row['field'] . ", " : "") . $row['institution'] . "<br>";
    }
    
    $stmt->close();
    return $education_text ?: "Education information not available";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Your existing head content -->
</head>
<body>
    <!-- Your existing header and banner -->

    <div class="container" style="padding-top:60px; margin-bottom:-100px">
        <div class="row">
            <?php
            // Get all departments
            $dept_sql = "SELECT * FROM departments ORDER BY display_order";
            $dept_result = $conn->query($dept_sql);
            
            while ($dept = $dept_result->fetch_assoc()) {
                getDepartmentMembers($dept['id'], $dept['name'], $conn);
            }
            ?>
        </div>
    </div>

    <!-- Your existing footer and scripts -->
</body>
</html>

<?php $conn->close(); ?>