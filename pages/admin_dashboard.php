<?php
// Check if user is admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

// Get system statistics
$stmt = $pdo->prepare('SELECT role, COUNT(*) as count FROM users WHERE role != "admin" GROUP BY role');
$stmt->execute();
$user_stats = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_students = 0;
$total_teachers = 0;

foreach ($user_stats as $stat) {
    if ($stat['role'] === 'student') $total_students = $stat['count'];
    if ($stat['role'] === 'teacher') $total_teachers = $stat['count'];
}

$stmt = $pdo->prepare('SELECT COUNT(*) as count FROM users');
$stmt->execute();
$total_users = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare('SELECT COUNT(*) as count FROM classes');
$stmt->execute();
$total_classes = $stmt->fetch(PDO::FETCH_ASSOC);

// Get recent users
$stmt = $pdo->prepare('SELECT * FROM users ORDER BY created_at DESC LIMIT 10');
$stmt->execute();
$recent_users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="dashboard">
    <h2>Administrator Dashboard</h2>
    
    <!-- System Statistics -->
    <div class="stats-container">
        <div class="stat-card">
            <h3><?php echo $total_users['count']; ?></h3>
            <p>Total Users</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $total_students; ?></h3>
            <p>Students</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $total_teachers; ?></h3>
            <p>Teachers</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $total_classes['count']; ?></h3>
            <p>Classes</p>
        </div>
    </div>

    <!-- Main Features -->
    <div class="features-container">
        <!-- User Management -->
        <div class="feature-section">
            <h3>User Management</h3>
            <div class="button-group">
                <a href="index.php?page=user_management" class="btn btn-primary">View All Users</a>
                <a href="index.php?page=user_management&action=add" class="btn btn-success">Create New User</a>
            </div>
            
            <?php if (!empty($recent_users)): ?>
                <h4>Recent Users</h4>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><span class="role-badge role-<?php echo $user['role']; ?>"><?php echo ucfirst($user['role']); ?></span></td>
                                <td><?php echo $user['is_active'] ? '<span class="status-active">Active</span>' : '<span class="status-inactive">Inactive</span>'; ?></td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <a href="index.php?page=user_management&action=edit&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="index.php?page=user_management&action=delete&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- System Settings and Configuration -->
        <div class="feature-section">
            <h3>System Settings and Configuration</h3>
            <div class="button-group">
                <a href="index.php?page=system_settings" class="btn btn-primary">View Settings</a>
                <a href="index.php?page=system_settings&action=edit" class="btn btn-warning">Edit Settings</a>
            </div>
            <p>Configure system-wide settings including school information, academic calendar, and other preferences.</p>
        </div>

        <!-- System Statistics -->
        <div class="feature-section">
            <h3>View Complete System Statistics</h3>
            <div class="button-group">
                <a href="index.php?page=system_statistics" class="btn btn-primary">Detailed Statistics</a>
                <a href="index.php?page=system_statistics&action=export" class="btn btn-info">Export Report</a>
            </div>
            
            <div class="statistics-grid">
                <div class="stat-box">
                    <h4>User Breakdown</h4>
                    <ul>
                        <li>Students: <strong><?php echo $total_students; ?></strong></li>
                        <li>Teachers: <strong><?php echo $total_teachers; ?></strong></li>
                        <li>Admins: <strong><?php echo ($total_users['count'] - $total_students - $total_teachers); ?></strong></li>
                    </ul>
                </div>
                <div class="stat-box">
                    <h4>Academic Overview</h4>
                    <ul>
                        <li>Total Classes: <strong><?php echo $total_classes['count']; ?></strong></li>
                        <li>System Status: <strong>Active</strong></li>
                        <li>Database: <strong>Connected</strong></li>
                    </ul>
                </div>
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
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin: 20px 0;
}

.stat-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.stat-card h3 {
    font-size: 32px;
    margin: 0;
}

.stat-card p {
    margin: 5px 0 0 0;
    font-size: 14px;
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
    border-bottom: 3px solid #667eea;
    padding-bottom: 10px;
}

.feature-section h4 {
    margin: 20px 0 10px 0;
    color: #555;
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
    font-weight: bold;
}

.data-table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

.data-table tr:hover {
    background-color: #f5f5f5;
}

.role-badge {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.role-student {
    background-color: #e7f3ff;
    color: #0056b3;
}

.role-teacher {
    background-color: #fff3cd;
    color: #856404;
}

.role-admin {
    background-color: #f8d7da;
    color: #721c24;
}

.status-active {
    background-color: #d4edda;
    color: #155724;
    padding: 5px 10px;
    border-radius: 5px;
    font-weight: bold;
}

.status-inactive {
    background-color: #f8d7da;
    color: #721c24;
    padding: 5px 10px;
    border-radius: 5px;
    font-weight: bold;
}

.statistics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.stat-box {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    border-left: 4px solid #667eea;
}

.stat-box h4 {
    margin-top: 0;
}

.stat-box ul {
    list-style: none;
    padding: 0;
}

.stat-box li {
    padding: 8px 0;
    border-bottom: 1px solid #e0e0e0;
}

.stat-box li:last-child {
    border-bottom: none;
}
</style>