<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
redirectIfNotLoggedIn();

$hos_id = $_SESSION['user_id'];

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = "WHERE hos_id = :hos_id";
$params = ['hos_id' => $hos_id];

if (!empty($search)) {
    $where .= " AND (doc_name LIKE :search OR specialization LIKE :search OR email LIKE :search)";
    $params['search'] = "%$search%";
}

$sql = "SELECT * FROM Doctor $where ORDER BY doc_name";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Doctor Management</h1>
        <a href="add_doctor.php" class="btn btn-primary">Add New Doctor</a>
    </div>

    <!-- Search Form -->
    <div class="card">
        <form method="GET" style="display: flex; gap: 1rem;">
            <input type="text" name="search" class="form-control" placeholder="Search doctors..." 
                   value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-primary">Search</button>
            <?php if (!empty($search)): ?>
                <a href="view_doctors.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Doctors Table -->
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Specialization</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($doctors as $doctor): ?>
                <tr>
                    <td><?php echo $doctor['doc_id']; ?></td>
                    <td>Dr. <?php echo htmlspecialchars($doctor['doc_name']); ?></td>
                    <td><?php echo htmlspecialchars($doctor['specialization']); ?></td>
                    <td><?php echo htmlspecialchars($doctor['phone']); ?></td>
                    <td><?php echo htmlspecialchars($doctor['email']); ?></td>
                    <td>
                        <a href="edit_doctor.php?id=<?php echo $doctor['doc_id']; ?>" class="btn btn-warning">Edit</a>
                        <a href="../appointments/book_appointment.php?doctor_id=<?php echo $doctor['doc_id']; ?>" 
                           class="btn btn-primary">Book Appointment</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if (empty($doctors)): ?>
            <p style="text-align: center; padding: 2rem; color: #64748b;">No doctors found.</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>