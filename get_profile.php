header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';
include_once '../classes/TeamMember.php';

$database = new Database();
$db = $database->getConnection();

$team = new TeamMember($db);

$div_id = isset($_GET['div_id']) ? $_GET['div_id'] : die();

$profile = $team->getCompleteProfile($div_id);

if ($profile != null) {
    http_response_code(200);
    echo json_encode($profile);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "Member not found."));
}