<?php
// ================================================================
// 🎓 TOY SIMULATION — सिर्फ़ CONCEPT समझाने के लिए
// यह असली PHP-CGI binary को छूता नहीं, कोई system() या exec() नहीं चलाता।
// यह सिर्फ़ दिखाता है कि "argument injection" की सोच कैसे काम करती है।
// इसे असली किसी सर्वर पर attack करने के लिए इस्तेमाल नहीं किया जा सकता।
// ================================================================

// ---- एक बहुत सरल काल्पनिक "command parser" ----
// असली दुनिया में ऐसा parser PHP-CGI, या कोई भी CLI-wrapping script बना सकता है
function fake_vulnerable_parser(string $user_input): array {
    // ❌ गलत तरीका: यूज़र के इनपुट को सीधे space से तोड़कर "arguments" मान लिया
    // असली PHP-CGI में यही गलती query string के decode होने के तरीके में थी
    $parts = explode(" ", $user_input);
    $flags = [];
    foreach ($parts as $p) {
        if (str_starts_with($p, "--")) {
            $flags[] = $p;  // कोई validation नहीं कि यह सिर्फ़ "data" है या "control flag"
        }
    }
    return $flags;
}

// ---- Normal, expected इस्तेमाल ----
$normal_input = "search_term=hello";
$normal_flags = fake_vulnerable_parser($normal_input);

// ---- Attacker जैसा इनपुट (सिर्फ़ concept दिखाने के लिए, कोई असली नुकसान नहीं) ----
$attacker_input = "search_term=hello --enable-dangerous-mode --set-admin=true";
$attacker_flags = fake_vulnerable_parser($attacker_input);

?>
<!DOCTYPE html>
<html lang="hi">
<head><meta charset="UTF-8"><title>Argument Injection Concept Demo</title>
<style>
  body{font-family:Arial;background:#1a1a2e;color:#eee;padding:24px;max-width:700px;margin:0 auto}
  .box{background:#16213e;padding:16px;border-radius:8px;margin:16px 0}
  .flag{color:#ffd166;font-family:monospace}
  .danger{color:#ff6b6b;font-weight:bold}
  code{background:#000;padding:2px 6px;border-radius:3px}
</style></head>
<body>
<h2>🎓 Argument Injection — सिर्फ़ Concept (कोई असली सिस्टम नहीं छुआ गया)</h2>

<div class="box">
  <h4>Normal यूज़र का इनपुट:</h4>
  <code><?= htmlspecialchars($normal_input) ?></code>
  <p>Parser ने पकड़े गए "flags":
    <?php if (empty($normal_flags)): ?>
      <span style="color:#8fdb8f">कोई नहीं (जैसा होना चाहिए ✅)</span>
    <?php else: foreach ($normal_flags as $f): ?>
      <span class="flag"><?= htmlspecialchars($f) ?></span>
    <?php endforeach; endif; ?>
  </p>
</div>

<div class="box">
  <h4>Attacker जैसा इनपुट (सिर्फ़ उदाहरण):</h4>
  <code><?= htmlspecialchars($attacker_input) ?></code>
  <p>Parser ने पकड़े गए "flags" (⚠️ यह नहीं होना चाहिए था):
    <?php foreach ($attacker_flags as $f): ?>
      <span class="flag danger"><?= htmlspecialchars($f) ?></span>
    <?php endforeach; ?>
  </p>
  <p style="font-size:14px;color:#aaa">
    असली PHP-CGI vulnerability में, ऐसे ही "flags" असली PHP settings बदल देते थे
    (जैसे <code>allow_url_include</code> चालू करना), जिससे आगे कोड चलाना मुमकिन हो जाता था।
    यहाँ यह सिर्फ़ एक array में दिख रहा है, कोई असली setting नहीं बदली — सिर्फ़ pattern दिखाने के लिए।
  </p>
</div>

<div class="box">
  <h4>✅ सही (सुरक्षित) तरीका कैसा होता:</h4>
  <p>यूज़र के input को कभी command/flag की तरह parse नहीं करना चाहिए — हमेशा सिर्फ़ "data" की
  तरह treat करना चाहिए, जैसे हमने <code>bind_param()</code> में SQL के लिए किया था। असली PHP ने
  इस समस्या को patch में ठीक किया — अब CGI mode में query string को कभी command-line argument
  नहीं माना जाता।</p>
</div>
</body></html>
