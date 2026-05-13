-- =============================================
-- FAMILY MANAGEMENT SYSTEM
-- COMPLETE DATABASE SCHEMA WITH ALL STORED PROCEDURES
-- Version: 2.0 (Full System)
-- =============================================

-- Drop database if exists (uncomment if you want fresh install)
-- DROP DATABASE IF EXISTS family_system;

-- Create database
CREATE DATABASE IF NOT EXISTS family_system;
USE family_system;

-- =============================================
-- TABLE STRUCTURES
-- =============================================

-- 1. FAMILIES TABLE
DROP TABLE IF EXISTS families;
CREATE TABLE families (
    family_id INT PRIMARY KEY AUTO_INCREMENT,
    family_name VARCHAR(100) NOT NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. USERS TABLE (Parents and Admins)
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'parent') DEFAULT 'parent',
    family_id INT,
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (family_id) REFERENCES families(family_id) ON DELETE SET NULL,
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- 3. CHILDREN TABLE
DROP TABLE IF EXISTS children;
CREATE TABLE children (
    child_id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    child_password VARCHAR(255) NOT NULL,
    parent_id INT NOT NULL,
    family_id INT NOT NULL,
    grade_level VARCHAR(20),
    school_name VARCHAR(100),
    date_of_birth DATE,
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (family_id) REFERENCES families(family_id) ON DELETE CASCADE,
    INDEX idx_parent (parent_id),
    INDEX idx_family (family_id),
    INDEX idx_child_id (child_id)
);

-- 4. REPORTS TABLE
DROP TABLE IF EXISTS reports;
CREATE TABLE reports (
    report_id INT PRIMARY KEY AUTO_INCREMENT,
    child_id INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_name VARCHAR(255),
    file_size INT,
    file_type VARCHAR(50),
    report_title VARCHAR(200),
    report_description TEXT,
    subject VARCHAR(100),
    term VARCHAR(50),
    academic_year VARCHAR(20),
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (child_id) REFERENCES children(child_id) ON DELETE CASCADE,
    INDEX idx_child (child_id),
    INDEX idx_uploaded (uploaded_at),
    INDEX idx_subject (subject),
    INDEX idx_term (term)
);

-- 5. ACTIVITY LOGS TABLE (For tracking)
DROP TABLE IF EXISTS activity_logs;
CREATE TABLE activity_logs (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    user_type ENUM('admin', 'parent', 'child'),
    action VARCHAR(100),
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_created (created_at)
);

-- 6. NOTIFICATIONS TABLE (Future feature)
DROP TABLE IF EXISTS notifications;
CREATE TABLE notifications (
    notification_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    user_type ENUM('admin', 'parent', 'child'),
    title VARCHAR(200),
    message TEXT,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_read (user_id, is_read)
);

-- =============================================
-- STORED PROCEDURES
-- =============================================

DELIMITER //

-- =============================================
-- AUTHENTICATION PROCEDURES
-- =============================================

-- 1. Register Parent
DROP PROCEDURE IF EXISTS sp_register_parent//
CREATE PROCEDURE sp_register_parent(
    IN p_first_name VARCHAR(50),
    IN p_last_name VARCHAR(50),
    IN p_email VARCHAR(100),
    IN p_password VARCHAR(255)
)
BEGIN
    INSERT INTO users (first_name, last_name, email, password, role)
    VALUES (p_first_name, p_last_name, p_email, p_password, 'parent');
    SELECT LAST_INSERT_ID() AS user_id;
END//

-- 2. Parent Login
DROP PROCEDURE IF EXISTS sp_parent_login//
CREATE PROCEDURE sp_parent_login(
    IN p_email VARCHAR(100)
)
BEGIN
    SELECT user_id, first_name, last_name, email, password, family_id, role, is_active
    FROM users 
    WHERE email = p_email AND role IN ('parent', 'admin');
END//

-- 3. Child Login
DROP PROCEDURE IF EXISTS sp_child_login//
CREATE PROCEDURE sp_child_login(
    IN p_child_id INT,
    IN p_password VARCHAR(255)
)
BEGIN
    SELECT child_id, first_name, last_name, child_password, parent_id, family_id, is_active
    FROM children 
    WHERE child_id = p_child_id;
END//

-- 4. Update Last Login
DROP PROCEDURE IF EXISTS sp_update_last_login//
CREATE PROCEDURE sp_update_last_login(
    IN p_user_id INT,
    IN p_user_type VARCHAR(10)
)
BEGIN
    IF p_user_type = 'parent' OR p_user_type = 'admin' THEN
        UPDATE users SET last_login = NOW() WHERE user_id = p_user_id;
    ELSEIF p_user_type = 'child' THEN
        UPDATE children SET last_login = NOW() WHERE child_id = p_user_id;
    END IF;
END//

-- 5. Log Activity
DROP PROCEDURE IF EXISTS sp_log_activity//
CREATE PROCEDURE sp_log_activity(
    IN p_user_id INT,
    IN p_user_type VARCHAR(10),
    IN p_action VARCHAR(100),
    IN p_description TEXT,
    IN p_ip_address VARCHAR(45)
)
BEGIN
    INSERT INTO activity_logs (user_id, user_type, action, description, ip_address)
    VALUES (p_user_id, p_user_type, p_action, p_description, p_ip_address);
END//

-- =============================================
-- FAMILY MANAGEMENT PROCEDURES
-- =============================================

-- 6. Create Family
DROP PROCEDURE IF EXISTS sp_create_family//
CREATE PROCEDURE sp_create_family(
    IN p_family_name VARCHAR(100),
    IN p_parent_id INT
)
BEGIN
    DECLARE new_family_id INT;
    
    INSERT INTO families (family_name, created_by) 
    VALUES (p_family_name, p_parent_id);
    
    SET new_family_id = LAST_INSERT_ID();
    
    UPDATE users 
    SET family_id = new_family_id 
    WHERE user_id = p_parent_id;
    
    SELECT new_family_id AS family_id;
END//

-- 7. Add Child
DROP PROCEDURE IF EXISTS sp_add_child//
CREATE PROCEDURE sp_add_child(
    IN p_first_name VARCHAR(50),
    IN p_last_name VARCHAR(50),
    IN p_child_password VARCHAR(255),
    IN p_parent_id INT,
    IN p_family_id INT,
    IN p_grade_level VARCHAR(20),
    IN p_school_name VARCHAR(100),
    IN p_date_of_birth DATE
)
BEGIN
    INSERT INTO children (first_name, last_name, child_password, parent_id, family_id, grade_level, school_name, date_of_birth)
    VALUES (p_first_name, p_last_name, p_child_password, p_parent_id, p_family_id, p_grade_level, p_school_name, p_date_of_birth);
    SELECT LAST_INSERT_ID() AS child_id;
END//

-- 8. Update Child Information
DROP PROCEDURE IF EXISTS sp_update_child//
CREATE PROCEDURE sp_update_child(
    IN p_child_id INT,
    IN p_first_name VARCHAR(50),
    IN p_last_name VARCHAR(50),
    IN p_grade_level VARCHAR(20),
    IN p_school_name VARCHAR(100),
    IN p_date_of_birth DATE
)
BEGIN
    UPDATE children 
    SET first_name = p_first_name,
        last_name = p_last_name,
        grade_level = p_grade_level,
        school_name = p_school_name,
        date_of_birth = p_date_of_birth
    WHERE child_id = p_child_id;
    
    SELECT ROW_COUNT() AS updated;
END//

-- 9. Get Parent Dashboard Data
DROP PROCEDURE IF EXISTS sp_parent_dashboard//
CREATE PROCEDURE sp_parent_dashboard(
    IN p_parent_id INT
)
BEGIN
    SELECT u.user_id, u.first_name, u.last_name, u.email, 
           f.family_id, f.family_name, f.created_at AS family_created
    FROM users u
    LEFT JOIN families f ON u.family_id = f.family_id
    WHERE u.user_id = p_parent_id;
END//

-- 10. Get All Children in Family
DROP PROCEDURE IF EXISTS sp_get_family_children//
CREATE PROCEDURE sp_get_family_children(
    IN p_family_id INT
)
BEGIN
    SELECT child_id, first_name, last_name, grade_level, school_name, 
           DATE_FORMAT(date_of_birth, '%Y-%m-%d') AS date_of_birth,
           created_at, last_login, is_active
    FROM children
    WHERE family_id = p_family_id AND is_active = TRUE
    ORDER BY created_at DESC;
END//

-- 11. Get Child Details
DROP PROCEDURE IF EXISTS sp_get_child_details//
CREATE PROCEDURE sp_get_child_details(
    IN p_child_id INT
)
BEGIN
    SELECT c.*, 
           CONCAT(u.first_name, ' ', u.last_name) AS parent_name,
           u.email AS parent_email,
           f.family_name
    FROM children c
    JOIN users u ON c.parent_id = u.user_id
    JOIN families f ON c.family_id = f.family_id
    WHERE c.child_id = p_child_id;
END//

-- =============================================
-- REPORT MANAGEMENT PROCEDURES
-- =============================================

-- 12. Upload Report
DROP PROCEDURE IF EXISTS sp_upload_report//
CREATE PROCEDURE sp_upload_report(
    IN p_child_id INT,
    IN p_file_path VARCHAR(255),
    IN p_file_name VARCHAR(255),
    IN p_file_size INT,
    IN p_file_type VARCHAR(50),
    IN p_report_title VARCHAR(200),
    IN p_report_description TEXT,
    IN p_subject VARCHAR(100),
    IN p_term VARCHAR(50),
    IN p_academic_year VARCHAR(20)
)
BEGIN
    INSERT INTO reports (child_id, file_path, file_name, file_size, file_type, 
                         report_title, report_description, subject, term, academic_year)
    VALUES (p_child_id, p_file_path, p_file_name, p_file_size, p_file_type,
            p_report_title, p_report_description, p_subject, p_term, p_academic_year);
    SELECT LAST_INSERT_ID() AS report_id;
END//

-- 13. Get Child Reports
DROP PROCEDURE IF EXISTS sp_get_child_reports//
CREATE PROCEDURE sp_get_child_reports(
    IN p_child_id INT
)
BEGIN
    SELECT report_id, file_path, file_name, file_size, file_type,
           report_title, report_description, subject, term, academic_year,
           DATE_FORMAT(uploaded_at, '%Y-%m-%d %H:%i:%s') AS uploaded_at
    FROM reports
    WHERE child_id = p_child_id
    ORDER BY uploaded_at DESC;
END//

-- 14. Get Report Details
DROP PROCEDURE IF EXISTS sp_get_report_details//
CREATE PROCEDURE sp_get_report_details(
    IN p_report_id INT
)
BEGIN
    SELECT r.*, 
           CONCAT(c.first_name, ' ', c.last_name) AS child_name,
           c.child_id
    FROM reports r
    JOIN children c ON r.child_id = c.child_id
    WHERE r.report_id = p_report_id;
END//

-- 15. Delete Report
DROP PROCEDURE IF EXISTS sp_delete_report//
CREATE PROCEDURE sp_delete_report(
    IN p_report_id INT,
    IN p_child_id INT
)
BEGIN
    DECLARE file_path_val VARCHAR(255);
    
    -- Get file path before deletion
    SELECT file_path INTO file_path_val 
    FROM reports 
    WHERE report_id = p_report_id AND child_id = p_child_id;
    
    -- Delete from database
    DELETE FROM reports 
    WHERE report_id = p_report_id AND child_id = p_child_id;
    
    -- Return file path for physical deletion
    SELECT file_path_val AS file_path;
END//

-- =============================================
-- ADMIN MANAGEMENT PROCEDURES
-- =============================================

-- 16. Admin: Get System Statistics
DROP PROCEDURE IF EXISTS sp_admin_get_stats//
CREATE PROCEDURE sp_admin_get_stats()
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM users WHERE role = 'parent' AND is_active = TRUE) AS total_parents,
        (SELECT COUNT(*) FROM families) AS total_families,
        (SELECT COUNT(*) FROM children WHERE is_active = TRUE) AS total_children,
        (SELECT COUNT(*) FROM reports) AS total_reports,
        (SELECT COUNT(*) FROM users WHERE role = 'admin') AS total_admins,
        (SELECT COUNT(*) FROM activity_logs WHERE DATE(created_at) = CURDATE()) AS today_activities,
        (SELECT COUNT(*) FROM children WHERE DATE(created_at) = CURDATE()) AS new_children_today,
        (SELECT COUNT(*) FROM reports WHERE DATE(uploaded_at) = CURDATE()) AS reports_today;
END//

-- 17. Admin: Get All Families
DROP PROCEDURE IF EXISTS sp_admin_get_all_families//
CREATE PROCEDURE sp_admin_get_all_families()
BEGIN
    SELECT f.family_id, f.family_name, f.created_at,
           CONCAT(u.first_name, ' ', u.last_name) AS created_by_name,
           COUNT(DISTINCT c.child_id) AS total_children,
           COUNT(DISTINCT r.report_id) AS total_reports,
           MAX(r.uploaded_at) AS last_activity
    FROM families f
    LEFT JOIN users u ON f.created_by = u.user_id
    LEFT JOIN children c ON f.family_id = c.family_id
    LEFT JOIN reports r ON c.child_id = r.child_id
    GROUP BY f.family_id
    ORDER BY f.created_at DESC;
END//

-- 18. Admin: Get All Parents
DROP PROCEDURE IF EXISTS sp_admin_get_all_parents//
CREATE PROCEDURE sp_admin_get_all_parents()
BEGIN
    SELECT u.user_id, u.first_name, u.last_name, u.email, 
           u.family_id, f.family_name,
           COUNT(DISTINCT c.child_id) AS total_children,
           u.created_at, u.last_login, u.is_active
    FROM users u
    LEFT JOIN families f ON u.family_id = f.family_id
    LEFT JOIN children c ON u.user_id = c.parent_id
    WHERE u.role = 'parent'
    GROUP BY u.user_id
    ORDER BY u.created_at DESC;
END//

-- 19. Admin: Get All Children
DROP PROCEDURE IF EXISTS sp_admin_get_all_children//
CREATE PROCEDURE sp_admin_get_all_children()
BEGIN
    SELECT c.child_id, c.first_name, c.last_name, 
           c.grade_level, c.school_name,
           CONCAT(p.first_name, ' ', p.last_name) AS parent_name,
           p.email AS parent_email,
           f.family_name,
           COUNT(r.report_id) AS total_reports,
           c.created_at, c.last_login, c.is_active
    FROM children c
    LEFT JOIN users p ON c.parent_id = p.user_id
    LEFT JOIN families f ON c.family_id = f.family_id
    LEFT JOIN reports r ON c.child_id = r.child_id
    GROUP BY c.child_id
    ORDER BY c.created_at DESC;
END//

-- 20. Admin: Get All Reports
DROP PROCEDURE IF EXISTS sp_admin_get_all_reports//
CREATE PROCEDURE sp_admin_get_all_reports(
    IN p_limit INT
)
BEGIN
    IF p_limit IS NULL THEN
        SET p_limit = 50;
    END IF;
    
    SELECT r.report_id, r.report_title, r.file_name, r.file_size,
           r.subject, r.term, r.academic_year,
           DATE_FORMAT(r.uploaded_at, '%Y-%m-%d %H:%i:%s') AS uploaded_at,
           CONCAT(c.first_name, ' ', c.last_name) AS child_name,
           c.child_id,
           CONCAT(p.first_name, ' ', p.last_name) AS parent_name,
           f.family_name
    FROM reports r
    JOIN children c ON r.child_id = c.child_id
    JOIN users p ON c.parent_id = p.user_id
    JOIN families f ON c.family_id = f.family_id
    ORDER BY r.uploaded_at DESC
    LIMIT p_limit;
END//

-- 21. Admin: Search Families
DROP PROCEDURE IF EXISTS sp_admin_search_families//
CREATE PROCEDURE sp_admin_search_families(
    IN p_search_term VARCHAR(100)
)
BEGIN
    SELECT f.family_id, f.family_name, f.created_at,
           CONCAT(u.first_name, ' ', u.last_name) AS created_by_name,
           COUNT(DISTINCT c.child_id) AS total_children,
           COUNT(DISTINCT r.report_id) AS total_reports
    FROM families f
    LEFT JOIN users u ON f.created_by = u.user_id
    LEFT JOIN children c ON f.family_id = c.family_id
    LEFT JOIN reports r ON c.child_id = r.child_id
    WHERE f.family_name LIKE CONCAT('%', p_search_term, '%')
       OR u.first_name LIKE CONCAT('%', p_search_term, '%')
       OR u.last_name LIKE CONCAT('%', p_search_term, '%')
    GROUP BY f.family_id
    ORDER BY f.created_at DESC;
END//

-- 22. Admin: Delete Parent (Cascade)
DROP PROCEDURE IF EXISTS sp_admin_delete_parent//
CREATE PROCEDURE sp_admin_delete_parent(
    IN p_parent_id INT
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SELECT 0 AS deleted;
    END;
    
    START TRANSACTION;
    
    -- Get family_id before deleting
    SELECT family_id INTO @family_id FROM users WHERE user_id = p_parent_id;
    
    -- Delete children and their reports
    DELETE FROM children WHERE parent_id = p_parent_id;
    
    -- Delete the parent
    DELETE FROM users WHERE user_id = p_parent_id AND role = 'parent';
    
    -- Delete family if no other parents
    IF @family_id IS NOT NULL THEN
        DELETE FROM families WHERE family_id = @family_id 
        AND NOT EXISTS (SELECT 1 FROM users WHERE family_id = @family_id);
    END IF;
    
    COMMIT;
    SELECT 1 AS deleted;
END//

-- 23. Admin: Delete Family
DROP PROCEDURE IF EXISTS sp_admin_delete_family//
CREATE PROCEDURE sp_admin_delete_family(
    IN p_family_id INT
)
BEGIN
    DELETE FROM families WHERE family_id = p_family_id;
    SELECT ROW_COUNT() AS deleted;
END//

-- 24. Admin: Delete Child
DROP PROCEDURE IF EXISTS sp_admin_delete_child//
CREATE PROCEDURE sp_admin_delete_child(
    IN p_child_id INT
)
BEGIN
    DELETE FROM children WHERE child_id = p_child_id;
    SELECT ROW_COUNT() AS deleted;
END//

-- 25. Admin: Update Admin Password
DROP PROCEDURE IF EXISTS sp_admin_update_password//
CREATE PROCEDURE sp_admin_update_password(
    IN p_admin_id INT,
    IN p_new_password VARCHAR(255)
)
BEGIN
    UPDATE users SET password = p_new_password 
    WHERE user_id = p_admin_id AND role = 'admin';
    SELECT ROW_COUNT() AS updated;
END//

-- 26. Admin: Toggle User Status
DROP PROCEDURE IF EXISTS sp_admin_toggle_user_status//
CREATE PROCEDURE sp_admin_toggle_user_status(
    IN p_user_id INT,
    IN p_user_type VARCHAR(10)
)
BEGIN
    IF p_user_type = 'parent' THEN
        UPDATE users SET is_active = NOT is_active WHERE user_id = p_user_id;
    ELSEIF p_user_type = 'child' THEN
        UPDATE children SET is_active = NOT is_active WHERE child_id = p_user_id;
    END IF;
    SELECT ROW_COUNT() AS updated;
END//

-- 27. Admin: Get Activity Logs
DROP PROCEDURE IF EXISTS sp_admin_get_activity_logs//
CREATE PROCEDURE sp_admin_get_activity_logs(
    IN p_limit INT
)
BEGIN
    IF p_limit IS NULL THEN
        SET p_limit = 100;
    END IF;
    
    SELECT log_id, user_id, user_type, action, description, 
           ip_address, created_at
    FROM activity_logs
    ORDER BY created_at DESC
    LIMIT p_limit;
END//

-- =============================================
-- ANALYTICS & REPORTING PROCEDURES
-- =============================================

-- 28. Get Reports by Subject for Child
DROP PROCEDURE IF EXISTS sp_get_reports_by_subject//
CREATE PROCEDURE sp_get_reports_by_subject(
    IN p_child_id INT
)
BEGIN
    SELECT subject, COUNT(*) AS total_reports,
           MAX(uploaded_at) AS last_upload
    FROM reports
    WHERE child_id = p_child_id
    GROUP BY subject
    ORDER BY total_reports DESC;
END//

-- 29. Get Monthly Report Statistics
DROP PROCEDURE IF EXISTS sp_get_monthly_stats//
CREATE PROCEDURE sp_get_monthly_stats(
    IN p_child_id INT,
    IN p_year INT
)
BEGIN
    SELECT MONTHNAME(uploaded_at) AS month,
           COUNT(*) AS report_count
    FROM reports
    WHERE child_id = p_child_id AND YEAR(uploaded_at) = p_year
    GROUP BY MONTH(uploaded_at), MONTHNAME(uploaded_at)
    ORDER BY MONTH(uploaded_at);
END//

-- 30. Get Recent Activity for Dashboard
DROP PROCEDURE IF EXISTS sp_get_recent_activity//
CREATE PROCEDURE sp_get_recent_activity(
    IN p_family_id INT,
    IN p_limit INT
)
BEGIN
    IF p_limit IS NULL THEN
        SET p_limit = 10;
    END IF;
    
    (SELECT 'report' AS activity_type,
            r.report_title AS title,
            CONCAT(c.first_name, ' ', c.last_name) AS child_name,
            r.uploaded_at AS activity_date
     FROM reports r
     JOIN children c ON r.child_id = c.child_id
     WHERE c.family_id = p_family_id)
    
    UNION ALL
    
    (SELECT 'child_added' AS activity_type,
            CONCAT('New child: ', c.first_name, ' ', c.last_name) AS title,
            CONCAT(p.first_name, ' ', p.last_name) AS child_name,
            c.created_at AS activity_date
     FROM children c
     JOIN users p ON c.parent_id = p.user_id
     WHERE c.family_id = p_family_id)
    
    ORDER BY activity_date DESC
    LIMIT p_limit;
END//

-- =============================================
-- HELPER FUNCTIONS
-- =============================================

-- 31. Get Child Report Count
DROP FUNCTION IF EXISTS fn_get_child_report_count//
CREATE FUNCTION fn_get_child_report_count(p_child_id INT)
RETURNS INT
DETERMINISTIC
BEGIN
    DECLARE report_count INT;
    SELECT COUNT(*) INTO report_count FROM reports WHERE child_id = p_child_id;
    RETURN report_count;
END//

-- 32. Get Family Total Children
DROP FUNCTION IF EXISTS fn_get_family_child_count//
CREATE FUNCTION fn_get_family_child_count(p_family_id INT)
RETURNS INT
DETERMINISTIC
BEGIN
    DECLARE child_count INT;
    SELECT COUNT(*) INTO child_count FROM children WHERE family_id = p_family_id;
    RETURN child_count;
END//

-- =============================================
-- TRIGGERS
-- =============================================

-- 33. Trigger: Log Parent Registration
DROP TRIGGER IF EXISTS trg_after_parent_insert//
CREATE TRIGGER trg_after_parent_insert
AFTER INSERT ON users
FOR EACH ROW
BEGIN
    IF NEW.role = 'parent' THEN
        INSERT INTO activity_logs (user_id, user_type, action, description)
        VALUES (NEW.user_id, 'parent', 'REGISTER', CONCAT('New parent registered: ', NEW.email));
    END IF;
END//

-- 34. Trigger: Log Report Upload
DROP TRIGGER IF EXISTS trg_after_report_insert//
CREATE TRIGGER trg_after_report_insert
AFTER INSERT ON reports
FOR EACH ROW
BEGIN
    INSERT INTO activity_logs (user_id, user_type, action, description)
    VALUES (NEW.child_id, 'child', 'UPLOAD_REPORT', 
            CONCAT('Report uploaded: ', COALESCE(NEW.report_title, 'Untitled')));
END//

-- 35. Trigger: Log Child Addition
DROP TRIGGER IF EXISTS trg_after_child_insert//
CREATE TRIGGER trg_after_child_insert
AFTER INSERT ON children
FOR EACH ROW
BEGIN
    INSERT INTO activity_logs (user_id, user_type, action, description)
    VALUES (NEW.parent_id, 'parent', 'ADD_CHILD', 
            CONCAT('Added child: ', NEW.first_name, ' ', NEW.last_name));
END//

-- =============================================
-- SAMPLE DATA (Optional - for testing)
-- =============================================

-- Insert Default Admin Account
-- Password: admin123 (will be hashed in PHP, but for direct SQL use password_hash)
INSERT INTO users (first_name, last_name, email, password, role) 
VALUES ('Super', 'Admin', 'admin@familysystem.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE user_id=user_id;

-- Insert Sample Family
INSERT INTO families (family_name, created_by) VALUES ('Demo Family', 2) ON DUPLICATE KEY UPDATE family_id=family_id;

-- Insert Sample Parent (only if not exists)
INSERT IGNORE INTO users (first_name, last_name, email, password, role, family_id) 
VALUES ('John', 'Doe', 'parent@demo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 1);

-- Insert Sample Children
INSERT IGNORE INTO children (first_name, last_name, child_password, parent_id, family_id, grade_level, school_name)
VALUES ('Emma', 'Doe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 1, '5th Grade', 'Springfield Elementary');

INSERT IGNORE INTO children (first_name, last_name, child_password, parent_id, family_id, grade_level, school_name)
VALUES ('Liam', 'Doe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 1, '3rd Grade', 'Springfield Elementary');

-- =============================================
-- INDEXES FOR PERFORMANCE
-- =============================================

CREATE INDEX idx_reports_child_uploaded ON reports(child_id, uploaded_at);
CREATE INDEX idx_children_parent ON children(parent_id);
CREATE INDEX idx_users_family ON users(family_id);
CREATE INDEX idx_activity_logs_created ON activity_logs(created_at DESC);

-- =============================================
-- DATABASE STATISTICS VIEW
-- =============================================

DROP VIEW IF EXISTS vw_system_stats//
CREATE VIEW vw_system_stats AS
SELECT 
    (SELECT COUNT(*) FROM users WHERE role = 'parent') AS total_parents,
    (SELECT COUNT(*) FROM families) AS total_families,
    (SELECT COUNT(*) FROM children) AS total_children,
    (SELECT COUNT(*) FROM reports) AS total_reports,
    (SELECT COUNT(*) FROM users WHERE role = 'admin') AS total_admins,
    (SELECT COUNT(*) FROM activity_logs WHERE DATE(created_at) = CURDATE()) AS today_activities;

DELIMITER ;

-- =============================================
-- END OF DATABASE SETUP
-- =============================================

-- Verify all procedures were created
SELECT 'DATABASE SETUP COMPLETE!' AS status;
SELECT 'Stored Procedures Created:' AS info;
SHOW PROCEDURE STATUS WHERE Db = 'family_system';
SHOW TABLES;