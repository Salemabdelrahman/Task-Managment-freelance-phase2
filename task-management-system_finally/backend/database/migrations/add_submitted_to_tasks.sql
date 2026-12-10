-- إضافة حقل submitted لإغلاق المهمة من قبل الموظف
ALTER TABLE `tasks` 
ADD COLUMN `submitted` BOOLEAN DEFAULT FALSE AFTER `files`,
ADD COLUMN `submitted_at` DATETIME NULL AFTER `submitted`,
ADD COLUMN `submitted_by` BIGINT UNSIGNED NULL AFTER `submitted_at`,
ADD FOREIGN KEY (`submitted_by`) REFERENCES `users`(`id`) ON DELETE SET NULL;

-- تحديث المهام الموجودة: لو الحالة done، نعتبرها submitted
UPDATE `tasks` SET `submitted` = TRUE WHERE `status` = 'done';
