# Study Attendance Demo (सीखने के लिए)

यह एक छोटा PHP + MySQL प्रोजेक्ट है जो दिखाता है कि staff-login + notice-board + attendance
वाली वेबसाइट कैसे बनती है। **यह किसी असली कॉलेज की साइट की कॉपी नहीं है** — सिर्फ़ उसी तरह
का ढांचा (pattern) सीखने के लिए बनाया गया है, इसलिए इसमें अलग ब्रांडिंग और "DEMO" लेबल रखा है।

## फ़ाइलें
- `config/db.php` — डेटाबेस कनेक्शन
- `setup.sql` — टेबल और टेस्ट डेटा
- `staff.php` — लॉगिन पेज + नोटिस-बोर्ड
- `dashboard.php` — लॉगिन के बाद हाज़िरी मार्क करने का पेज
- `logout.php` — लॉगआउट

## चलाने का तरीका (VS Code + XAMPP के साथ)

1. **XAMPP इंस्टॉल करें** (xampp.org से) — इसमें PHP और MySQL दोनों आ जाते हैं। VS Code सिर्फ़ कोड
   एडिट करने के लिए है, PHP चलाने के लिए नहीं।
2. इस `study-attendance-demo` फ़ोल्डर को XAMPP के `htdocs` फ़ोल्डर में कॉपी करें
   (जैसे `C:\xampp\htdocs\study-attendance-demo`)।
3. XAMPP Control Panel खोलकर **Apache** और **MySQL** दोनों **Start** करें।
4. ब्राउज़र में `http://localhost/phpmyadmin` खोलें → **Import** टैब से इस फ़ोल्डर की
   `setup.sql` फ़ाइल अपलोड करें। इससे डेटाबेस और टेस्ट डेटा बन जाएगा।
5. ब्राउज़र में खोलें: `http://localhost/study-attendance-demo/staff.php`
6. लॉगिन करें: **User Id:** `teacher1`, **Password:** `demo123`

## VS Code में एडिट करने के लिए
- VS Code में यही फ़ोल्डर खोलें (File → Open Folder)।
- कोड एडिट करें और सेव करते ही ब्राउज़र रीफ़्रेश करके बदलाव देख सकते हैं
  (XAMPP का Apache चल रहा होना चाहिए)।
- चाहें तो "PHP Intelephense" एक्सटेंशन डालें, इससे PHP की ऑटो-कम्प्लीशन मिलेगी।

## आगे क्या सीख सकते हैं
- `password_hash()` / `password_verify()` से पासवर्ड कभी plain text में सेव न करना
- Prepared statements (`bind_param`) से SQL injection से बचना
- `$_SESSION` से लॉगिन-स्टेटस बनाए रखना
- नोटिस के साथ PDF अपलोड जोड़ना (`move_uploaded_file()`)
