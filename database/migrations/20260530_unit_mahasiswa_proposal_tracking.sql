ALTER TABLE unit_mahasiswa
    ADD COLUMN user_id INT NULL UNIQUE AFTER id,
    ADD CONSTRAINT fk_unit_mahasiswa_user FOREIGN KEY (user_id) REFERENCES users(id);

INSERT IGNORE INTO permissions (module, action, label)
VALUES ('proposal', 'update', 'Edit Proposal Sendiri');

INSERT INTO role_permissions (role_id, permission_id)
SELECT 5, id
FROM permissions
WHERE module = 'proposal'
  AND NOT EXISTS (
      SELECT 1 FROM role_permissions rp
      WHERE rp.role_id = 5 AND rp.permission_id = permissions.id
  );

INSERT INTO role_permissions (role_id, permission_id)
SELECT 9, id
FROM permissions
WHERE module = 'proposal'
  AND action IN ('view','create','update')
  AND NOT EXISTS (
      SELECT 1 FROM role_permissions rp
      WHERE rp.role_id = 9 AND rp.permission_id = permissions.id
  );
