<?php
// Check if user is student
if ($_SESSION['role'] !== 'student') {
    header('Location: index.php');
    exit();
}

$student_id = $_SESSION['user_id'];

// Get student's classes
$stmt = $pdo->prepare('SELECT c.* FROM classes c JOIN class_students cs ON c.id = cs.class_id WHERE cs.student_id = ?');
$stmt->execute([$student_id]);
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get student's grades
$stmt = $pdo->prepare('SELECT g.*, c.class_name FROM grades g JOIN classes c ON g.class_id = c.id WHERE g.student_id = ? ORDER BY g.updated_at DESC');
$stmt->execute([$student_id]);
$grades = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate GPA/Performance
$avg_grade = 0;
if (!empty($grades)) {
    $total = array_sum(array_column($grades, 'grade'));
    $avg_grade = round($total / count($grades), 2);
}

// Get attendance records
$stmt = $pdo->prepare('SELECT a.*, c.class_name FROM attendance a JOIN classes c ON a.class_id = c.id WHERE a.student_id = ? ORDER BY a.attendance_date DESC LIMIT 30');
$stmt->execute([$student_id]);
$attendance = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate attendance statistics
$total_present = 0;
$total_absent = 0;
$total_late = 0;

foreach ($attendance as $record) {
    if ($record['status'] === 'present') $total_present++;
    elseif ($record['status'] === 'absent') $total_absent++;
    elseif ($record['status'] === 'late') $total_late++;
}

$attendance_rate = (count($attendance) > 0) ? round(($total_present / count($attendance)) * 100, 1) : 0;
?>

<div class="dashboard">
    <h2>Student Dashboard</h2>
    
    <!-- Statistics -->
    <div class="stats-container">
        <div class="stat-card">
            <h3><?php echo count($classes); ?></h3>
            <p>Classes Enrolled</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $avg_grade; ?></h3>
            <p>Average Grade</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $attendance_rate; ?>%</h3>
            <p>Attendance Rate</p>
        </div>
    </div>

    <!-- Main Features -->
    <div class="features-container">
        <!-- View Grades and Performance -->
        <div class="feature-section">
            <h3>View Your Grades and Academic Performance</h3>
            <div class="button-group">
                <a href="index.php?page=my_grades" class="btn btn-primary">View Detailed Grades</a>
            </div>
            
            <?php if (!empty($grades)): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Subject</th>
                            <th>Score</th>
                            <th>Grade</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($grades, 0, 10) as $grade): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($grade['class_name']); ?></td>
                                <td><?php echo htmlspecialchars($grade['subject']); ?></td>
                                <td><?php echo $grade['score'] . '/' . $grade['max_score']; ?></td>
                                <td><strong><?php echo htmlspecialchars($grade['grade']); ?></strong></td>
                                <td><?php echo date('M d, Y', strtotime($grade['updated_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No grades recorded yet.</p>
            <?php endif; ?>
        </div>

        <!-- Check Attendance Records -->
        <div class="feature-section">
            <h3>Check Your Attendance Records</h3>
            <div class="button-group">
                <a href="index.php?page=my_attendance" class="btn btn-primary">View Full Attendance</a>
            </div>
            
            <div class="attendance-summary">
                <p><strong>Present:</strong> <?php echo $total_present; ?> | <strong>Absent:</strong> <?php echo $total_absent; ?> | <strong>Late:</strong> <?php echo $total_late; ?></p>
            </div>
            
            <?php if (!empty($attendance)): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($attendance, 0, 10) as $record): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($record['class_name']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($record['attendance_date'])); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $record['status']; ?>">
                                        <?php echo ucfirst($record['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($record['remarks'] ?? '-'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No attendance records yet.</p>
            <?php endif; ?>
        </div>

        <!-- Manage Profile Information -->
        <div class="feature-section">
            <h3>Manage Your Profile Information</h3>
            <div class="button-group">
                <a href="index.php?page=profile" class="btn btn-primary">View/Edit Profile</a>
            </div>
        </div>

        <!-- Update Account Settings -->
        <div class="feature-section">
            <h3>Update Your Account Settings</h3>
            <div class="button-group">
                <a href="index.php?page=settings" class="btn btn-primary">Account Settings</a>
                <a href="index.php?page=change_password" class="btn btn-warning">Change Password</a>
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

.attendance-summary {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    margin: 15px 0;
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

.status-badge {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.status-present {
    background-color: #d4edda;
    color: #155724;
}

.status-absent {
    background-color: #f8d7da;
    color: #721c24;
}

.status-late {
    background-color: #fff3cd;
    color: #856404;
}
</style>