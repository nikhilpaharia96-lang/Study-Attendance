# Brute-Force Attack टेस्ट — सिर्फ़ सीखने के लिए (localhost पर ही)

⚠️ **सिर्फ़ अपने लोकल कंप्यूटर (localhost) पर टेस्ट करें।**
`bruteforce_test.py` को कभी किसी असली/लाइव वेबसाइट के URL पर न चलाएँ — यह किसी और के सर्वर पर
बिना अनुमति हमला करने जैसा है और गैरकानूनी है।

## क्या है Brute-Force Attack?

जब login form में कितनी भी बार गलत password try करने पर कोई रोक न हो, तो कोई script लाखों
common passwords (एक "wordlist") एक-एक करके try करके सही password खोज सकती है।

## Setup

```bash
pip install requests
```

## Test 1 — असुरक्षित login पर (कोई limit नहीं)

`bruteforce_test.py` में `URL` की जगह अपनी असली local site डालें, फिर चलाएँ:

```bash
python bruteforce_test.py
```

**नतीजा:** स्क्रिप्ट एक-एक करके पासवर्ड try करेगी और कुछ ही कोशिशों में `demo123` password
मिल जाएगा — क्योंकि असली `staff.php` में कितनी भी बार गलत कोशिश करने पर कोई रोक नहीं है।

## Test 2 — rate-limited (secure) login पर

अब `bruteforce_test.py` की `URL` लाइन बदलकर यह कर दें:
```python
URL = "http://localhost/study-attendance-demo/vulnerable-staff/staff_ratelimited.php"
```
दोबारा चलाएँ। इस बार:
- सिर्फ़ 3 गलत कोशिशों के बाद login 30 सेकंड के लिए **block** हो जाएगा
- स्क्रिप्ट को वही पासवर्ड (`demo123`) मिलने से पहले ही वह block में फँस जाएगी

## सीख (Takeaway)

| | बिना rate-limit | Rate-limit के साथ |
|---|---|---|
| कितनी कोशिशें allowed | असीमित | सिर्फ़ 3 |
| Brute-force कितनी तेज़ चलता है | सेकंडों में हज़ारों try | 3 के बाद रुक जाता है |

असली वेबसाइट पर इससे आगे भी किया जाता है:
- **CAPTCHA** जोड़ना कुछ गलत कोशिशों के बाद
- Email/SMS से alert भेजना "आपके account में कई गलत login कोशिशें हुईं"
- IP address के हिसाब से block करना (सिर्फ़ account के हिसाब से नहीं)
