<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
redirectIfNotLoggedIn();

$hos_id = $_SESSION['user_id'];

// Get patients and doctors for dropdowns
$patients = $pdo->query("SELECT * FROM Patient WHERE hos_id = $hos_id ORDER BY pat_name")->fetchAll(PDO::FETCH_ASSOC);
$doctors = $pdo->query("SELECT * FROM Doctor WHERE hos_id = $hos_id ORDER BY doc_name")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pat_id = $_POST['pat_id'];
    $doc_id = $_POST['doc_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    
    try {
        $sql = "INSERT INTO Appointment (pat_id, doc_id, date, time, status) 
                VALUES (:pat_id, :doc_id, :date, :time, 'Pending')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'pat_id' => $pat_id,
            'doc_id' => $doc_id,
            'date' => $date,
            'time' => $time
        ]);
        
        // Get patient details for notification
        $patient = $pdo->query("SELECT * FROM Patient WHERE pat_id = $pat_id")->fetch(PDO::FETCH_ASSOC);
        
        // Send email notification
        $subject = "Appointment Confirmation - Indian HMS";
        $message = "Dear " . $patient['pat_name'] . ",<br><br>
                   Your appointment has been booked successfully.<br>
                   Date: " . date('M j, Y', strtotime($date)) . "<br>
                   Time: " . date('g:i A', strtotime($time)) . "<br><br>
                   Thank you for choosing Indian HMS.";
        
        if (!empty($patient['email'])) {
            sendEmailNotification($patient['email'], $subject, $message);
        }
        
        $_SESSION['success'] = "Appointment booked successfully!";
        header("Location: view_appointments.php");
        exit();
    } catch (PDOException $e) {
        $error = "Error booking appointment: " . $e->getMessage();
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <h1>Book Appointment</h1>
    
    <?php if (isset($error)): ?>
        <div style="background: #fee2e2; color: #dc2626; padding: 0.75rem; border-radius: 4px; margin-bottom: 1rem;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <div class="card">
        <form method="POST" action="">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="pat_id">Select Patient *</label>
                    <select id="pat_id" name="pat_id" class="form-control" required>
                        <option value="">Select Patient</option>
                        <?php foreach ($patients as $patient): ?>
                            <option value="<?php echo $patient['pat_id']; ?>" 
                                    <?php echo (isset($_GET['patient_id']) && $_GET['patient_id'] == $patient['pat_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($patient['pat_name'] . ' - ' . $patient['phone']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="doc_id">Select Doctor *</label>
                    <select id="doc_id" name="doc_id" class="form-control" required>
                        <option value="">Select Doctor</option>
                        <?php foreach ($doctors as $doctor): ?>
                            <option value="<?php echo $doctor['doc_id']; ?>">
                                Dr. <?php echo htmlspecialchars($doctor['doc_name'] . ' - ' . $doctor['specialization']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="date">Appointment Date *</label>
                    <input type="date" id="date" name="date" class="form-control" required 
                           min="<?php echo date('Y-m-d'); ?>">
                </div>
                
                <div class="form-group">
                    <label for="time">Appointment Time *</label>
                    <input type="time" id="time" name="time" class="form-control" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Book Appointment</button>
            <a href="view_appointments.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<script>
// Set minimum date to today
document.getElementById('date').min = new Date().toISOString().split('T')[0];
</script>

<?php include '../includes/footer.php'; ?>