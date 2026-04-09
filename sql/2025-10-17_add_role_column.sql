-- Add a role column (client|staff|admin)
ALTER TABLE users ADD COLUMN role ENUM('client','staff','admin') NOT NULL DEFAULT 'client' AFTER password_hash;
UPDATE users SET role='admin' WHERE COALESCE(is_admin,0)=1;
