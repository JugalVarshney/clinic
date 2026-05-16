CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role ENUM('doctor', 'patient', 'admin') NOT NULL,
    mobile VARCHAR(20) NOT NULL,
    adminID VARCHAR(20) UNIQUE,
    patientID VARCHAR(20) UNIQUE,
    docID VARCHAR(20) UNIQUE,
    staffID VARCHAR(20) UNIQUE,
    address TEXT
);

CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    docID VARCHAR(20) UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    specialization VARCHAR(100),
    qualifications TEXT,
    experience INT,
    fees DECIMAL(10,2),
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (docID) REFERENCES users(docID)
);

CREATE TABLE drugs (
    drugID INT AUTO_INCREMENT PRIMARY KEY,
    drug_name VARCHAR(255) NOT NULL UNIQUE
);

CREATE TABLE prescriptions (
    prescription_id INT AUTO_INCREMENT PRIMARY KEY,
    docID VARCHAR(20),
    patientID VARCHAR(20),
    date DATE,
    type VARCHAR(50),
    patient_name VARCHAR(255),
    patient_age INT,
    patient_address TEXT,
    diagnosis TEXT,
    treatment TEXT,
    tests TEXT,
    additional_fields TEXT,
    signature VARCHAR(255),
    FOREIGN KEY (docID) REFERENCES doctors(docID),
    FOREIGN KEY (patientID) REFERENCES users(patientID)
);

CREATE TABLE IF NOT EXISTS prescription_drugs (
    prescriptionDrugID INT AUTO_INCREMENT PRIMARY KEY,
    prescriptionID INT NOT NULL,
    drugID INT NOT NULL,
    dosage TEXT,
    frequency TEXT,
    duration TEXT,
    instructions TEXT,
    FOREIGN KEY (prescriptionID) REFERENCES prescriptions(prescription_ID) ON DELETE CASCADE,
    FOREIGN KEY (drugID) REFERENCES drugs(drugID)
);

CREATE TABLE chat_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender INT NOT NULL,
    recipient INT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender) REFERENCES users(id),
    FOREIGN KEY (recipient) REFERENCES users(id)
);

CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    document_name VARCHAR(255) NOT NULL,
    document_path VARCHAR(255) NOT NULL,
    uploaded_by INT NOT NULL,
    uploaded_for VARCHAR(20) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES users(id)
);

CREATE TABLE clinic_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(255),
    notice text,
    doctors_schedule_photo_path VARCHAR(255)
);