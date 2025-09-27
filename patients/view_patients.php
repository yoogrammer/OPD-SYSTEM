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
    $where .= " AND (pat_name LIKE :search OR phone LIKE :search OR email LIKE :search)";
    $params['search'] = "%$search%";
}

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Get total count
$countSql = "SELECT COUNT(*) FROM Patient $where";
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalPatients = $countStmt->fetchColumn();
$totalPages = ceil($totalPatients / $limit);

// Get patients
$sql = "SELECT * FROM Patient $where ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue('limit', $limit, PDO::PARAM_INT);
$stmt->bindValue('offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Patient Management</h1>
        <a href="add_patient.php" class="btn btn-primary">Add New Patient</a>
    </div>

    <!-- Search Form -->
    <div class="card">
        <form method="GET" style="display: flex; gap: 1rem;">
            <input type="text" name="search" class="form-control" placeholder="Search patients..." 
                   value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-primary">Search</button>
            <?php if (!empty($search)): ?>
                <a href="view_patients.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Patients Table -->
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($patients as $patient): ?>
                <tr>
                    <td><?php echo $patient['pat_id']; ?></td>
                    <td><?php echo htmlspecialchars($patient['pat_name']); ?></td>
                    <td><?php echo htmlspecialchars($patient['phone']); ?></td>
                    <td><?php echo htmlspecialchars($patient['email']); ?></td>
                    <td><?php echo $patient['gender']; ?></td>
                    <td>
                        <a href="edit_patient.php?id=<?php echo $patient['pat_id']; ?>" class="btn btn-warning">Edit</a>
                        <a href="../appointments/book_appointment.php?patient_id=<?php echo $patient['pat_id']; ?>" 
                           class="btn btn-primary">Book Appointment</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div style="display: flex; justify-content: center; margin-top: 1rem;">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" 
                   class="btn <?php echo $i == $page ? 'btn-primary' : 'btn-secondary'; ?>" 
                   style="margin: 0 0.25rem;">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>