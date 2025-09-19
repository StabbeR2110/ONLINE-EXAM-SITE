<?php
session_start();
include "db.php";

// Check admin login
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}

// Handle delete
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM exams WHERE id=?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_manage_exams.php");
    exit();
}

// Handle add/edit
$error = "";
if(isset($_POST['save_exam'])){
    $exam_name = $_POST['exam_name'];
    $course_id = $_POST['course_id'];
    $duration = intval($_POST['duration']);
    $total_questions = intval($_POST['total_questions']);
    $status = $_POST['status'];

    if(isset($_POST['exam_id']) && !empty($_POST['exam_id'])){
        // Edit existing
        $exam_id = intval($_POST['exam_id']);
        $stmt = $conn->prepare("UPDATE exams SET exam_name=?, course_id=?, duration=?, total_questions=?, status=? WHERE id=?");
        $stmt->bind_param("siiisi", $exam_name, $course_id, $duration, $total_questions, $status, $exam_id);
        $stmt->execute();
        $stmt->close();
    } else {
        // Add new
        $stmt = $conn->prepare("INSERT INTO exams (exam_name, course_id, duration, total_questions, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("siiis", $exam_name, $course_id, $duration, $total_questions, $status);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: admin_manage_exams.php");
    exit();
}

// Fetch exams with course name
$query = "SELECT e.*, c.course_name FROM exams e JOIN courses c ON e.course_id = c.id ORDER BY e.created_at DESC";
$exams = $conn->query($query);

// Fetch courses for dropdown
$course_query = $conn->query("SELECT id, course_name FROM courses");
$courses = [];
while($c = $course_query->fetch_assoc()) $courses[] = $c;

// For edit
$edit_exam = null;
if(isset($_GET['edit_id'])){
    $edit_id = intval($_GET['edit_id']);
    $stmt = $conn->prepare("SELECT * FROM exams WHERE id=?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_exam = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Exams - Admin</title>
<style>
body { font-family:'Segoe UI',sans-serif; background:#f0f4ff; margin:0; padding:0;}
.container { max-width:1200px; margin:50px auto; background:white; padding:30px; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,0.1);}
h1 { text-align:center; color:#4a6fdc; margin-bottom:30px;}
table { width:100%; border-collapse:collapse; transform: perspective(800px) rotateX(0deg); transition:0.5s;}
table th, table td { padding:12px; border:1px solid #ddd; text-align:center;}
table th { background:#4a6fdc; color:white;}
table tr:hover { background:#e8f0fe; transform: scale(1.02); box-shadow:0 5px 15px rgba(0,0,0,0.1);}
form { margin-bottom:30px; display:flex; gap:15px; flex-wrap:wrap; justify-content:center; align-items:flex-end;}
form input, form select { padding:10px; font-size:14px; border-radius:6px; border:1px solid #ccc;}
form button { padding:10px 20px; background:#4a6fdc; color:white; border:none; border-radius:6px; cursor:pointer; transition:0.3s;}
form button:hover { background:#3b5fc7;}
a.btn-delete { padding:6px 12px; background:#e74c3c; color:white; border-radius:6px; text-decoration:none;}
a.btn-delete:hover { background:#c0392b;}
a.btn-edit { padding:6px 12px; background:#27ae60; color:white; border-radius:6px; text-decoration:none;}
a.btn-edit:hover { background:#1e8449;}
.status-upcoming { color:#f39c12; font-weight:bold;}
.status-available { color:#27ae60; font-weight:bold;}
.status-completed { color:#e74c3c; font-weight:bold;}
.error { color:#e74c3c; font-weight:600;}
</style>
</head>
<body>
<div class="container">
<h1>Manage Exams</h1>

<?php if($error) echo "<div class='error'>$error</div>"; ?>

<form method="POST">
    <input type="hidden" name="exam_id" value="<?php echo $edit_exam['id'] ?? ''; ?>">
    <input type="text" name="exam_name" placeholder="Exam Name" value="<?php echo $edit_exam['exam_name'] ?? ''; ?>" required>
    <select name="course_id" required>
        <option value="">Select Course</option>
        <?php foreach($courses as $c): ?>
            <option value="<?php echo $c['id']; ?>" <?php if(isset($edit_exam) && $edit_exam['course_id']==$c['id']) echo "selected"; ?>><?php echo $c['course_name']; ?></option>
        <?php endforeach; ?>
    </select>
    <input type="number" name="duration" placeholder="Duration (minutes)" value="<?php echo $edit_exam['duration'] ?? ''; ?>" required>
    <input type="number" name="total_questions" placeholder="Total Questions" value="<?php echo $edit_exam['total_questions'] ?? ''; ?>" required>
    <select name="status" required>
        <option value="upcoming" <?php if(isset($edit_exam) && $edit_exam['status']=='upcoming') echo "selected"; ?>>Upcoming</option>
        <option value="available" <?php if(isset($edit_exam) && $edit_exam['status']=='available') echo "selected"; ?>>Available</option>
        <option value="completed" <?php if(isset($edit_exam) && $edit_exam['status']=='completed') echo "selected"; ?>>Completed</option>
    </select>
    <button type="submit" name="save_exam"><?php echo $edit_exam ? 'Update Exam' : 'Add Exam'; ?></button>
    <?php if($edit_exam): ?><a href="admin_manage_exams.php" style="padding:10px 20px;background:#aaa;color:white;border-radius:6px;text-decoration:none;">Cancel</a><?php endif; ?>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Exam Name</th>
        <th>Course Name</th>
        <th>Duration (mins)</th>
        <th>Total Questions</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    <?php if($exams->num_rows>0): ?>
        <?php while($row = $exams->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['exam_name']); ?></td>
                <td><?php echo htmlspecialchars($row['course_name']); ?></td>
                <td><?php echo $row['duration']; ?></td>
                <td><?php echo $row['total_questions']; ?></td>
                <td class="status-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></td>
                <td>
                    <a href="admin_manage_exams.php?edit_id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                    <a href="admin_manage_exams.php?delete_id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Delete this exam?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="7">No exams found.</td></tr>
    <?php endif; ?>
</table>
</div>
</body>
</html>
