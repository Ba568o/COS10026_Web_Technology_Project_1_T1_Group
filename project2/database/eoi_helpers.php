<?php
/**
 * database/eoi_helpers.php — the eoi table (Expressions of Interest). Requirement A3.
 * Used by process_eoi.php (saves applications), manage.php (lists / changes them) and database/setup_portals.php.
 *
 * One column per field of the apply form, plus:
 *   EOInumber  AUTO_INCREMENT primary key, shown to the applicant after saving
 *   skills     the ticked skills as a JSON list, e.g. ["php","sql"]
 *   cv_*       the uploaded CV (name, MIME type, the file itself as a MEDIUMBLOB, max 16 MB)
 *   status     New (default for every new application) → Current → Final, changed by HR in manage.php
 *   created_at the time MySQL saved the row
 */

/** Creates the Expression of Interest table used by the apply form and the HR manager. */
function eoi_ensure_table(PDO $db): void
{
    // Create the applications table the first time an EOI is saved or listed.
    $db->exec("CREATE TABLE IF NOT EXISTS eoi (
        EOInumber INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(50) NOT NULL,
        last_name VARCHAR(50) NOT NULL,
        date_of_birth DATE NOT NULL,
        gender VARCHAR(10) NOT NULL,
        email VARCHAR(254) NOT NULL,
        phone VARCHAR(15) NOT NULL,
        street_address VARCHAR(100) NOT NULL,
        suburb VARCHAR(50) NOT NULL,
        state VARCHAR(3) NOT NULL,
        postcode CHAR(4) NOT NULL,
        job_reference CHAR(5) NOT NULL,
        position VARCHAR(30) NOT NULL,
        skills TEXT NOT NULL,
        other_skills VARCHAR(500) NOT NULL,
        cv_name VARCHAR(255) NOT NULL,
        cv_mime VARCHAR(100) NOT NULL,
        cv MEDIUMBLOB NOT NULL,
        terms TINYINT(1) NOT NULL,
        status ENUM('New','Current','Final') NOT NULL DEFAULT 'New',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX (job_reference)          -- faster filter / delete by job reference in manage.php
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}
