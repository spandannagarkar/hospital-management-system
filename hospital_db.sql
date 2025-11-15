CREATE TABLE doctor (
    doc_id INT(10)  auto_increment primary KEY,
    doc_name VARCHAR(50),
    specialization VARCHAR(30),
    salary INT(20)
);
create table users (
    id int auto_increment primary key,
     username varchar(50),
     password varchar(50) );

# Describe the doctor table
DESC doctor;

# Insert into 'doctor' table
INSERT INTO doctor VALUES (101, 'Dr. Smith', 'Cardiologist', 120000);
INSERT INTO doctor VALUES (102, 'Dr. Patel', 'Neurologist', 150000);
INSERT INTO doctor VALUES (103, 'Dr. Desai', 'Pediatrician', 100000);
INSERT INTO doctor VALUES (104, 'Dr. Khan', 'Orthopedic', 130000);
INSERT INTO doctor VALUES (105, 'Dr. Mehta', 'Dermatologist', 90000);
INSERT INTO doctor VALUES (106, 'Dr. Shinde', 'Gynecologist', 110000);

# Select all doctors
SELECT * FROM doctor;

# Create the 'patient' table
CREATE TABLE patient (
    pat_id INT(10) AUTO_INCREMENT PRIMARY KEY,
    pat_name VARCHAR(50),
    pat_age INT(3),
    disease VARCHAR(50)
);

# Insert into 'patient' table
INSERT INTO patient VALUES (201, 'Rutuja', 30, 'Fever');
INSERT INTO patient VALUES (202, 'Alka', 45, 'Diabetes');
INSERT INTO patient VALUES (203, 'Samiksha', 25, 'Fracture');
INSERT INTO patient VALUES (204, 'Trupti', 36, 'Hypertension');
INSERT INTO patient VALUES (205, 'Mahima', 40, 'Asthma');
INSERT INTO patient VALUES (206, 'Ayushi', 28, 'Cold');

# Select all patients
SELECT * FROM patient;

# Create the 'ward' table
CREATE TABLE ward (
    ward_id INT(10) PRIMARY KEY,
    ward_type VARCHAR(20),
    capacity INT(10)
);

# Insert into 'ward' table
INSERT INTO ward VALUES (1, 'General', 20);
INSERT INTO ward VALUES (2, 'ICU', 5);
INSERT INTO ward VALUES (3, 'Private', 10);
INSERT INTO ward VALUES (4, 'Semi-Private', 15);
INSERT INTO ward VALUES (5, 'Emergency', 8);

# Select all wards
SELECT * FROM ward;

# Create the 'treatment' table
CREATE TABLE treatment (
    treatment_id INT(10) PRIMARY KEY,
    doc_id INT(10),
    pat_id INT(10),
    treatment_date DATE,
    cost INT(10),
    CONSTRAINT FK_doc FOREIGN KEY (doc_id) REFERENCES doctor(doc_id) ON DELETE CASCADE,
    CONSTRAINT FK_pat FOREIGN KEY (pat_id) REFERENCES patient(pat_id) ON DELETE CASCADE
);

# Insert into 'treatment' table
INSERT INTO treatment VALUES (301, 101, 201, '2024-10-01', 2000);
INSERT INTO treatment VALUES (302, 102, 202, '2024-10-02', 1500);
INSERT INTO treatment VALUES (303, 103, 203, '2024-10-03', 5000);
INSERT INTO treatment VALUES (304, 104, 204, '2024-10-04', 3000);
INSERT INTO treatment VALUES (305, 105, 205, '2024-10-05', 4000);

# Select all treatments
SELECT * FROM treatment;

# Create the 'admission' table
CREATE TABLE admission (
    admission_id INT(10) PRIMARY KEY,
    pat_id INT(10),
    ward_id INT(10),
    admission_date DATE,
    discharge_date DATE,
    CONSTRAINT FK_adm_pat FOREIGN KEY (pat_id) REFERENCES patient(pat_id) ON DELETE CASCADE,
    CONSTRAINT FK_adm_ward FOREIGN KEY (ward_id) REFERENCES ward(ward_id) ON DELETE CASCADE
);

# Insert into 'admission' table
INSERT INTO admission VALUES (401, 201, 1, '2024-10-01', '2024-10-05');
INSERT INTO admission VALUES (402, 202, 2, '2024-10-02', '2024-10-06');
INSERT INTO admission VALUES (403, 203, 3, '2024-10-03', '2024-10-07');
INSERT INTO admission VALUES (404, 204, 4, '2024-10-04', '2024-10-08');
INSERT INTO admission VALUES (405, 205, 5, '2024-10-05', '2024-10-09');

# Select all admissions
SELECT * FROM admission;

# Queries

# 1. Select patients with specific diseases
SELECT * FROM patient WHERE disease = 'Fever';

# 2. Select doctors by specialization
SELECT * FROM doctor WHERE specialization = 'Cardiologist';

# 3. Find all patients admitted in ICU
SELECT * FROM admission WHERE ward_id = 2;

# 4. Find doctors with salary greater than 100000
SELECT * FROM doctor WHERE salary > 100000;

# 5. Display patients treated by a specific doctor
SELECT patient.pat_name, treatment.treatment_date
FROM patient
JOIN treatment ON patient.pat_id = treatment.pat_id
WHERE treatment.doc_id = 101;

# Aggregate functions and string operations

# 6. Find the average salary of doctors
SELECT AVG(salary) FROM doctor;

# 7. Count total number of patients
SELECT COUNT(*) FROM patient;

# 8. Find the highest treatment cost
SELECT MAX(cost) FROM treatment;

# 9. Convert doctor names to uppercase
SELECT UCASE(doc_name) FROM doctor;

# 10. Convert ward types to lowercase
SELECT LCASE(ward_type) FROM ward;

# 11. Get first 3 characters of patient names
SELECT MID(pat_name, 1, 3) FROM patient;

# 12. Find doctors whose name starts with 'Dr.'
SELECT * FROM doctor WHERE doc_name LIKE 'Dr.%';

# 13. Find patients from cities containing 'Pune'
SELECT * FROM patient WHERE disease LIKE '%Pune%';

# More complex queries
# 14. Display patients admitted in 'General' or 'ICU' wards
SELECT * FROM admission WHERE ward_id IN (1, 2);

# 15. Display patient details with disease like 'Cold'
SELECT * FROM patient WHERE disease LIKE '%Cold%';
*