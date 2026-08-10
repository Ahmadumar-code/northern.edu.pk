<?php
// team_functions.php - Optimized for speed

// Check if config.php exists and include it
if (!file_exists('config.php')) {
    die("System configuration error.");
}
require_once 'config.php';

function get_departments_with_members() {
    global $conn;
    
    // Single query to get all data with caching
    $sql = "SELECT 
                d.id as dept_id, 
                d.name as dept_name, 
                d.display_order as dept_order,
                tm.id as member_id,
                tm.full_name,
                tm.position,
                tm.image_path,
                tm.display_order as member_order
            FROM departments d
            LEFT JOIN team_members tm ON d.id = tm.department_id AND tm.is_active = 1
            ORDER BY d.display_order ASC, tm.display_order ASC";
    
    $result = $conn->query($sql);
    
    if (!$result) {
        return [];
    }
    
    $departments = [];
    while ($row = $result->fetch_assoc()) {
        $dept_id = $row['dept_id'];
        
        if (!isset($departments[$dept_id])) {
            $departments[$dept_id] = [
                'name' => $row['dept_name'],
                'order' => $row['dept_order'],
                'members' => []
            ];
        }
        
        if ($row['member_id']) {
            $departments[$dept_id]['members'][] = [
                'id' => $row['member_id'],
                'full_name' => $row['full_name'],
                'position' => $row['position'],
                'image_path' => $row['image_path']
            ];
        }
    }
    
    return $departments;
}

function display_team_members_fast() {
    $departments = get_departments_with_members();
    
    if (empty($departments)) {
        echo '<div class="col-12 text-center py-5">
                <h3>Team information is currently being updated.</h3>
                <p>Please check back soon.</p>
              </div>';
        return;
    }
    
    foreach ($departments as $dept_id => $department) {
        $dept_slug = strtolower(str_replace(' ', '-', $department['name']));
        
        echo '<h2 class="team-heading main-head-2" id="' . $dept_slug . '">' . htmlspecialchars($department['name']) . '</h2>';
        
        if (!empty($department['members'])) {
            echo '<div class="teachercards">';
            foreach ($department['members'] as $member) {
                echo '
                <div class="col-md-3 col-sm-6">
                    <div class="our-team" data-member-id="' . $member['id'] . '">
                        <div class="pic">
                            <img src="' . ($member['image_path'] ?: 'assets/img/faculty/dummy.jpeg') . '" 
                                 alt="' . htmlspecialchars($member['full_name']) . '" 
                                 loading="lazy">
                            <div class="hover-text">
                                Click to view details
                            </div>
                        </div>
                        <div class="team-content">
                            <h3 class="title">' . htmlspecialchars($member['full_name']) . '</h3>
                            <span class="post">' . htmlspecialchars($member['position']) . '</span>
                        </div>
                    </div>
                </div>';
            }
            echo '</div>';
        } else {
            echo '<div class="col-12"><p class="text-center text-muted">No team members listed yet.</p></div>';
        }
    }
}

function generate_quick_nav_fast() {
    global $conn;
    
    $sql = "SELECT name FROM departments ORDER BY display_order ASC";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        echo '<div class="section-nav">
                <h3>Quick Navigation</h3>
                <div class="nav-grid">';
        
        while ($dept = $result->fetch_assoc()) {
            $nav_id = strtolower(str_replace(' ', '-', $dept['name']));
            echo '<a href="#' . $nav_id . '" class="nav-item">' . htmlspecialchars($dept['name']) . '</a>';
        }
        
        echo '</div></div>';
        
        // Free result
        $result->free();
    }
}
?>