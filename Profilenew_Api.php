<?php
// ERROR REPORTING OFF
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: text/html; charset=UTF-8');
$teacher = [];


if (!empty($_GET['id'])) {
    $user_id = intval($_GET['id']);

    // 1️⃣ API SE SPECIFIC 5 FIELDS LENA
    $api_url = "https://chr.northern.edu.pk/api/getteacherdetail";
    $ch = curl_init();

    $post_data = [
        'username' => 'zoya@biit.edu.pk',
        'password' => 'asdfghjkl;',
        'id' => $user_id
    ];

    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post_data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $api_response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $api_data_available = false;

    if ($api_response !== false && $http_code == 200) {
        $decoded_api_data = json_decode($api_response, true);

        if (
            isset($decoded_api_data['status']) &&
            $decoded_api_data['status'] === "00" &&
            isset($decoded_api_data['data'])
        ) {
            $api_data_available = true;
            $api_teacher_data = $decoded_api_data['data'];

            // SIRF YE 5 FIELDS API SE LO
            $teacher['Name'] = $api_teacher_data['teacher_name'] ?? '';
            $teacher['Email'] = $api_teacher_data['email'] ?? '';
            $teacher['faculty_name'] = $api_teacher_data['faculty'] ?? '';
            $teacher['department_name'] = $api_teacher_data['department'] ?? '';
            $teacher['designation_name'] = $api_teacher_data['designation'] ?? '';
        }
    }

    // 2️⃣ DATABASE SE BAAKI FIELDS LENA
    require_once 'config.php';

    // SIRF AAPKE BATAYE HUYE COLUMNS
    $sql = "SELECT 
        
        ExperienceYears,
        ResearchInterests,
        Publications,
        HonorsAwards,
        SupervisionInfo,
        OfficeHours,
        EducationDetails,
        WorkExperience,
        ResearchAchievements,
        Nationality,
        HECStatus,
        Specialization,
        ProfileImage
    FROM users 
    WHERE id = ?";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
        $db_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($db_data) {
            // SIRF AAPKE COLUMNS WALE FIELDS
            

            $teacher['ExperienceYears'] = $db_data['ExperienceYears'] ?? '';
            $teacher['ResearchInterests'] = $db_data['ResearchInterests'] ?? '';
            $teacher['Publications'] = $db_data['Publications'] ?? '';
            $teacher['HonorsAwards'] = $db_data['HonorsAwards'] ?? '';
            $teacher['SupervisionInfo'] = $db_data['SupervisionInfo'] ?? '';
            $teacher['OfficeHours'] = $db_data['OfficeHours'] ?? '';
            $teacher['EducationDetails'] = $db_data['EducationDetails'] ?? '';
            $teacher['WorkExperience'] = $db_data['WorkExperience'] ?? '';
            $teacher['ResearchAchievements'] = $db_data['ResearchAchievements'] ?? '';
            $teacher['Nationality'] = $db_data['Nationality'] ?? '';
            $teacher['HECStatus'] = $db_data['HECStatus'] ?? '';
            $teacher['Specialization'] = $db_data['Specialization'] ?? '';
            $teacher['ProfileImage'] = $db_data['ProfileImage'] ?? '';
        }
    } catch (PDOException $e) {
        // Silent error
    }

    // 3️⃣ AGAR SAB KUCH EMPTY HAI
    if (empty($teacher)) {
        $teacher = [];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($teacher['Name']) ? htmlspecialchars($teacher['Name']) : 'Profile'; ?> - Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="shortcut icon" href="Favicon.ico" type="image/x-icon">
    <link rel="icon" href="assets/img/about/Whitelogo.webp" sizes="30x30" type="image/webp">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f7fa;
        }

        .content-div {
            max-width: 1200px;
            margin: 20px auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        /* BLUE HEADER */
        .profile-header {
            padding: 40px;
            display: flex;
            align-items: flex-start;
            gap: 40px;
            background: linear-gradient(135deg, #3e4095 0%, #2a2b7a 100%);
            color: white !important;
            position: relative;
        }

        /* FIXED IMAGE SIZE */
        .profile-image {
            width: 200px;
            height: 200px;
            min-width: 200px;
            min-height: 200px;
            max-width: 200px;
            max-height: 200px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center top;

            border: 5px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            display: block;
            background-color: #f0f0f0;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

        }

        /* Image fallback */
        .profile-image[src=""],
        .profile-image:not([src]) {
            background-image: url('assets/img/faculty/default.webp');
        }

        .profile-basic-info {
            flex: 1;
        }

        .profile-basic-info h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: white;
        }

        .position {
            font-size: 1.3rem;
            margin-bottom: 15px;
            font-weight: 500;
            opacity: 0.9;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 15px;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 1rem;
        }

        .contact-item i {
            font-size: 1.2rem;
            min-width: 20px;
            margin-top: 3px;
            opacity: 0.8;
        }

        .contact-item div {
            line-height: 1.4;
            color: white;
        }

        .contact-item a {
            color: white;
            text-decoration: none;
        }

        .contact-item a:hover {
            text-decoration: underline;
        }

        .main-content {
            display: flex;
            padding: 30px;
            gap: 40px;
        }

        .sidebar {
            flex: 0 0 320px;
        }

        .content {
            flex: 1;
        }

        .section {
            margin-bottom: 35px;
        }

        .section h2 {
            color: #3e4095;
            font-size: 1.4rem;
            margin-bottom: 20px;
            padding-bottom: 8px;
            border-bottom: 2px solid #3e4095;
        }

        .info-item {
            display: flex;
            margin-bottom: 18px;
        }

        .info-label {
            font-weight: 600;
            color: #3e4095;
            min-width: 120px;
        }

        .info-content {
            color: #555;
            flex: 1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th {
            background-color: #3e4095;
            color: white;
            padding: 14px 12px;
            text-align: left;
            font-weight: 600;
        }

        table td {
            padding: 14px 12px;
            border-bottom: 1px solid #e0e0e0;
        }

        table tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        table tr:hover {
            background-color: #f0f2ff;
        }

        ol {
            padding-left: 20px;
        }

        ol li {
            margin-bottom: 12px;
            padding-left: 5px;
            line-height: 1.5;
        }

        p {
            margin-bottom: 15px;
            line-height: 1.6;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .main-content {
                flex-direction: column;
                gap: 30px;
            }

            .sidebar {
                flex: none;
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            .profile-header {
                flex-direction: column;
                text-align: center;
                padding: 30px 20px;
                gap: 25px;
            }

            .profile-image {
                width: 180px;
                height: 180px;
                min-width: 180px;
                min-height: 180px;
                max-width: 180px;
                max-height: 180px;
                margin: 0 auto;
            }

            .contact-info {
                align-items: center;
            }

            .content-div {
                margin: 10px;
            }

            .main-content {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .profile-basic-info h1 {
                font-size: 2rem;
            }

            .position {
                font-size: 1.1rem;
            }

            table {
                font-size: 0.9rem;
            }

            table th,
            table td {
                padding: 10px 8px;
            }
        }
    </style>
</head>

<body>
    <div id="div17" class="content-div">
        <!-- BLUE HEADER -->
        <div class="profile-header">
            <?php
            // IMAGE LOGIC - SAFE VERSION
            $image_path = 'assets/img/faculty/default.webp';

            // Priority 1: ProfileImage
            if (!empty($teacher['ProfileImage'])) {
                $image_path = $teacher['ProfileImage'];
            }
            // Priority 3: Generate from name
            elseif (!empty($teacher['Name'])) {
                $image_name = preg_replace('/[^a-zA-Z0-9]/', '', $teacher['Name']);
                $possible_path = 'assets/img/faculty/' . $image_name . '.webp';
                $possible_path_jpg = 'assets/img/faculty/' . $image_name . '.jpg';
                $possible_path_png = 'assets/img/faculty/' . $image_name . '.png';

                if (file_exists($possible_path)) {
                    $image_path = $possible_path;
                } elseif (file_exists($possible_path_jpg)) {
                    $image_path = $possible_path_jpg;
                } elseif (file_exists($possible_path_png)) {
                    $image_path = $possible_path_png;
                }
            }

            // Final check
            if (!file_exists($image_path) && !filter_var($image_path, FILTER_VALIDATE_URL)) {
                $image_path = 'assets/img/faculty/default.webp';
            }
            ?>

            <img src="<?php echo htmlspecialchars($image_path); ?>"
                alt="<?php echo isset($teacher['Name']) ? htmlspecialchars($teacher['Name']) : 'Profile'; ?>"
                class="profile-image"
                onerror="this.style.backgroundImage='url(\'assets/img/faculty/default.webp\')'; this.src='';">

            <div class="profile-basic-info">
                <h1><?php echo isset($teacher['Name']) ? htmlspecialchars($teacher['Name']) : ''; ?></h1>

                <div class="position">
                    <?php
                    $designation = isset($teacher['designation_name']) ? $teacher['designation_name'] : '';
                    $department = isset($teacher['department_name']) ? $teacher['department_name'] : '';
                    $faculty = isset($teacher['faculty_name']) ? $teacher['faculty_name'] : '';

                    $position_parts = [];
                    if (!empty($designation)) $position_parts[] = $designation;
                    if (!empty($department)) $position_parts[] = $department;
                    if (!empty($faculty)) $position_parts[] = $faculty;

                    echo !empty($position_parts) ? htmlspecialchars(implode(' • ', $position_parts)) : 'Faculty Member';
                    ?>
                </div>

                <div class="contact-info">
                    <!-- Email -->
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <?php if (!empty($teacher['Email'])): ?>
                                <?php $gmail_url = "https://mail.google.com/mail/?view=cm&fs=1&to=" . urlencode($teacher['Email']); ?>
                                <a href="<?php echo $gmail_url; ?>" target="_blank">
                                    <?php echo htmlspecialchars($teacher['Email']); ?>
                                </a>

                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Office Hours -->
                    <div class="contact-item">
                        <i class="fas fa-calendar-alt"></i>
                        <div>
                            <?php 
                            if (!empty($teacher['OfficeHours'])) {
                                $hours = htmlspecialchars($teacher['OfficeHours']);
                                $hours_array = array_map('trim', explode(';', $hours));
                                echo implode('<br>', $hours_array);
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-content">
            <!-- Sidebar -->
            <div style="background-color: #f5f7fa !important; width:30%; padding:20px; margin-top: 0px;">
                <div class="sidebar">
                    <div class="section">
                        <h2>Quick Info</h2>

                        <div class="info-item">
                            <div class="info-label">Position:</div>
                            <div class="info-content">
                                <?php echo !empty($teacher['designation_name']) ? htmlspecialchars($teacher['designation_name']) : ''; ?>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Experience:</div>
                            <div class="info-content">
                                <?php echo !empty($teacher['ExperienceYears']) ? htmlspecialchars($teacher['ExperienceYears'])  : ''; ?>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Supervision:</div>
                            <div class="info-content">
                                <?php echo !empty($teacher['SupervisionInfo']) ? htmlspecialchars($teacher['SupervisionInfo']) : ''; ?>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Nationality:</div>
                            <div class="info-content">
                                <?php echo !empty($teacher['Nationality']) ? htmlspecialchars($teacher['Nationality']) : ''; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="content">
                <!-- Education -->
                <div class="section" style="margin-top: 20px !important;">
                    <h2>Education</h2>

                    <?php
                    // EDUCATION DATA PROCESSING
                    $education_rows = [];

                    // Simple parsing - split by semicolon
                    $education_text = '';

                    // Priority 1: EducationDetails
                    if (!empty($teacher['EducationDetails'])) {
                        $education_text = trim($teacher['EducationDetails']);
                    }

                    // If we have education text
                    if (!empty($education_text)) {
                        // Split by semicolon or newline
                        $items = preg_split('/[;\n]/', $education_text);

                        foreach ($items as $item) {
                            $item = trim($item);
                            if (empty($item)) continue;

                            $degree = '';
                            $field = '';
                            $institution = '';

                            // Try to split by dash for institution
                            if (strpos($item, '-') !== false) {
                                $parts = explode('-', $item, 2);
                                $degree_field = trim($parts[0]);
                                $institution = trim($parts[1] ?? '');

                                // Try to split degree and field by space
                                $first_space = strpos($degree_field, ' ');
                                if ($first_space !== false) {
                                    $degree = trim(substr($degree_field, 0, $first_space));
                                    $field = trim(substr($degree_field, $first_space + 1));
                                } else {
                                    // Single word - could be degree or field
                                    $degree = $degree_field;
                                    $field = '';
                                }
                            } else {
                                // No institution specified
                                $first_space = strpos($item, ' ');
                                if ($first_space !== false) {
                                    $degree = trim(substr($item, 0, $first_space));
                                    $field = trim(substr($item, $first_space + 1));
                                } else {
                                    $degree = $item;
                                    $field = '';
                                }
                                $institution = '';
                            }

                            // Clean up
                            $degree = trim($degree);
                            $field = trim($field);
                            $institution = trim($institution);

                            // If degree is empty, skip this item
                            if (empty($degree)) {
                                continue;
                            }

                            // Standardize common degree abbreviations
                            $degree_lower = strtolower($degree);
                            $degree_map = [
                                'ph.d' => 'Ph.D.',
                                'phd' => 'Ph.D.',
                                'm.phil' => 'M.Phil.',
                                'mphil' => 'M.Phil.',
                                'm.s' => 'M.S.',
                                'ms' => 'M.S.',
                                'm.sc' => 'M.Sc.',
                                'msc' => 'M.Sc.',
                                'b.s' => 'B.S.',
                                'bs' => 'B.S.',
                                'b.sc' => 'B.Sc.',
                                'bsc' => 'B.Sc.',
                                'm.a' => 'M.A.',
                                'ma' => 'M.A.',
                                'b.a' => 'B.A.',
                                'ba' => 'B.A.',
                                'b.ed' => 'B.Ed.',
                                'bed' => 'B.Ed.',
                                'm.ed' => 'M.Ed.',
                                'med' => 'M.Ed.'
                            ];

                            foreach ($degree_map as $key => $value) {
                                if (strpos($degree_lower, $key) === 0) {
                                    $degree = $value;
                                    break;
                                }
                            }

                            $education_rows[] = [
                                'degree' => $degree,
                                'field' => !empty($field) ? $field : '—',
                                'institution' => !empty($institution) ? $institution : '—'
                            ];
                        }
                    }
                    ?>

                    <table>
                        <tr>
                            <th>Degree</th>
                            <th>Field</th>
                            <th>Institution</th>
                        </tr>

                        <?php if (!empty($education_rows)): ?>
                            <?php foreach ($education_rows as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['degree']); ?></td>
                                    <td><?php echo htmlspecialchars($row['field']); ?></td>
                                    <td><?php echo htmlspecialchars($row['institution']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" style="text-align: center; padding: 20px; color: #666;">

                                </td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
                <!-- Experience -->
                <div class="section">
                    <h2>Experience</h2>
                    <?php if (!empty($teacher['WorkExperience'])): ?>
                        <?php
                        $experiences = explode(';', $teacher['WorkExperience']);
                        echo '<ul style="list-style-type: none; padding-left: 0; margin-left: 0;">';
                        foreach ($experiences as $exp) {
                            $exp = trim($exp);
                            if (!empty($exp)) {
                                // Format the experience entry
                                $formatted_exp = formatExperience($exp);
                                echo '<li style="margin-bottom: 8px; padding-left: 20px; text-indent: -20px;">';
                                echo '<span style="margin-right: 8px;">•</span>';
                                echo htmlspecialchars($formatted_exp);
                                echo '</li>';
                            }
                        }
                        echo '</ul>';
                        ?>
                    <?php elseif (!empty($teacher['ExperienceYears'])): ?>
                        <p><?php echo htmlspecialchars($teacher['ExperienceYears']); ?> years of teaching and research experience.</p>
                    <?php else: ?>
                        <p>___</p>
                    <?php endif; ?>
                </div>

                <?php
                // function formatExperience($exp)
                // {
                //     // Remove any existing hyphen at the beginning
                //     $exp = preg_replace('/^-\s*/', '', $exp);

                //     // Pattern to match: Position (Organization, Date)
                //     if (preg_match('/^(.+?)\s*\((.+?),\s*(.+?)\)$/', $exp, $matches)) {
                //         $position = trim($matches[1]);
                //         $organization = trim($matches[2]);
                //         $date = trim($matches[3]);

                //         // Fix date format
                //         $date = fixDateFormat($date);

                //         // Add hyphen between position and organization if not already present
                //         if (strpos($position, ' - ') === false) {
                //             return $position . ' - ' . $organization . ' (' . $date . ')';
                //         } else {
                //             return $position . ' (' . $date . ')';
                //         }
                //     }

                //     return $exp;
                // }
                function formatExperience($exp)
                {
                    $exp = preg_replace('/^[•-]\s*/', '', trim($exp));

                    if (preg_match('/\(([^()])\)\s$/', $exp, $dateMatch)) {
                        $date = trim($dateMatch[1]);

                        $beforeDate = preg_replace('/\(([^()])\)\s$/', '', $exp);

                        return trim($beforeDate) . ' (' . $date . ')';
                    }

                    return $exp;
                }

                function fixDateFormat($date)
                {
                    // Convert month abbreviations to full names
                    $months = [
                        'Jan' => 'January',
                        'Feb' => 'February',
                        'Mar' => 'March',
                        'Apr' => 'April',
                        'May' => 'May',
                        'Jun' => 'June',
                        'Jul' => 'July',
                        'Aug' => 'August',
                        'Sep' => 'September',
                        'Oct' => 'October',
                        'Nov' => 'November',
                        'Dec' => 'December'
                    ];

                    // Replace month abbreviations
                    foreach ($months as $short => $full) {
                        $date = preg_replace("/\b$short\b/", $full, $date);
                    }

                    // Fix date formats
                    $date = str_replace('-date', ' - Present', $date);
                    $date = str_replace('to', '-', $date);
                    $date = preg_replace('/(\d{4})\s*-\s*(\d{4})/', '$1 - $2', $date);
                    $date = preg_replace('/(\w+)\s+(\d{4})\s*-\s*(\w+)\s+(\d{4})/', '$1 $2 - $3 $4', $date);

                    return $date;
                }
                ?>
                <!-- Research Interests -->
                <div class="section">
                    <h2>Research Interests</h2>
                    <?php if (!empty($teacher['ResearchInterests'])): ?>
                        <p><?php echo nl2br(htmlspecialchars($teacher['ResearchInterests'])); ?></p>
                    <?php else: ?>
                        <p>___</p>
                    <?php endif; ?>
                </div>

                <!-- Supervision -->
                <div class="section">
                    <h2>Supervision</h2>
                    <?php if (!empty($teacher['SupervisionInfo'])): ?>
                        <p><?php echo nl2br(htmlspecialchars($teacher['SupervisionInfo'])); ?></p>
                    <?php else: ?>
                        <p>___</p>
                    <?php endif; ?>
                </div>

                <!-- Honors & Awards -->
                <div class="section">
                    <h2>Honors & Awards</h2>
                    <?php if (!empty($teacher['HonorsAwards'])): ?>
                        <p><?php echo nl2br(htmlspecialchars($teacher['HonorsAwards'])); ?></p>
                    <?php else: ?>
                        <p>—</p>
                    <?php endif; ?>
                </div>

                <!-- Memberships -->
                <!-- <div class="section"> -->
                <!-- <h2>Memberships</h2>
                    <?php if (!empty($teacher['Memberships'])): ?>
                        <p><?php echo nl2br(htmlspecialchars($teacher['Memberships'])); ?></p>
                    <?php else: ?>
                        <p>___</p>
                    <?php endif; ?> -->
                <!-- </div> -->

                <!-- Publications -->
                <div class="section">
                    <h2>Publications</h2>
                    <?php if (!empty($teacher['Publications'])): ?>
                        <?php
                        // Split by semicolon
                        $publications = explode(';', $teacher['Publications']);
                        // Remove empty entries and trim whitespace
                        $publications = array_filter(array_map('trim', $publications));

                        if (!empty($publications)):
                        ?>
                            <ol>
                                <?php foreach ($publications as $pub): ?>
                                    <li><?php echo htmlspecialchars($pub); ?></li>
                                <?php endforeach; ?>
                            </ol>
                        <?php else: ?>
                            <p>___</p>
                        <?php endif; ?>
                    <?php else: ?>
                        <p>___</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Image fallback
        document.addEventListener('DOMContentLoaded', function() {
            const images = document.querySelectorAll('.profile-image');
            images.forEach(img => {
                img.addEventListener('error', function() {
                    this.style.backgroundImage = "url('assets/img/faculty/default.webp')";
                    this.src = '';
                });

                // Check if image is already broken
                if (img.complete && img.naturalHeight === 0) {
                    img.style.backgroundImage = "url('assets/img/faculty/default.webp')";
                    img.src = '';
                }
            });
        });
    </script>
</body>

</html>