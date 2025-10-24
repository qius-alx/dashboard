CREATE DATABASE IF NOT EXISTS hospital_db;
USE hospital_db;

CREATE TABLE IF NOT EXISTS pacientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id VARCHAR(255) NOT NULL,
    age INT,
    gender VARCHAR(50),
    diagnosis VARCHAR(255),
    treatment_cost DECIMAL(10, 2)
);

-- Sample Data
INSERT INTO `pacientes` (`patient_id`, `age`, `gender`, `diagnosis`, `treatment_cost`) VALUES
('P001', 45, 'Male', 'Hypertension', 150.00),
('P002', 32, 'Female', 'Diabetes', 200.50),
('P003', 50, 'Male', 'Asthma', 120.75),
('P004', 28, 'Female', 'Migraine', 75.00),
('P005', 65, 'Male', 'Hypertension', 155.00),
('P006', 41, 'Female', 'Diabetes', 210.00),
('P007', 36, 'Male', 'Migraine', 80.25),
('P008', 55, 'Female', 'Asthma', 130.50);
