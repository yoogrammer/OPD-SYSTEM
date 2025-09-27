<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
redirectIfNotLoggedIn();

$hos_id = $_SESSION['user_id'];

// Search and filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

$where = "WHERE d.hos_id = :hos_id";
$params = ['hos_id' => $hos_id];

if (!empty($search)) {
    $where .= " AND (p.pat_name LIKE :search OR d.doc_name LIKE :search)";
    $params['search'] = "%$search%";
}

if (!empty($status)) {
    $where .= " AND a.status = :status";
    $params['status'] = $status;
}

$sql = "SELECT a.*, p.pat_name, p.phone as patient_phone, d.doc_name, d.specialization 
        FROM Appointment a 
        JOIN Patient p ON a.pat_id = p.pat_id 
        JOIN Doctor d ON a.doc_id = d.doc_id 
        $where 
        ORDER BY a.date DESC, a.time DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <h1>Appointment Management</h1>
    
    <!-- Search and Filter -->
    <div class="card">
        <form method="GET" style="display: grid; grid-template-columns: 2fr 1fr auto auto; gap: 1rem;">
            <input type="text" name="search" class="form-control" placeholder="Search patients or doctors..." 
                   value="<?php echo htmlspecialchars($search); ?>">
            
            <select name="status" class="form-control">
                <option value="">All Status</option>
                <option value="Pending" <?php echo $status == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="Confirmed" <?php echo $status == 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                <option value="Cancelled" <?php echo $status == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
            </select>
            
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="view_appointments.php" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <!-- Appointments Table -->
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $appointment): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($appointment['pat_name']); ?></strong><br>
                        <small><?php echo htmlspecialchars($appointment['patient_phone']); ?></small>
                    </td>
                    <td>
                        Dr. <?php echo htmlspecialchars($appointment['doc_name']); ?><br>
                        <small><?php echo htmlspecialchars($appointment['specialization']); ?></small>
                    </td>
                    <td><?php echo date('M j, Y', strtotime($appointment['date'])); ?></td>
                    <td><?php echo date('g:i A', strtotime($appointment['time'])); ?></td>
                    <td>
                        <span style="padding: 0.25rem 0.5rem; border-radius: 4px; 
                            background: <?php echo $appointment['status'] == 'Confirmed' ? '#d1fae5' : 
                                       ($appointment['status'] == 'Pending' ? '#fef3c7' : '#fee2e2'); ?>">
                            <?php echo $appointment['status']; ?>
                        </span>
                    </td>
                    <td>
                        <a href="update_appointment.php?id=<?php echo $appointment['app_id']; ?>" 
                           class="btn btn-warning">Update</a>
                        <a href="<?php echo generateWhatsAppLink($appointment['patient_phone'], $appointment['date'], $appointment['time']); ?>" 
                           target="_blank" class="btn btn-success">WhatsApp</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if (empty($appointments)): ?>
            <p style="text-align: center; padding: 2rem; color: #64748b;">No appointments found.</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>