<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
redirectIfNotLoggedIn();

$hos_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pat_name = trim($_POST['pat_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $address = trim($_POST['address']);
    $medical_history = trim($_POST['medical_history']);
    $allergies = trim($_POST['allergies']);
    
    // Validate required fields
    if (empty($pat_name) || empty($phone)) {
        $error = "Patient name and phone are required!";
    } else {
        try {
            $sql = "INSERT INTO Patient (pat_name, phone, email, dob, gender, address, medical_history, allergies, hos_id) 
                    VALUES (:pat_name, :phone, :email, :dob, :gender, :address, :medical_history, :allergies, :hos_id)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'pat_name' => $pat_name,
                'phone' => $phone,
                'email' => $email,
                'dob' => $dob,
                'gender' => $gender,
                'address' => $address,
                'medical_history' => $medical_history,
                'allergies' => $allergies,
                'hos_id' => $hos_id
            ]);
            
            $_SESSION['success'] = "Patient added successfully!";
            header("Location: view_patients.php");
            exit();
        } catch (PDOException $e) {
            $error = "Error adding patient: " . $e->getMessage();
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <h1>Add New Patient</h1>
    
    <?php if (isset($error)): ?>
        <div style="background: #fee2e2; color: #dc2626; padding: 0.75rem; border-radius: 4px; margin-bottom: 1rem;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <div class="card">
        <form method="POST" action="">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="pat_name">Patient Name *</label>
                    <input type="text" id="pat_name" name="pat_name" class="form-control" required 
                           value="<?php echo isset($_POST['pat_name']) ? htmlspecialchars($_POST['pat_name']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" class="form-control" required 
                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob" class="form-control"
                           value="<?php echo isset($_POST['dob']) ? $_POST['dob'] : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" class="form-control">
                        <option value="">Select Gender</option>
                        <option value="Male" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" class="form-control" rows="3"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="medical_history">Medical History</label>
                <textarea id="medical_history" name="medical_history" class="form-control" rows="3"><?php echo isset($_POST['medical_history']) ? htmlspecialchars($_POST['medical_history']) : ''; ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="allergies">Allergies</label>
                <textarea id="allergies" name="allergies" class="form-control" rows="2"><?php echo isset($_POST['allergies']) ? htmlspecialchars($_POST['allergies']) : ''; ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Add Patient</button>
            <a href="view_patients.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>