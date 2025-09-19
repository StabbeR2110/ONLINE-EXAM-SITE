<?php
session_start();
require 'db.php'; // your database connection

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Fetch courses for dropdown
$course_query = $conn->query("SELECT id, course_name FROM courses ORDER BY course_name ASC");
$courses = [];
while($row = $course_query->fetch_assoc()) {
    $courses[] = $row;
}

// Handle form submission
if(isset($_POST['add_exam'])) {
    $course_id = $_POST['course_id'];
    $exam_name = trim($_POST['exam_name']);
    $duration = intval($_POST['duration']);
    $total_questions = intval($_POST['total_questions']);

    // Validate course_id exists
    $check_course = $conn->prepare("SELECT id FROM courses WHERE id = ?");
    $check_course->bind_param("i", $course_id);
    $check_course->execute();
    $check_course->store_result();

    if($check_course->num_rows > 0) {
        // Insert exam
        $stmt = $conn->prepare("INSERT INTO exams (course_id, exam_name, duration, total_questions) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isii", $course_id, $exam_name, $duration, $total_questions);

        if($stmt->execute()) {
            $_SESSION['success'] = "Exam added successfully!";
            header("Location: exams.php");
            exit();
        } else {
            $error = "Error adding exam: " . $stmt->error;
        }
    } else {
        $error = "Invalid course selected.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Exam</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* High-end CSS for form */
body { font-family: 'Segoe UI', sans-serif; background: #f5f7ff; }
.container { max-width: 600px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
h2 { text-align: center; margin-bottom: 20px; color: #4a6fdc; }
form label { display: block; margin-bottom: 5px; font-weight: 600; }
form input, form select { width: 100%; padding: 10px; margin-bottom: 20px; border-radius: 8px; border: 1px solid #ccc; font-size: 14px; }
form button { width: 100%; padding: 12px; background: #4a6fdc; color: #fff; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; transition: 0.3s; }
form button:hover { background: #3b5fc7; }
.alert { padding: 10px 15px; margin-bottom: 20px; border-radius: 8px; }
.alert-success { background: #2ecc71; color: #fff; }
.alert-error { background: #e74c3c; color: #fff; }
</style>
</head>
<body>
<div class="container">
<h2>Add New Exam</h2>

<?php if(isset($error)) echo '<div class="alert alert-error">'.$error.'</div>'; ?>
<?php if(isset($_SESSION['success'])) { echo '<div class="alert alert-success">'.$_SESSION['success'].'</div>'; unset($_SESSION['success']); } ?>

<form method="post">
    <label>Course</label>
    <select name="course_id" required>
        <option value="">Select Course</option>
        <?php foreach($courses as $course): ?>
            <option value="<?php echo $course['id']; ?>"><?php echo htmlspecialchars($course['course_name']); ?></option>
        <?php endforeach; ?>
    </select>

    <label>Exam Name</label>
    <input type="text" name="exam_name" required>

    <label>Duration (minutes)</label>
    <input type="number" name="duration" required>

    <label>Total Questions</label>
    <input type="number" name="total_questions" required>

    <button type="submit" name="add_exam"><i class="fas fa-plus"></i> Add Exam</button>
</form>
</div>
</body>
</html>
