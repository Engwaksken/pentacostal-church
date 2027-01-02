-- Takes Good Samaritan off Users > Permissions, now that the website no longer has it.
-- Collections already recorded are kept in the good_samaritan table; nothing on the website shows them.
-- Back up the database first, then run this file once. It is safe to re-run.

DELETE FROM role_permissions WHERE permission_id IN (SELECT id FROM permissions WHERE permission_key = 'good_samaritan.view');
DELETE FROM user_permissions WHERE permission_id IN (SELECT id FROM permissions WHERE permission_key = 'good_samaritan.view');
DELETE FROM permissions WHERE permission_key = 'good_samaritan.view';
