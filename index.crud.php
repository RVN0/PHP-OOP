<?php
// ================= DATABASE SUPERCLASS =================
class Database {
    protected $conn;

    public function __construct() {
        $host = "localhost";
        $db = "school_db";
        $user = "root";
        $pass = "";

        try {
            $this->conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("DB Connection failed: " . $e->getMessage());
        }
    }

    // CREATE
    public function create($table, $data) {
        $keys = implode(",", array_keys($data));
        $placeholders = ":" . implode(",:", array_keys($data));
        $stmt = $this->conn->prepare("INSERT INTO $table ($keys) VALUES ($placeholders)");
        return $stmt->execute($data);
    }

    // READ
    public function read($table, $id = null) {
        if ($id) {
            $stmt = $this->conn->prepare("SELECT * FROM $table WHERE id = :id");
            $stmt->execute(['id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $stmt = $this->conn->query("SELECT * FROM $table");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    // UPDATE
    public function update($table, $id, $data) {
        $fields = "";
        foreach ($data as $key => $value) {
            $fields .= "$key = :$key, ";
        }
        $fields = rtrim($fields, ", ");
        $data['id'] = $id;
        $stmt = $this->conn->prepare("UPDATE $table SET $fields WHERE id = :id");
        return $stmt->execute($data);
    }

    // DELETE
    public function delete($table, $id) {
        $stmt = $this->conn->prepare("DELETE FROM $table WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}

// ================= CHILD CLASSES =================
class Student extends Database {
    protected $table = "students";

    public function createStudent($name, $email) {
        return $this->create($this->table, ['name' => $name, 'email' => $email]);
    }

    public function getStudents() {
        return $this->read($this->table);
    }

    public function updateStudent($id, $name, $email) {
        return $this->update($this->table, $id, ['name' => $name, 'email' => $email]);
    }

    public function deleteStudent($id) {
        return $this->delete($this->table, $id);
    }
}

class Attendance extends Database {
    protected $table = "attendance";

    public function addAttendance($student_id, $status) {
        return $this->create($this->table, ['student_id' => $student_id, 'status' => $status]);
    }

    public function getAttendance() {
        return $this->read($this->table);
    }

    public function updateAttendance($id, $status) {
        return $this->update($this->table, $id, ['status' => $status]);
    }

    public function deleteAttendance($id) {
        return $this->delete($this->table, $id);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student & Attendance CRUD</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f4; }
        .container { background: white; padding: 20px; border-radius: 8px; width: 800px; margin: auto; }
        h2 { margin-top: 0; }
        form { margin-bottom: 20px; }
        input, select { padding: 6px; margin: 5px; }
        button { padding: 6px 12px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    </style>
</head>
<body>
<div class="container">
    <h2>Student CRUD</h2>
    <form method="post">
        <input type="text" name="name" placeholder="Student Name" required>
        <input type="email" name="email" placeholder="Student Email" required>
        <button type="submit" name="addStudent">Add Student</button>
    </form>

    <h2>Attendance CRUD</h2>
    <form method="post">
        <input type="number" name="student_id" placeholder="Student ID" required>
        <select name="status">
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
        </select>
        <button type="submit" name="addAttendance">Add Attendance</button>
    </form>

    <?php
    $studentObj = new Student();
    $attendanceObj = new Attendance();

    // Handle Form Submissions
    if (isset($_POST['addStudent'])) {
        $studentObj->createStudent($_POST['name'], $_POST['email']);
    }
    if (isset($_POST['addAttendance'])) {
        $attendanceObj->addAttendance($_POST['student_id'], $_POST['status']);
    }

    // Display Students
    echo "<h3>Students List</h3>";
    $students = $studentObj->getStudents();
    if ($students) {
        echo "<table><tr><th>ID</th><th>Name</th><th>Email</th></tr>";
        foreach ($students as $s) {
            echo "<tr><td>{$s['id']}</td><td>{$s['name']}</td><td>{$s['email']}</td></tr>";
        }
        echo "</table>";
    }

    // Display Attendance
    echo "<h3>Attendance Records</h3>";
    $attendance = $attendanceObj->getAttendance();
    if ($attendance) {
        echo "<table><tr><th>ID</th><th>Student ID</th><th>Status</th></tr>";
        foreach ($attendance as $a) {
            echo "<tr><td>{$a['id']}</td><td>{$a['student_id']}</td><td>{$a['status']}</td></tr>";
        }
        echo "</table>";
    }
    ?>
</div>
</body>
</html>