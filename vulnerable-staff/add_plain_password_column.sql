-- ⚠️ सिर्फ़ सीखने के लिए — असली प्रोडक्शन में पासवर्ड कभी plain text में न रखें।
-- यह सिर्फ़ vulnerable_login.php के डेमो को काम करने लायक बनाने के लिए एक एक्स्ट्रा कॉलम जोड़ता है।

USE study_attendance_demo;

ALTER TABLE staff ADD COLUMN IF NOT EXISTS password_plain VARCHAR(100) DEFAULT 'demo123';

UPDATE staff SET password_plain = 'demo123' WHERE user_id = 'teacher1';
