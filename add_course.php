<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_name = $_POST['course_name'];
    $description = $_POST['description'];
    $instructor = $_POST['instructor'];
    $duration = $_POST['duration'];

    $sql = "INSERT INTO courses (course_name, description, instructor, duration) 
            VALUES ('$course_name', '$description', '$instructor', '$duration')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Course Added Successfully!'); window.location='mycourse.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1d2671, #c33764);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 8px 25px rgba(0,0,0,0.3);
            width: 400px;
        }
        input, textarea {
            width: 100%;
            margin: 10px 0;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: #f2f2f2;
        }
        button {
            background: #6a11cb;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #2575fc;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Add New Course</h2>
        <form method="POST">
            <input type="text" name="course_name" placeholder="Course Name" required>
            <textarea name="description" placeholder="Course Description" required></textarea>
            <input type="text" name="instructor" placeholder="Instructor" required>
            <input type="text" name="duration" placeholder="Duration (e.g., 3 weeks)" required>
            <button type="submit">Add Course</button>
        </form>
    </div>
</body>
</html>
