USE starlight_complaints;

INSERT INTO admins (name, email, password)
VALUES ('System Administrator', 'mikeken@starlight.ac.ke',
'$2y$12$GvK0l6TY5PcYFDy1d3IrFORlzPQ2R5wa8uIxaG3HIHJHg9sS5Mjry')
ON DUPLICATE KEY UPDATE password=VALUES(password), name=VALUES(name);
