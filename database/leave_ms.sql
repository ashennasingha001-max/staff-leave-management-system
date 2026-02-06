-- leave_ms.sql
-- Import this file in phpMyAdmin into database: leave_ms

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
  department VARCHAR(120) NOT NULL DEFAULT 'General',
  password_hash VARCHAR(255) NOT NULL,
  annual_leave_total INT NOT NULL DEFAULT 30,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS leaves (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  leave_type VARCHAR(50) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  days INT NOT NULL,
  reason TEXT NOT NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  admin_note VARCHAR(255) NULL,
  reviewed_by INT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_leaves_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_leaves_reviewer FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Demo data
INSERT INTO users (name, email, role, department, password_hash, annual_leave_total, is_active)
VALUES
('System Admin', 'admin@uov.lk', 'admin', 'Administration', '$2b$10$xc0.LlnjZOzsa2tnYnclyu4o3u8R2YqYfuzpeR.tUr6wProdrS91.', 30, 1)
ON DUPLICATE KEY UPDATE email=email;

INSERT INTO users (name, email, role, department, password_hash, annual_leave_total, is_active)
VALUES
('Staff Member 1', 'staff1@uov.lk', 'staff', 'ICT', '$2b$10$QhmpJc.OBmhxJjATtJmSrOAmUef2TZQT8CqjKkaAOCoWAxnEzvPqa', 30, 1),
('Staff Member 2', 'staff2@uov.lk', 'staff', 'ICT', '$2b$10$DQ2usqZtCgc1STz16WN2G.g0Dfbfy5dkL9cXmap61MxPjVfbgFf7G', 25, 1),
('Staff Member 3', 'staff3@uov.lk', 'staff', 'Management', '$2b$10$4401tiKUXZDl4.7CgWC/hOhyvsqUTOYasJPTm/fitKu.z7BCueLpK', 30, 1)
ON DUPLICATE KEY UPDATE email=email;


