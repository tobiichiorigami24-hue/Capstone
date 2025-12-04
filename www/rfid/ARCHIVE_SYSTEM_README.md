# Archive System para sa Graduated Students

## Overview
Ang archive system na ito ay nag-o-organize ng student logs by graduation year para accessible pa rin kahit tapos na ang students.

## Features
1. **Archive by Graduation Year** - Organize logs by year
2. **Separate Archive Tables** - Hindi maapektuhan ang active logs
3. **Easy Access** - May dedicated page para sa archived logs
4. **Filtering** - Pwede pa rin i-filter by name, grade, section, date

## Setup Instructions

### 1. Run ang SQL Script
```sql
-- Run this in your database
SOURCE create_archive_system.sql;
```

O kaya i-copy paste ang contents ng `create_archive_system.sql` sa database.

### 2. Access ang Archive System
- URL: `http://yoursite/index.php/ArchiveLogs`
- Or add sa navigation menu

### 3. Paano mag-archive ng students

**Option A: Manual Archive (Recommended)**
1. Go to ArchiveLogs page
2. Click "Archive Students"
3. Select graduation year at grade level
4. Click "Archive"

**Option B: Mark students as graduated manually**
```sql
-- Mark specific students as graduated
UPDATE students 
SET status = 'graduated', 
    graduation_year = 2025,
    graduation_date = '2025-03-31'
WHERE grade_level = 'Senior High School' 
  AND grade = 'Grade 12';
```

### 4. Paano mag-view ng archived logs
1. Go to ArchiveLogs page
2. Click sa graduation year na gusto mo
3. Pwede ka pa rin mag-filter by name, grade, section, date

## Database Structure

### New Tables:
- `topup_logs_archive` - Archived entry logs
- `exit_logs_archive` - Archived exit logs  
- `log_archives` - Archive index/registry

### Updated Tables:
- `students` - Added columns:
  - `status` (active/graduated/transferred/archived)
  - `graduation_year`
  - `graduation_date`
  - `archived_at`

## Important Notes

1. **Original logs are NOT deleted** - Ang archive system ay nag-copy ng logs sa archive tables. Original logs ay nandun pa rin.

2. **Graduated students are filtered out** - Sa main StudentLogs page, graduated students ay hindi na makikita (unless i-filter mo specifically).

3. **Archive by School Year** - Pwede mo i-organize by school year o graduation year, depende sa preference mo.

4. **Backup before archiving** - Always backup your database before running archive operations.

## Future Enhancements
- Auto-archive based on graduation criteria
- Export archived logs to CSV/Excel
- Restore archived logs if needed
- Archive by batch/section


