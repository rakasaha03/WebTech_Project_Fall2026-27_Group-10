-- Login fix: eashfi15@gmail.com / 12345
-- Paste this into phpMyAdmin > SQL tab and click Go (existing data is not deleted)
USE section_l;

INSERT INTO users (name, phone, email, username, password)
VALUES ('Manager', '01712345678', 'eashfi15@gmail.com', 'manager', '$2y$10$XwnpKtNRzbvltOxMMxw4CObv1j7wEfZMMXXySvnkUuseiU/JGT8B.')
ON DUPLICATE KEY UPDATE password = VALUES(password), email = VALUES(email);

-- If the 'manager' username already belongs to another email, this line makes sure the password is updated anyway:
UPDATE users SET password = '$2y$10$XwnpKtNRzbvltOxMMxw4CObv1j7wEfZMMXXySvnkUuseiU/JGT8B.' WHERE email = 'eashfi15@gmail.com';
