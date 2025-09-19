<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Demo username (replace with actual DB logic)
$username = $_SESSION['name'] ?? 'Student';

// Demo exam data
$exams = [
    1 => ['exam_name' => 'Mathematics Final Exam', 'course_name' => 'Mathematics Fundamentals', 'duration_minutes' => 120],
    2 => ['exam_name' => 'Web Development Quiz', 'course_name' => 'Web Development', 'duration_minutes' => 45],
    3 => ['exam_name' => 'Data Science Midterm', 'course_name' => 'Data Science', 'duration_minutes' => 90]
];

// Retrieve stored results
$results = $_SESSION['results'] ?? [];

// Stats
$totalExams = count($exams);
$passed = count(array_filter($results, fn($r) => $r['score'] >= $r['passing_score']));
$failed = count(array_filter($results, fn($r) => $r['score'] < $r['passing_score']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard | Online Exam System</title>
  <style>
    :root {
      --primary: #4a6fdc;
      --success: #27ae60;
      --danger: #e74c3c;
      --warning: #f39c12;
      --gray: #f1f1f1;
      --light: #ffffff;
      --dark: #2c3e50;
    }

    * {
      margin: 0; padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", sans-serif;
    }

    body {
      background-color: var(--gray);
      color: var(--dark);
    }

    .container {
      max-width: 1100px;
      margin: 40px auto;
      padding: 20px;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    .header h1 {
      font-size: 28px;
      color: var(--primary);
    }

    .btn-logout {
      background-color: var(--danger);
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .kpi-container {
      display: flex;
      gap: 20px;
      margin-bottom: 30px;
    }

    .kpi {
      flex: 1;
      background: var(--light);
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      text-align: center;
    }

    .kpi h2 {
      font-size: 32px;
      color: var(--primary);
    }

    .exam-list {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 20px;
    }

    .exam-card {
      background: var(--light);
      padding: 20px;
      border-radius: 10px;
      position: relative;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .exam-card h3 {
      font-size: 20px;
      color: var(--dark);
    }

    .exam-card p {
      font-size: 14px;
      color: #555;
      margin: 5px 0;
    }

    .status {
      position: absolute;
      top: 15px;
      right: 15px;
      font-size: 12px;
      padding: 5px 10px;
      border-radius: 15px;
      color: white;
    }

    .status.passed {
      background-color: var(--success);
    }

    .status.failed {
      background-color: var(--danger);
    }

    .status.pending {
      background-color: var(--warning);
    }

    .btn-start {
      margin-top: 15px;
      background: var(--primary);
      color: white;
      padding: 10px 15px;
      text-align: center;
      border-radius: 6px;
      text-decoration: none;
      transition: 0.3s;
    }

    .btn-start:hover {
      background: #3b5fc7;
    }

    @media (max-width: 768px) {
      .kpi-container {
        flex-direction: column;
      }

      .exam-list {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="header">
      <h1>Hello, <?php echo htmlspecialchars($username); ?> 👋</h1>
      <form method="POST" action="logout.php">
        <button class="btn-logout">Logout</button>
      </form>
    </div>

    <div class="kpi-container">
      <div class="kpi">
        <h2><?php echo $totalExams; ?></h2>
        <p>Total Exams</p>
      </div>
      <div class="kpi">
        <h2><?php echo $passed; ?></h2>
        <p>Passed</p>
      </div>
      <div class="kpi">
        <h2><?php echo $failed; ?></h2>
        <p>Failed</p>
      </div>
    </div>

    <h2 style="margin-bottom: 20px;">Available Exams</h2>
    <div class="exam-list">
      <?php foreach ($exams as $id => $exam): 
          $res = $results[$id] ?? null;
          $statusClass = 'pending';
          $statusText = 'Not Started';

          if ($res) {
            if ($res['score'] >= $res['passing_score']) {
              $statusClass = 'passed';
              $statusText = 'Passed';
            } else {
              $statusClass = 'failed';
              $statusText = 'Failed';
            }
          }
      ?>
        <div class="exam-card">
          <span class="status <?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
          <h3><?php echo htmlspecialchars($exam['exam_name']); ?></h3>
          <p><strong>Course:</strong> <?php echo htmlspecialchars($exam['course_name']); ?></p>
          <p><strong>Duration:</strong> <?php echo $exam['duration_minutes']; ?> minutes</p>
          <a class="btn-start" href="exam-start.php?exam_id=<?php echo $id; ?>">Start Exam</a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

</body>
</html>
