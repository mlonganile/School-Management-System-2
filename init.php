<?php
require_once 'database.php';

// Create users table
try {
    $sql = "
    CREATE TABLE IF NOT EXISTS users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'teacher', 'student') DEFAULT 'student',
        first_name VARCHAR(100),
        last_name VARCHAR(100),
        phone VARCHAR(20),
        address TEXT,
        city VARCHAR(50),
        state VARCHAR(50),
        postal_code VARCHAR(10),
        date_of_birth DATE,
        gender ENUM('Male', 'Female', 'Other'),
        passport_picture VARCHAR(255),
        region VARCHAR(100),
        district VARCHAR(100),
        profile_picture VARCHAR(255),
        is_active TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    );
    ";
    $pdo->exec($sql);
    echo "Users table created successfully.\n";
} catch (PDOException $e) {
    echo "Error creating users table: " . $e->getMessage() . "\n";
}

// Create classes table
try {
    $sql = "
    CREATE TABLE IF NOT EXISTS classes (
        id INT PRIMARY KEY AUTO_INCREMENT,
        teacher_id INT NOT NULL,
        class_name VARCHAR(100) NOT NULL,
        class_code VARCHAR(20) UNIQUE NOT NULL,
        description TEXT,
        max_students INT DEFAULT 50,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE
    );
    ";
    $pdo->exec($sql);
    echo "Classes table created successfully.\n";
} catch (PDOException $e) {
    echo "Error creating classes table: " . $e->getMessage() . "\n";
}

// Create class_students table
try {
    $sql = "
    CREATE TABLE IF NOT EXISTS class_students (
        id INT PRIMARY KEY AUTO_INCREMENT,
        class_id INT NOT NULL,
        student_id INT NOT NULL,
        enrolled_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY unique_class_student (class_id, student_id)
    );
    ";
    $pdo->exec($sql);
    echo "Class students table created successfully.\n";
} catch (PDOException $e) {
    echo "Error creating class_students table: " . $e->getMessage() . "\n";
}

// Create grades table
try {
    $sql = "
    CREATE TABLE IF NOT EXISTS grades (
        id INT PRIMARY KEY AUTO_INCREMENT,
        student_id INT NOT NULL,
        class_id INT NOT NULL,
        subject VARCHAR(100),
        grade DECIMAL(5, 2),
        score INT,
        max_score INT,
        graded_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
    );
    ";
    $pdo->exec($sql);
    echo "Grades table created successfully.\n";
} catch (PDOException $e) {
    echo "Error creating grades table: " . $e->getMessage() . "\n";
}

// Create attendance table
try {
    $sql = "
    CREATE TABLE IF NOT EXISTS attendance (
        id INT PRIMARY KEY AUTO_INCREMENT,
        student_id INT NOT NULL,
        class_id INT NOT NULL,
        attendance_date DATE NOT NULL,
        status ENUM('present', 'absent', 'late') DEFAULT 'present',
        remarks TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
        UNIQUE KEY unique_attendance (student_id, class_id, attendance_date)
    );
    ";
    $pdo->exec($sql);
    echo "Attendance table created successfully.\n";
} catch (PDOException $e) {
    echo "Error creating attendance table: " . $e->getMessage() . "\n";
}

// Create system_settings table
try {
    $sql = "
    CREATE TABLE IF NOT EXISTS system_settings (
        id INT PRIMARY KEY AUTO_INCREMENT,
        setting_key VARCHAR(100) UNIQUE NOT NULL,
        setting_value TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    );
    ";
    $pdo->exec($sql);
    echo "System settings table created successfully.\n";
} catch (PDOException $e) {
    echo "Error creating system_settings table: " . $e->getMessage() . "\n";
}

echo "Database initialization complete.\n";
?>