<?php
// Check if user is teacher
if ($_SESSION['role'] !== 'teacher') {
    header('Location: index.php');
    exit();
}

$teacher_id = $_SESSION['user_id'];

// Get teacher's classes
$stmt = $pdo->prepare('SELECT * FROM classes WHERE teacher_id = ?');
$stmt->execute([$teacher_id]);
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get statistics
$stmt = $pdo->prepare('SELECT COUNT(*) as total_classes FROM classes WHERE teacher_id = ?');
$stmt->execute([$teacher_id]);
$class_stats = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare('SELECT COUNT(DISTINCT cs.student_id) as total_students FROM class_students cs JOIN classes c ON cs.class_id = c.id WHERE c.teacher_id = ?');
$stmt->execute([$teacher_id]);
$student_stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Get recent grades submitted
$stmt = $pdo->prepare('SELECT g.*, u.first_name, u.last_name, c.class_name FROM grades g JOIN users u ON g.student_id = u.id JOIN classes c ON g.class_id = c.id WHERE c.teacher_id = ? ORDER BY g.updated_at DESC LIMIT 5');
$stmt->execute([$teacher_id]);
$recent_grades = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="dashboard">
    <h2>Teacher Dashboard</h2>
    
    <!-- Statistics -->
    <div class="stats-container">
        <div class="stat-card">
            <h3><?php echo $class_stats['total_classes']; ?></h3>
            <p>Total Classes</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $student_stats['total_students']; ?></h3>
            <p>Students Enrolled</p>
        </div>
    </div>

    <!-- Main Features -->
    <div class="features-container">
        <!-- Manage Classes and Students -->
        <div class="feature-section">
            <h3>Manage Your Classes and Students</h3>
            <div class="button-group">
                <a href="index.php?page=manage_classes" class="btn btn-primary">View Classes</a>
                <a href="index.php?page=manage_classes&action=add" class="btn btn-success">Add New Class</a>
            </div>
            
            <?php if (!empty($classes)): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Class Name</th>
                            <th>Class Code</th>
                            <th>Students</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($classes as $class): ?>
                            <?php
                            $stmt = $pdo->prepare('SELECT COUNT(*) as count FROM class_students WHERE class_id = ?');
                            $stmt->execute([$class['id']]);
                            $student_count = $stmt->fetch(PDO::FETCH_ASSOC);
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($class['class_name']); ?></td>
                                <td><?php echo htmlspecialchars($class['class_code']); ?></td>
                                <td><?php echo $student_count['count']; ?></td>
                                <td>
                                    <a href="index.php?page=manage_classes&action=view&id=<?php echo $class['id']; ?>" class="btn btn-sm btn-info">View</a>
                                    <a href="index.php?page=manage_classes&action=edit&id=<?php echo $class['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No classes yet. <a href="index.php?page=manage_classes&action=add">Create your first class</a></p>
            <?php endif; ?>
        </div>

        <!-- Record and Manage Grades -->
        <div class="feature-section">
            <h3>Record and Manage Student Grades</h3>
            <div class="button-group">
                <a href="index.php?page=manage_grades" class="btn btn-primary">View All Grades</a>
                <a href="index.php?page=manage_grades&action=add" class="btn btn-success">Record New Grade</a>
            </div>
            
            <?php if (!empty($recent_grades)): ?>
                <h4>Recent Grades Recorded</h4>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Class</th>
                            <th>Subject</th>
                            <th>Score</th>
                            <th>Grade</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_grades as $grade): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($grade['first_name'] . ' ' . $grade['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($grade['class_name']); ?></td>
                                <td><?php echo htmlspecialchars($grade['subject']); ?></td>
                                <td><?php echo $grade['score'] . '/' . $grade['max_score']; ?></td>
                                <td><?php echo htmlspecialchars($grade['grade']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($grade['updated_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No grades recorded yet.</p>
            <?php endif; ?>
        </div>

        <!-- View Personal Profile -->
        <div class="feature-section">
            <h3>View Your Personal Profile</h3>
            <div class="button-group">
                <a href="index.php?page=profile" class="btn btn-primary">Edit Profile</a>
            </div>
        </div>

        <!-- Access System Settings -->
        <div class="feature-section">
            <h3>Access System Settings</h3>
            <div class="button-group">
                <a href="index.php?page=settings" class="btn btn-primary">System Settings</a>
            </div>
        </div>
    </div>
</div>

<style>
.dashboard {
    padding: 20px;
}

.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin: 20px 0;
}

.stat-card {
    background: #f0f0f0;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.stat-card h3 {
    font-size: 32px;
    color: #333;
    margin: 0;
}

.stat-card p {
    color: #666;
    margin: 5px 0 0 0;
}

.features-container {
    display: grid;
    gap: 30px;
    margin-top: 30px;
}

.feature-section {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.feature-section h3 {
    margin-top: 0;
    color: #333;
    border-bottom: 2px solid #007bff;
    padding-bottom: 10px;
}

.button-group {
    margin: 15px 0;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn-sm {
    padding: 5px 10px;
    font-size: 12px;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.data-table th {
    background-color: #f8f9fa;
    padding: 12px;
    text-align: left;
    border-bottom: 2px solid #ddd;
}

.data-table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

.data-table tr:hover {
    background-color: #f5f5f5;
}
</style>