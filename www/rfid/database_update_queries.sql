-- Database Update Queries for Student Registration Form
-- Add new fields for student suffix and guardian name structure

-- 1. Add student suffix field
ALTER TABLE students 
ADD COLUMN suffix VARCHAR(20) DEFAULT NULL 
COMMENT 'Student suffix (Jr., Sr., III, etc.)';

-- 2. Add guardian first name field
ALTER TABLE students 
ADD COLUMN guardian_first_name VARCHAR(50) DEFAULT NULL 
COMMENT 'Guardian first name';

-- 3. Add guardian middle name field
ALTER TABLE students 
ADD COLUMN guardian_middle_name VARCHAR(50) DEFAULT NULL 
COMMENT 'Guardian middle name';

-- 4. Add guardian last name field
ALTER TABLE students 
ADD COLUMN guardian_last_name VARCHAR(50) DEFAULT NULL 
COMMENT 'Guardian last name';

-- 5. Add guardian suffix field
ALTER TABLE students 
ADD COLUMN guardian_suffix VARCHAR(20) DEFAULT NULL 
COMMENT 'Guardian suffix (Jr., Sr., III, etc.)';

-- 6. Optional: Migrate existing guardian_name data to new structure
-- This query assumes you want to split existing guardian_name into first and last name
-- You may need to adjust this based on your existing data format

-- UPDATE students 
-- SET guardian_first_name = SUBSTRING_INDEX(guardian_name, ' ', 1),
--     guardian_last_name = SUBSTRING_INDEX(guardian_name, ' ', -1)
-- WHERE guardian_name IS NOT NULL AND guardian_name != '';

-- 7. Optional: Drop the old guardian_name column after migration
-- (Uncomment this line only after you've verified the migration worked correctly)
-- ALTER TABLE students DROP COLUMN guardian_name;

-- 8. Add indexes for better performance (optional)
CREATE INDEX idx_student_suffix ON students(suffix);
CREATE INDEX idx_guardian_first_name ON students(guardian_first_name);
CREATE INDEX idx_guardian_last_name ON students(guardian_last_name);

-- 9. Verify the table structure
DESCRIBE students;
