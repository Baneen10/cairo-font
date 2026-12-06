<?php
// New account page (/login/signup.php) - core form untouched.
// Official settings (set_config) + a small script in core additionalhtmlfooter (marked block, signup page only).
//   php signup_form.php            -> save old values (first run only) + apply (safe to re-run)
//   php signup_form.php rollback   -> old settings back + script removed
// Changes:
//   1. allcountrycodes = 22 Arab League countries + Turkey + Iran (whole site)
//   2. country (default) = IQ
//   3. Signup page script: order first name, second name, username, country, city, password, confirm password, email;
//      "الاسم الأخير" -> "الاسم الثاني" (this page only); country list Iraq + neighbours first + search box;
//      password rules inside the field + live checklist; confirm-password check; email once (email2 auto-filled).
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const B_START = '<!-- MISHKAT SIGNUP START -->';
const B_END = '<!-- MISHKAT SIGNUP END -->';
const COUNTRIES = 'IQ,KW,SA,JO,SY,TR,IR,AE,BH,DZ,DJ,SD,SO,OM,PS,QA,KM,LB,LY,EG,MA,MR,TN,YE';
$oldfile = __DIR__ . '/signup_form_old_values.json';

function strip_block(string $html): string {
    return preg_replace('/\n?' . preg_quote(B_START, '/') . '.*?' . preg_quote(B_END, '/') . '\n?/s', '', $html);
}

if (($argv[1] ?? '') === 'rollback') {
    $old = json_decode(file_get_contents($oldfile), true);
    set_config('allcountrycodes', $old['allcountrycodes']);
    set_config('country', $old['country']);
    set_config('additionalhtmlfooter', strip_block((string)$CFG->additionalhtmlfooter));
    exit("Signup form rolled back.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'allcountrycodes' => (string)($CFG->allcountrycodes ?? ''),
        'country' => (string)($CFG->country ?? ''), 'additionalhtmlfooter' => $CFG->additionalhtmlfooter],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old values saved\n";
}

// 1 + 2. Official settings.
$valid = get_string_manager()->get_list_of_countries(true);
$codes = array_values(array_filter(explode(',', COUNTRIES), fn($c) => isset($valid[$c])));
set_config('allcountrycodes', implode(',', $codes));
set_config('country', 'IQ');
echo "countries (" . count($codes) . "): " . implode(',', $codes) . "\n";

// 3. Signup page script.
$js = <<<'HTML'
<style>
#page-login-signup .mr-country-search { width: 100%; margin: 0 0 6px; border: 1px solid #ddd5c4; border-radius: 10px; padding: 6px 12px; }
#page-login-signup .mr-pw-rules { list-style: none; padding: 0; margin: 6px 0 0; width: 100%; font-size: 13px; display: none; }
#page-login-signup .mr-pw-rules.show { display: block; }
#page-login-signup .mr-pw-rules li { color: #b42318; line-height: 1.8; }
#page-login-signup .mr-pw-rules li::before { content: "✗"; display: inline-block; width: 18px; font-weight: 700; }
#page-login-signup .mr-pw-rules li.ok { color: #0f5132; }
#page-login-signup .mr-pw-rules li.ok::before { content: "✓"; }
#page-login-signup #id_password::placeholder { font-size: 13px; }
#page-login-signup .mr-pw2-error { color: #b42318; font-size: 13px; width: 100%; margin-top: 4px; display: none; }
</style>
<script>
(function () {
    if (!document.body || document.body.id !== "page-login-signup") { return; }
    var get = function (id) { return document.getElementById("fitem_id_" + id); };
    var user = get("username"), pw = document.getElementById("id_password");
    if (!user || !pw || document.getElementById("fitem_id_password2")) { return; }
    var form = pw.form;

    /* --- confirm password field (not sent to the server; checked here) --- */
    var pwItem = get("password");
    var pw2Item = pwItem.cloneNode(true);
    pw2Item.id = "fitem_id_password2";
    var lab = pw2Item.querySelector("label");
    lab.id = "id_password2_label"; lab.setAttribute("for", "id_password2"); lab.textContent = "تأكيد كلمة المرور";
    var pw2 = pw2Item.querySelector("input");
    pw2.id = "id_password2"; pw2.removeAttribute("name"); pw2.value = ""; pw2.placeholder = "أعد كتابة كلمة المرور";
    var fb = pw2Item.querySelector(".invalid-feedback"); if (fb) { fb.id = "id_error_password2"; fb.textContent = ""; }
    var err = document.createElement("div"); err.className = "mr-pw2-error"; err.textContent = "كلمتا المرور غير متطابقتين.";
    pw2.parentNode.appendChild(err);

    /* --- password rules inside the field + live checklist --- */
    pw.placeholder = "8 أحرف على الأقل: حرف كبير وصغير ورقم ورمز مثل * أو #";
    var rules = [
        ["8 أحرف على الأقل", function (v) { return v.length >= 8; }],
        ["حرف كبير (A-Z)", function (v) { return /[A-Z]/.test(v); }],
        ["حرف صغير (a-z)", function (v) { return /[a-z]/.test(v); }],
        ["رقم (0-9)", function (v) { return /[0-9]/.test(v); }],
        ["رمز مثل * أو - أو #", function (v) { return /[^A-Za-z0-9]/.test(v); }]
    ];
    var ul = document.createElement("ul"); ul.className = "mr-pw-rules";
    rules.forEach(function (r) { var li = document.createElement("li"); li.textContent = r[0]; ul.appendChild(li); });
    pw.parentNode.insertBefore(ul, pw.nextSibling);
    var check = function () {
        var v = pw.value;
        ul.classList.toggle("show", v.length > 0);
        rules.forEach(function (r, i) { ul.children[i].classList.toggle("ok", r[1](v)); });
        if (pw2.value) { err.style.display = pw2.value === v ? "none" : "block"; }
    };
    pw.addEventListener("input", check);
    pw2.addEventListener("input", function () { err.style.display = (pw2.value && pw2.value !== pw.value) ? "block" : "none"; });
    var info = get("passwordpolicyinfo"); if (info) { info.style.display = "none"; }

    /* --- email once: the confirmation field is hidden and filled automatically --- */
    var em = document.getElementById("id_email"), em2 = document.getElementById("id_email2");
    if (em && em2) {
        var sync = function () { em2.value = em.value; };
        em.addEventListener("input", sync); em.addEventListener("change", sync); sync();
        get("email2").style.display = "none";
    }

    /* --- "الاسم الأخير" -> "الاسم الثاني" (this page only) --- */
    var ln = document.getElementById("id_lastname_label"); if (ln) { ln.textContent = "الاسم الثاني"; }

    /* --- countries: Iraq + neighbours first, then the rest; search box --- */
    var sel = document.getElementById("id_country");
    if (sel) {
        var first = ["IQ", "KW", "SA", "JO", "SY", "TR", "IR"];
        /* the rest: Arabic alphabetical order, ignoring a leading "ال" */
        var key = function (t) { return t.replace(/^(ال|إل)/, "").replace(/[أإآ]/g, "ا"); };
        Array.prototype.slice.call(sel.options)
            .filter(function (op) { return op.value && first.indexOf(op.value) === -1; })
            .sort(function (a, b) { return key(a.text).localeCompare(key(b.text), "ar"); })
            .forEach(function (op) { sel.appendChild(op); });
        for (var i = first.length - 1; i >= 0; i--) {
            var o = sel.querySelector('option[value="' + first[i] + '"]');
            if (o) { sel.insertBefore(o, sel.options[1] || null); }
        }
        if (!sel.value) { sel.value = "IQ"; }
        var norm = function (s) { return s.replace(/[أإآ]/g, "ا").replace(/ة/g, "ه").replace(/ى/g, "ي").toLowerCase(); };
        var search = document.createElement("input");
        search.type = "search"; search.className = "mr-country-search"; search.placeholder = "ابحث عن الدولة...";
        search.setAttribute("aria-label", "ابحث عن الدولة");
        sel.parentNode.insertBefore(search, sel);
        search.addEventListener("input", function () {
            var q = norm(search.value.trim()), match = null, n = 0;
            Array.prototype.forEach.call(sel.options, function (op) {
                if (!op.value) { return; }
                var hit = !q || norm(op.text).indexOf(q) !== -1;
                op.hidden = !hit;
                if (hit) { n++; if (!match) { match = op; } }
            });
            if (q && match) { sel.value = match.value; }
        });
    }

    /* --- order --- */
    var order = ["firstname", "lastname", "username", "country", "city", "password", "password2", "email"];
    var items = order.map(function (id) { return id === "password2" ? pw2Item : get(id); }).filter(Boolean);
    var marker = document.createElement("div");
    user.parentNode.insertBefore(marker, user);
    items.forEach(function (it) { marker.parentNode.insertBefore(it, marker); });
    marker.parentNode.removeChild(marker);

    /* --- on submit: email copied, passwords must match (Cancel is never blocked) --- */
    form.addEventListener("submit", function (e) {
        var btn = e.submitter;
        if (btn && btn.name === "cancel") { return; }
        if (em && em2) { em2.value = em.value; }
        if (pw2.value !== pw.value) {
            e.preventDefault(); e.stopImmediatePropagation();
            err.style.display = "block"; pw2.focus();
        }
    }, true);
})();
</script>
HTML;
$block = B_START . "\n" . $js . "\n" . B_END;
$foot = strip_block((string)$CFG->additionalhtmlfooter);
set_config('additionalhtmlfooter', rtrim($foot) . "\n" . $block . "\n");
echo "Signup form applied.\n";
