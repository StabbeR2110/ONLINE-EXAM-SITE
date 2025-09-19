<?php
session_start();

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Database connection
include 'db.php';

// Debug mode - set to false after fixing
$debug_mode = true;

if ($debug_mode) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}

$user_id = $_SESSION['user_id'];

// Try to fetch user courses
$courses = [];
$error = null;

try {
    if (!$conn) {
        throw new Exception("Database connection failed: " . mysqli_connect_error());
    }
    
    $stmt = $conn->prepare("
        SELECT c.*, uc.progress 
        FROM courses c
        JOIN user_courses uc ON c.id = uc.course_id
        WHERE uc.user_id = ?
    ");
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("i", $user_id);
    
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    
    if (!$result) {
        throw new Exception("Get result failed: " . $stmt->error);
    }
    
    while($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
    
    $stmt->close();
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Courses - Online Exam System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <style>
    :root {
        --primary: #4a6fdc;
        --primary-dark: #3b5fc7;
        --secondary: #6a11cb;
        --light: #f5f7ff;
        --dark: #2c3e50;
        --success: #2ecc71;
        --warning: #f39c12;
        --danger: #e74c3c;
        --gray: #ecf0f1;
        --text: #34495e;
        --text-light: #7f8c8d;
    }
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    body {
        background: var(--light);
        color: var(--text);
        min-height: 100vh;
        padding: 20px;
    }
    
    .container {
        max-width: 1200px;
        margin: 0 auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        padding: 25px;
    }
    
    .debug-panel {
        background: #fff4f4;
        border: 1px solid #ffcccc;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
    }
    
    .debug-panel h3 {
        color: var(--danger);
        margin-bottom: 10px;
    }
    
    .debug-info {
        background: #fff;
        padding: 10px;
        border-radius: 5px;
        font-family: monospace;
        white-space: pre-wrap;
        max-height: 200px;
        overflow-y: auto;
    }
    
    header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 35px;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .title {
        font-size: 28px;
        font-weight: 700;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .search {
        position: relative;
        flex: 1;
        max-width: 300px;
    }
    
    .search input {
        width: 100%;
        padding: 10px 14px 10px 40px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        font-size: 15px;
        color: var(--text);
        background: var(--light);
    }
    
    .search .fa-search {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
    }
    
    .courses-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 30px;
    }
    
    .course-card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        padding: 24px;
        display: flex;
        flex-direction: column;
        transition: 0.2s;
        border: 1px solid #eaeaea;
    }
    
    .course-card:hover {
        box-shadow: 0 10px 24px rgba(0,0,0,0.13);
        transform: translateY(-5px);
    }
    
    .course-title {
        font-size: 21px;
        font-weight: 600;
        margin-bottom: 6px;
        color: var(--primary);
    }
    
    .course-instructor {
        font-size: 15px;
        color: var(--text-light);
        margin-bottom: 9px;
    }
    
    .course-description {
        font-size: 15px;
        color: #6b7b93;
        margin-bottom: 18px;
        line-height: 1.5;
        flex-grow: 1;
    }
    
    .course-meta {
        display: flex;
        gap: 20px;
        margin-bottom: 18px;
        font-size: 14px;
        color: var(--primary);
    }
    
    .course-meta i {
        margin-right: 5px;
    }
    
    .progress-bar-bg {
        background: var(--gray);
        border-radius: 5px;
        height: 10px;
        width: 100%;
        margin-bottom: 14px;
    }
    
    .progress-bar-fill {
        background: linear-gradient(90deg, var(--primary), var(--secondary));
        height: 100%;
        border-radius: 5px;
        width: 0%;
        transition: width 1s;
    }
    
    .progress-label {
        font-size: 13px;
        color: var(--text);
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
    }
    
    .actions {
        display: flex;
        gap: 12px;
        margin-top: 15px;
    }
    
    .btn {
        padding: 10px 18px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 15px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-primary {
        background: var(--primary);
        color: #fff;
    }
    
    .btn-primary:hover {
        background: var(--primary-dark);
    }
    
    .btn-outline {
        background: #fff;
        color: var(--primary);
        border: 1px solid var(--primary);
    }
    
    .btn-outline:hover {
        background: var(--primary);
        color: #fff;
    }
    
    .empty-state {
        text-align: center;
        padding: 70px 10px;
        color: var(--text-light);
        grid-column: 1 / -1;
    }
    
    .empty-state i {
        font-size: 60px;
        color: var(--gray);
        margin-bottom: 17px;
    }
    
    .empty-state h3 {
        margin-bottom: 10px;
        font-size: 22px;
    }
    
    /* Responsive Styles */
    @media (max-width: 768px) {
        header {
            flex-direction: column;
            gap: 17px;
            align-items: flex-start;
        }
        
        .search {
            max-width: 100%;
            width: 100%;
        }
        
        .courses-grid {
            grid-template-columns: 1fr;
        }
        
        .container {
            padding: 20px 15px;
        }
    }
    </style>
</head>
<body>
<div class="container">
    <?php if ($debug_mode && $error): ?>
    <div class="debug-panel">
        <h3><i class="fas fa-bug"></i> Debug Information</h3>
        <div class="debug-info">
            <strong>Error:</strong> <?php echo $error; ?>
            
            <strong>Session Data:</strong>
            <?php print_r($_SESSION); ?>
            
            <strong>User ID:</strong> <?php echo $user_id; ?>
        </div>
        <p style="margin-top: 10px; font-size: 14px;">
            This debug panel will disappear when you set $debug_mode = false in the code.
        </p>
    </div>
    <?php endif; ?>
    
    <header>
        <span class="title"><i class="fas fa-graduation-cap"></i> My Courses</span>
        <div class="search">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search courses..." id="search">
        </div>
    </header>
    
    <div class="courses-grid" id="courseCards">
    <?php if(!empty($courses)): ?>
        <?php foreach($courses as $row): ?>
            <div class="course-card">
                <span class="course-title"><?= htmlspecialchars($row['course_name']); ?></span>
                <div class="course-instructor">By <?= htmlspecialchars($row['instructor']); ?></div>
                <div class="course-description"><?= htmlspecialchars($row['description']); ?></div>
                <div class="course-meta">
                    <span><i class="far fa-clock"></i> <?= $row['duration']; ?></span>
                    <span><i class="far fa-file-alt"></i> 12 Lessons</span>
                </div>
                <div class="progress-label">
                    <span>Your progress</span>
                    <span><?= $row['progress']; ?>%</span>
                </div>
                <div class="progress-bar-bg">
                    <div class="progress-bar-fill" style="width:<?= $row['progress']; ?>%;"></div>
                </div>
                <div class="actions">
                    <a href="course-details.php?course_id=<?= $row['id']; ?>" class="btn btn-outline"><i class="fas fa-info-circle"></i> Details</a>
                    <a href="exams.php?course_id=<?= $row['id']; ?>" class="btn btn-primary"><i class="fas fa-play"></i> Continue</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-book-open"></i>
            <h3>No courses enrolled yet</h3>
            <p>Browse our catalog to find courses and start learning.</p>
            <a href="courses.php" class="btn btn-primary"><i class="fas fa-search"></i> Browse Courses</a>
            
            <?php if ($debug_mode): ?>
            <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                <h4>Debug Info:</h4>
                <p>User ID: <?php echo $user_id; ?></p>
                <p>Courses found: <?php echo count($courses); ?></p>
                <p>Error: <?php echo $error ? $error : 'None'; ?></p>
            </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    </div>
</div>

<script>
document.getElementById('search').addEventListener('input', function(){
    const term = this.value.toLowerCase();
    document.querySelectorAll('.course-card').forEach(function(card){
        const title = card.querySelector('.course-title').textContent.toLowerCase();
        const desc = card.querySelector('.course-description').textContent.toLowerCase();
        const instr = card.querySelector('.course-instructor').textContent.toLowerCase();
        card.style.display = (title.includes(term)||desc.includes(term)||instr.includes(term)) ? 'flex':'none';
    });
});
</script>
</body>
</html>