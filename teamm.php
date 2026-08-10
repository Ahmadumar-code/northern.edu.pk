<?php
require_once 'db_config.php';

// Get all departments
$departments = get_departments();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Team | Northern University</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/facultystyle.css">
    <style>
        .our-team {
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        .our-team:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="container-fluid">
    <div class="preloader">
        <div class="loader"></div>
    </div>

    <?php include 'navbar.php'; ?>

    <div class="col-lg-12 mt-2">
        <div class="image-container">
            <img src="assets/img/all-img/team.jpg" style="width: 100%; height: auto; margin-top:81px;" 
                alt="Northern University Team">
        </div>
    </div>

    <div style="display: flex; justify-content: center; align-items: center; margin-top:20px; margin-bottom:-40px;">
        <h1 class="text-center main-head" style="color: #3e4095; font-size:40px;">Team Members</h1>
    </div>

    <div class="container" style="padding-top:60px; margin-bottom:-100px">
        <?php
        // Loop through departments
        while($department = $departments->fetch_assoc()) {
            $dept_id = $department['id'];
            $dept_name = $department['name'];
            
            // Get team members for this department
            $members = get_team_members_by_department($dept_id);
            
            // Only display department if it has members
            if($members->num_rows > 0) {
                echo '<div class="row">';
                echo '<h2 class="team-heading main-head-2" id="' . strtolower(str_replace(' ', '-', $dept_name)) . '">' . htmlspecialchars($dept_name) . '</h2>';
                
                // Loop through team members
                while($member = $members->fetch_assoc()) {
                    $member_id = $member['id'];
                    ?>
                    <div class="col-md-3 col-sm-6">
                        <div class="our-team clickable" data-id="<?php echo $member_id; ?>">
                            <div class="pic">
                                <img src="<?php echo htmlspecialchars($member['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($member['full_name']); ?>">
                                <div class="hover-text">
                                    <?php
                                    // Display education in hover
                                    $education = get_education($member_id);
                                    while($edu = $education->fetch_assoc()) {
                                        echo htmlspecialchars($edu['degree']) . ' ' . 
                                             htmlspecialchars($edu['field']) . ', ' . 
                                             htmlspecialchars($edu['institution']) . '<br>';
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="team-content">
                                <h3 class="title"><?php echo htmlspecialchars($member['full_name']); ?></h3>
                                <span class="post"><?php echo htmlspecialchars($member['position']); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                echo '</div>'; // Close row
            }
        }
        ?>
    </div>

    <a href="https://wa.me/+923115373846" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
        <img src="assets1/icons/whatsapp1.png" alt="WhatsApp">
    </a>

    <?php include 'footer.php'; ?>

    <script src="assets/js/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
            // Hide loader
            $('.preloader').fadeOut(100);
            
            // Handle click on team member
            $(".clickable").click(function(){
                let memberId = $(this).data("id");
                window.location.href = "team_profile.php?id=" + memberId;
            });
        });
    </script>
</body>
</html>