<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

redirectIfNotLoggedIn();

$hos_id = $_SESSION['user_id'];
$stats = getDashboardStats($pdo, $hos_id);

// Get recent appointments
$sql = "SELECT a.*, p.pat_name, d.doc_name 
        FROM Appointment a 
        JOIN Patient p ON a.pat_id = p.pat_id 
        JOIN Doctor d ON a.doc_id = d.doc_id 
        WHERE d.hos_id = :hos_id 
        ORDER BY a.created_at DESC 
        LIMIT 5";
$stmt = $pdo->prepare($sql);
$stmt->execute(['hos_id' => $hos_id]);
$recentAppointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <h1>Dashboard</h1>
    <p>Welcome, <?php echo $_SESSION['hospital_name']; ?>!</p>
    
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3><?php echo $stats['patients']; ?></h3>
            <p>Total Patients</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $stats['doctors']; ?></h3>
            <p>Total Doctors</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $stats['appointments']; ?></h3>
            <p>Total Appointments</p>
        </div>
        <div class="stat-card">
            <h3>₹<?php echo number_format($stats['revenue']); ?></h3>
            <p>Total Revenue</p>
        </div>
    </div>
    
    <!-- Recent Appointments -->
    <div class="card">
        <h2>Recent Appointments</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentAppointments as $appointment): ?>
                <tr>
                    <td><?php echo htmlspecialchars($appointment['pat_name']); ?></td>
                    <td><?php echo htmlspecialchars($appointment['doc_name']); ?></td>
                    <td><?php echo date('M j, Y', strtotime($appointment['date'])); ?></td>
                    <td><?php echo date('g:i A', strtotime($appointment['time'])); ?></td>
                    <td>
                        <span style="padding: 0.25rem 0.5rem; border-radius: 4px; 
                            background: <?php echo $appointment['status'] == 'Confirmed' ? '#d1fae5' : 
                                       ($appointment['status'] == 'Pending' ? '#fef3c7' : '#fee2e2'); ?>">
                            <?php echo $appointment['status']; ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>