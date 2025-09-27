-- opd.sql
CREATE DATABASE IF NOT EXISTS opd_management;
USE opd_management;

-- Hospital table
CREATE TABLE Hospital (
    hos_id INT AUTO_INCREMENT PRIMARY KEY,
    hos_name VARCHAR(255) NOT NULL,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Doctor table
CREATE TABLE Doctor (
    doc_id INT AUTO_INCREMENT PRIMARY KEY,
    doc_name VARCHAR(255) NOT NULL,
    specialization VARCHAR(255) NOT NULL,
    phone VARCHAR(15),
    email VARCHAR(255),
    hos_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (hos_id) REFERENCES Hospital(hos_id) ON DELETE CASCADE
);

-- Patient table
CREATE TABLE Patient (
    pat_id INT AUTO_INCREMENT PRIMARY KEY,
    pat_name VARCHAR(255) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(255),
    dob DATE,
    gender ENUM('Male', 'Female', 'Other'),
    address TEXT,
    medical_history TEXT,
    allergies TEXT,
    hos_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (hos_id) REFERENCES Hospital(hos_id) ON DELETE CASCADE
);

-- Appointment table
CREATE TABLE Appointment (
    app_id INT AUTO_INCREMENT PRIMARY KEY,
    doc_id INT,
    pat_id INT,
    date DATE NOT NULL,
    time TIME NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (doc_id) REFERENCES Doctor(doc_id) ON DELETE CASCADE,
    FOREIGN KEY (pat_id) REFERENCES Patient(pat_id) ON DELETE CASCADE
);

-- Insert default hospital and admin
INSERT INTO Hospital (hos_name, username, password) VALUES 
('Indian HMS', 'admin@indianhms.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password: admin123

-- Sample data
INSERT INTO Doctor (doc_name, specialization, phone, email, hos_id) VALUES
('Dr. Sharma', 'Cardiology', '9876543210', 'dr.sharma@hospital.com', 1),
('Dr. Patel', 'Dermatology', '9876543211', 'dr.patel@hospital.com', 1);

INSERT INTO Patient (pat_name, phone, email, dob, gender, address, medical_history, allergies, hos_id) VALUES
('Rahul Kumar', '9876543212', 'rahul@email.com', '1990-05-15', 'Male', 'Delhi, India', 'Diabetes', 'None', 1),
('Priya Singh', '9876543213', 'priya@email.com', '1985-08-20', 'Female', 'Mumbai, India', 'Hypertension', 'Penicillin', 1);

INSERT INTO Appointment (doc_id, pat_id, date, time, status) VALUES
(1, 1, '2024-01-15', '10:00:00', 'Confirmed'),
(2, 2, '2024-01-16', '11:00:00', 'Pending');