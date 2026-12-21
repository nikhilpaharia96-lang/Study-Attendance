# SQL Injection टेस्ट — सिर्फ़ सीखने के लिए (localhost पर ही)

⚠️ **यह सिर्फ़ आपके अपने लोकल कंप्यूटर (localhost) पर टेस्ट करने के लिए है।**
इस `vulnerable_login.php` फ़ाइल को कभी किसी असली/लाइव/इंटरनेट पर पब्लिक सर्वर पर न डालें —
यह जानबूझकर तोड़ने लायक बनाई गई है।

## Setup

1. पहले इस फ़ोल्डर की `add_plain_password_column.sql` फ़ाइल phpMyAdmin में **Import** करें
   (यह `study_attendance_demo` डेटाबेस में एक नया कॉलम जोड़ देगी जिससे यह डेमो काम करे)
2. ब्राउज़र में खोलें:
   ```
   http://localhost/study-attendance-demo/vulnerable-staff/vulnerable_login.php
   ```

## Test 1 — सही लॉगिन (normal use)
- User Id: `teacher1`
- Password: `demo123`
- नतीजा: Login success, और नीचे असली SQL query दिखेगी

## Test 2 — SQL Injection से बिना password जाने अंदर घुसना
- User Id में डालें:
  ```
  teacher1' -- 
  ```
  (ध्यान दें, `--` के बाद एक स्पेस है)
- Password में कुछ भी डालें, जैसे `xyz`
- नतीजा: **"LOGIN SUCCESS"** दिखेगा — बिना सही password डाले!

### क्यों हुआ?
नीचे दिखने वाली query देखें, वह कुछ ऐसी बन जाती है:
```sql
SELECT id, full_name FROM staff WHERE user_id = 'teacher1' -- ' AND password_plain = 'xyz'
```
`--` के बाद SQL में सब कुछ **comment** बन जाता है, यानी password वाली शर्त (condition) पूरी तरह
ignore हो जाती है। डेटाबेस सिर्फ़ यह पूछता है "user_id = teacher1 है क्या?" — और password की
जाँच होती ही नहीं।

## Test 3 — हर यूज़र की डिटेल एक साथ निकालना (OR 1=1)
- User Id में डालें:
  ```
  ' OR '1'='1
  ```
- नतीजा: query कुछ ऐसी बन जाती है जिसमें शर्त हमेशा true रहती है, तो डेटाबेस का पहला मिलने वाला
  यूज़र लॉगिन में आ जाता है — बिना सही id/password जाने।

## अब सही (सुरक्षित) version से तुलना करें

असली `staff.php` (`bind_param` वाला) पर यही टेस्ट करके देखें:
```
http://localhost/study-attendance-demo/staff.php
```
User Id में `teacher1' -- ` डालकर देखें — वहाँ **"Invalid User Id or Password"** ही आएगा, क्योंकि
`bind_param` यूज़र के इनपुट को हमेशा सिर्फ़ data मानता है, कभी SQL कमांड का हिस्सा नहीं बनने देता।

## सीख (Takeaway)

| | Vulnerable version | Secure version (असली staff.php) |
|---|---|---|
| Query बनाने का तरीका | String जोड़कर (`"...'$user_id'..."`) | `bind_param()` से |
| User इनपुट को माना जाता है | SQL कोड के हिस्से जैसा | सिर्फ़ data जैसा |
| `' OR '1'='1` से बायपास होता है? | हाँ | नहीं |

**असली प्रोडक्शन कोड में कभी भी यूज़र इनपुट को सीधे SQL string में न जोड़ें — हमेशा prepared
statements (`bind_param`, या PDO में `bindValue`) इस्तेमाल करें।**
