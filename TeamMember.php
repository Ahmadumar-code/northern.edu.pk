<?php
class TeamMember {
    private $conn;
    private $table = "team_members";

    public $id;
    public $div_id;
    public $full_name;
    public $pronouns;
    public $position;
    public $department;
    public $faculty;
    public $profile_image;
    public $email;
    public $phone;
    public $office_location;
    public $bio;
    public $office_hours;
    public $nationality;
    public $marital_status;
    public $religion;
    public $date_of_birth;
    public $address;
    public $is_active;
    public $display_order;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all team members
    public function getAll($department = null, $is_active = 1) {
        $query = "SELECT * FROM " . $this->table . " WHERE is_active = :is_active";
        
        if ($department) {
            $query .= " AND department = :department";
        }
        
        $query .= " ORDER BY display_order ASC, full_name ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":is_active", $is_active);
        
        if ($department) {
            $stmt->bindParam(":department", $department);
        }
        
        $stmt->execute();
        return $stmt;
    }

    // Get single member by div_id
    public function getByDivId($div_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE div_id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $div_id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->id = $row['id'];
            $this->div_id = $row['div_id'];
            $this->full_name = $row['full_name'];
            $this->pronouns = $row['pronouns'];
            $this->position = $row['position'];
            $this->department = $row['department'];
            $this->faculty = $row['faculty'];
            $this->profile_image = $row['profile_image'];
            $this->email = $row['email'];
            $this->phone = $row['phone'];
            $this->office_location = $row['office_location'];
            $this->bio = $row['bio'];
            $this->office_hours = $row['office_hours'];
            $this->nationality = $row['nationality'];
            $this->marital_status = $row['marital_status'];
            $this->religion = $row['religion'];
            $this->date_of_birth = $row['date_of_birth'];
            $this->address = $row['address'];
            $this->is_active = $row['is_active'];
            $this->display_order = $row['display_order'];
            return true;
        }
        return false;
    }

    // Create new member
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  SET div_id=:div_id, full_name=:full_name, pronouns=:pronouns, 
                      position=:position, department=:department, faculty=:faculty,
                      profile_image=:profile_image, email=:email, phone=:phone,
                      office_location=:office_location, bio=:bio, office_hours=:office_hours,
                      nationality=:nationality, marital_status=:marital_status, 
                      religion=:religion, date_of_birth=:date_of_birth, address=:address,
                      is_active=:is_active, display_order=:display_order";

        $stmt = $this->conn->prepare($query);

        $this->div_id = htmlspecialchars(strip_tags($this->div_id));
        $this->full_name = htmlspecialchars(strip_tags($this->full_name));
        $this->position = htmlspecialchars(strip_tags($this->position));

        $stmt->bindParam(":div_id", $this->div_id);
        $stmt->bindParam(":full_name", $this->full_name);
        $stmt->bindParam(":pronouns", $this->pronouns);
        $stmt->bindParam(":position", $this->position);
        $stmt->bindParam(":department", $this->department);
        $stmt->bindParam(":faculty", $this->faculty);
        $stmt->bindParam(":profile_image", $this->profile_image);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":office_location", $this->office_location);
        $stmt->bindParam(":bio", $this->bio);
        $stmt->bindParam(":office_hours", $this->office_hours);
        $stmt->bindParam(":nationality", $this->nationality);
        $stmt->bindParam(":marital_status", $this->marital_status);
        $stmt->bindParam(":religion", $this->religion);
        $stmt->bindParam(":date_of_birth", $this->date_of_birth);
        $stmt->bindParam(":address", $this->address);
        $stmt->bindParam(":is_active", $this->is_active);
        $stmt->bindParam(":display_order", $this->display_order);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    // Update member
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET full_name=:full_name, pronouns=:pronouns, position=:position,
                      department=:department, faculty=:faculty, profile_image=:profile_image,
                      email=:email, phone=:phone, office_location=:office_location,
                      bio=:bio, office_hours=:office_hours, nationality=:nationality,
                      marital_status=:marital_status, religion=:religion,
                      date_of_birth=:date_of_birth, address=:address,
                      is_active=:is_active, display_order=:display_order
                  WHERE div_id=:div_id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":div_id", $this->div_id);
        $stmt->bindParam(":full_name", $this->full_name);
        $stmt->bindParam(":pronouns", $this->pronouns);
        $stmt->bindParam(":position", $this->position);
        $stmt->bindParam(":department", $this->department);
        $stmt->bindParam(":faculty", $this->faculty);
        $stmt->bindParam(":profile_image", $this->profile_image);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":office_location", $this->office_location);
        $stmt->bindParam(":bio", $this->bio);
        $stmt->bindParam(":office_hours", $this->office_hours);
        $stmt->bindParam(":nationality", $this->nationality);
        $stmt->bindParam(":marital_status", $this->marital_status);
        $stmt->bindParam(":religion", $this->religion);
        $stmt->bindParam(":date_of_birth", $this->date_of_birth);
        $stmt->bindParam(":address", $this->address);
        $stmt->bindParam(":is_active", $this->is_active);
        $stmt->bindParam(":display_order", $this->display_order);

        return $stmt->execute();
    }

    // Delete member
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE div_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->div_id);
        return $stmt->execute();
    }

    // Get complete profile with all related data
    public function getCompleteProfile($div_id) {
        if (!$this->getByDivId($div_id)) {
            return null;
        }

        $profile = [
            'basic_info' => [
                'id' => $this->id,
                'div_id' => $this->div_id,
                'full_name' => $this->full_name,
                'pronouns' => $this->pronouns,
                'position' => $this->position,
                'department' => $this->department,
                'faculty' => $this->faculty,
                'profile_image' => $this->profile_image,
                'email' => $this->email,
                'phone' => $this->phone,
                'office_location' => $this->office_location,
                'bio' => $this->bio,
                'office_hours' => $this->office_hours,
                'nationality' => $this->nationality,
                'marital_status' => $this->marital_status,
                'religion' => $this->religion,
                'date_of_birth' => $this->date_of_birth,
                'address' => $this->address
            ],
            'education' => $this->getEducation($this->id),
            'experience' => $this->getExperience($this->id),
            'keywords' => $this->getKeywords($this->id),
            'publications' => $this->getPublications($this->id),
            'supervision' => $this->getSupervision($this->id),
            'awards' => $this->getAwards($this->id),
            'social_links' => $this->getSocialLinks($this->id),
            'teaching_interests' => $this->getTeachingInterests($this->id),
            'research_interests' => $this->getResearchInterests($this->id),
            'languages' => $this->getLanguages($this->id),
            'skills' => $this->getSkills($this->id),
            'seminars' => $this->getSeminars($this->id),
            'memberships' => $this->getMemberships($this->id)
        ];

        return $profile;
    }

    private function getEducation($member_id) {
        $query = "SELECT * FROM education WHERE member_id = ? ORDER BY year DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $member_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getExperience($member_id) {
        $query = "SELECT * FROM work_experience WHERE member_id = ? ORDER BY start_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $member_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getKeywords($member_id) {
        $query = "SELECT keyword FROM research_keywords WHERE member_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $member_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    private function getPublications($member_id) {
        $query = "SELECT * FROM publications WHERE member_id = ? ORDER BY year DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $member_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getSupervision($member_id) {
        $query = "SELECT * FROM research_supervision WHERE member_id = ? ORDER BY completion_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $member_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getAwards($member_id) {
        $query = "SELECT * FROM awards_honors WHERE member_id = ? ORDER BY year DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $member_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getSocialLinks($member_id) {
        $query = "SELECT * FROM social_links WHERE member_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $member_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getTeachingInterests($member_id) {
        $query = "SELECT * FROM teaching_interests WHERE member_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $member_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getResearchInterests($member_id) {
        $query = "SELECT interest FROM research_interests WHERE member_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $member_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    private function getLanguages($member_id) {
        $query = "SELECT * FROM languages WHERE member_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $member_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getSkills($member_id) {
        $query = "SELECT * FROM technical_skills WHERE member_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $member_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getSeminars($member_id) {
        $query = "SELECT * FROM seminars_workshops WHERE member_id = ? ORDER BY year DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $member_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getMemberships($member_id) {
        $query = "SELECT * FROM memberships WHERE member_id = ? ORDER BY start_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $member_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
