<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
redirectIfNotLoggedIn();

$hos_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: view_doctors.php");
    exit();
}

$doctor_id = $_GET['id'];

// Get doctor details
$sql = "SELECT * FROM Doctor WHERE doc_id = :id AND hos_id = :hos_id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $doctor_id, 'hos_id' => $hos_id]);
$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doctor) {
    header("Location: view_doctors.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $doc_name = trim($_POST['doc_name']);
    $specialization = trim($_POST['specialization']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    
    try {
        $sql = "UPDATE Doctor SET doc_name = :doc_name, specialization = :specialization, 
                phone = :phone, email = :email 
                WHERE doc_id = :id AND hos_id = :hos_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'doc_name' => $doc_name,
            'specialization' => $specialization,
            'phone' => $phone,
            'email' => $email,
            'id' => $doctor_id,
            'hos_id' => $hos_id
        ]);
        
        $_SESSION['success'] = "Doctor updated successfully!";
        header("Location: view_doctors.php");
        exit();
    } catch (PDOException $e) {
        $error = "Error updating doctor: " . $e->getMessage();
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <h1>Edit Doctor</h1>
    
    <?php if (isset($error)): ?>
        <div style="background: #fee2e2; color: #dc2626; padding: 0.75rem; border-radius: 4px; margin-bottom: 1rem;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <div class="card">
        <form method="POST" action="">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="doc_name">Doctor Name *</label>
                    <input type="text" id="doc_name" name="doc_name" class="form-control" required 
                           value="<?php echo htmlspecialchars($doctor['doc_name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="specialization">Specialization *</label>
                    <input type="text" id="specialization" name="specialization" class="form-control" required 
                           value="<?php echo htmlspecialchars($doctor['specialization']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-control"
                           value="<?php echo htmlspecialchars($doctor['phone']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control"
                           value="<?php echo htmlspecialchars($doctor['email']); ?>">
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Doctor</button>
            <a href="view_doctors.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>