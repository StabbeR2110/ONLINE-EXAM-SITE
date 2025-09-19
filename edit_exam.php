<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

include 'db.php';

// Get exam ID from URL
if(!isset($_GET['exam_id']) || empty($_GET['exam_id'])){
    header("Location: exams.php");
    exit();
}

$exam_id = intval($_GET['exam_id']);

// Fetch exam details
$stmt = $conn->prepare("SELECT * FROM exams WHERE id=?");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$result = $stmt->get_result();
$exam = $result->fetch_assoc();
if(!$exam){
    echo "Exam not found.";
    exit();
}

// Fetch courses for dropdown
$courses = [];
$course_result = $conn->query("SELECT id, course_name FROM course ORDER BY course_name ASC");
if ($course_result->num_rows > 0) {
    while($row = $course_result->fetch_assoc()){
        $courses[] = $row;
    }
}

// Handle form submission
if(isset($_POST['submit'])){
    $course_id = $_POST['course_id'];
    $exam_name = $_POST['exam_name'];
    $duration = $_POST['duration'];
    $total_questions = $_POST['total_questions'];
    $passing_score = $_POST['passing_score'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE exams SET course_id=?, exam_name=?, duration=?, total_questions=?, passing_score=?, status=? WHERE id=?");
    $stmt->bind_param("isiiisi", $course_id, $exam_name, $duration, $total_questions, $passing_score, $status, $exam_id);

    if($stmt->execute()){
        $_SESSION['success'] = "Exam updated successfully!";
        header("Location: exams.php");
        exit();
    } else {
        $error = "Error: ".$stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Exam - Admin Panel</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root{
    --primary:#4a6fdc;
    --primary-dark:#3b5fc7;
    --secondary:#6a11cb;
    --light:#f5f7ff;
    --dark:#2c3e50;
    --success:#2ecc71;
    --danger:#e74c3c;
    --gray:#ecf0f1;
    --text:#34495e;
}
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;}
body{background:var(--light);color:var(--text);min-height:100vh;}
.container{max-width:700px;margin:50px auto;background:white;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.1);}
h1{text-align:center;margin-bottom:25px;color:var(--primary);}
form{display:flex;flex-direction:column;gap:15px;}
label{font-weight:600;}
input, select{padding:10px;border:1px solid var(--gray);border-radius:6px;font-size:14px;}
input:focus, select:focus{outline:none;border-color:var(--primary);}
.btn{padding:10px 20px;background:var(--primary);color:white;border:none;border-radius:6px;cursor:pointer;font-weight:500;transition:all 0.3s;}
.btn:hover{background:var(--primary-dark);}
.alert{padding:10px;border-radius:6px;text-align:center;font-weight:600;}
.alert-success{background:var(--success);color:white;}
.alert-error{background:var(--danger);color:white;}
</style>
</head>
<body>
<div class="container">
    <h1><i class="fas fa-edit"></i> Edit Exam</h1>

    <?php if(isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label>Course</label>
            <select name="course_id" required>
                <option value="">-- Select Course --</option>
                <?php foreach($courses as $course): ?>
                    <option value="<?php echo $course['id']; ?>" <?php if($exam['course_id']==$course['id']) echo 'selected'; ?>><?php echo htmlspecialchars($course['course_name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Exam Name</label>
            <input type="text" name="exam_name" value="<?php echo htmlspecialchars($exam['exam_name']); ?>" required>
        </div>
        <div>
            <label>Duration (Minutes)</label>
            <input type="number" name="duration" value="<?php echo $exam['duration']; ?>" required>
        </div>
        <div>
            <label>Total Questions</label>
            <input type="number" name="total_questions" value="<?php echo $exam['total_questions']; ?>" required>
        </div>
        <div>
            <label>Passing Score (%)</label>
            <input type="number" name="passing_score" value="<?php echo $exam['passing_score']; ?>" required>
        </div>
        <div>
            <label>Status</label>
            <select name="status" required>
                <option value="upcoming" <?php if($exam['status']=='upcoming') echo 'selected'; ?>>Upcoming</option>
                <option value="available" <?php if($exam['status']=='available') echo 'selected'; ?>>Available</option>
                <option value="completed" <?php if($exam['status']=='completed') echo 'selected'; ?>>Completed</option>
            </select>
        </div>
        <button type="submit" name="submit" class="btn"><i class="fas fa-save"></i> Update Exam</button>
    </form>
</div>
</body>
</html>
