<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
redirectIfNotLoggedIn();

$hos_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: view_appointments.php");
    exit();
}

$appointment_id = $_GET['id'];

// Get appointment details
$sql = "SELECT a.*, p.pat_name, d.doc_name 
        FROM Appointment a 
        JOIN Patient p ON a.pat_id = p.pat_id 
        JOIN Doctor d ON a.doc_id = d.doc_id 
        WHERE a.app_id = :id AND d.hos_id = :hos_id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $appointment_id, 'hos_id' => $hos_id]);
$appointment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$appointment) {
    header("Location: view_appointments.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    
    try {
        $sql = "UPDATE Appointment SET status = :status, date = :date, time = :time 
                WHERE app_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'status' => $status,
            'date' => $date,
            'time' => $time,
            'id' => $appointment_id
        ]);
        
        $_SESSION['success'] = "Appointment updated successfully!";
        header("Location: view_appointments.php");
        exit();
    } catch (PDOException $e) {
        $error = "Error updating appointment: " . $e->getMessage();
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <h1>Update Appointment</h1>
    
    <?php if (isset($error)): ?>
        <div style="background: #fee2e2; color: #dc2626; padding: 0.75rem; border-radius: 4px; margin-bottom: 1rem;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <div class="card">
        <div style="margin-bottom: 1rem;">
            <p><strong>Patient:</strong> <?php echo htmlspecialchars($appointment['pat_name']); ?></p>
            <p><strong>Doctor:</strong> Dr. <?php echo htmlspecialchars($appointment['doc_name']); ?></p>
        </div>
        
        <form method="POST" action="">
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="date">Appointment Date</label>
                    <input type="date" id="date" name="date" class="form-control" 
                           value="<?php echo $appointment['date']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="time">Appointment Time</label>
                    <input type="time" id="time" name="time" class="form-control" 
                           value="<?php echo $appointment['time']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="Pending" <?php echo $appointment['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="Confirmed" <?php echo $appointment['status'] == 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                        <option value="Cancelled" <?php echo $appointment['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Appointment</button>
            <a href="view_appointments.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<script>
document.getElementById('date').min = new Date().toISOString().split('T')[0];
</script>

<?php include '../includes/footer.php'; ?>