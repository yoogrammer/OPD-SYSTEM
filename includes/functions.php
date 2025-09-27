<?php
// includes/functions.php
function getDashboardStats($pdo, $hos_id) {
    $stats = [];
    
    // Patients count
    $sql = "SELECT COUNT(*) as count FROM Patient WHERE hos_id = :hos_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['hos_id' => $hos_id]);
    $stats['patients'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Doctors count
    $sql = "SELECT COUNT(*) as count FROM Doctor WHERE hos_id = :hos_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['hos_id' => $hos_id]);
    $stats['doctors'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Appointments count
    $sql = "SELECT COUNT(*) as count FROM Appointment a 
            JOIN Doctor d ON a.doc_id = d.doc_id 
            WHERE d.hos_id = :hos_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['hos_id' => $hos_id]);
    $stats['appointments'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Revenue (simplified - 500₹ per appointment)
    $stats['revenue'] = $stats['appointments'] * 500;
    
    return $stats;
}

function sendEmailNotification($to, $subject, $message) {
    // Basic email function - you can enhance with PHPMailer
    $headers = "From: noreply@indianhms.com\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    return mail($to, $subject, $message, $headers);
}

function generateWhatsAppLink($phone, $date, $time) {
    $message = urlencode("Hello! Your appointment is confirmed on {$date} at {$time}. Thank you for choosing Indian HMS.");
    return "https://wa.me/{$phone}?text={$message}";
}
?>