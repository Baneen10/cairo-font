<?php
// Eye button inside the two password fields of the signup page («حساب مشترك جديد», /login/signup.php):
// click -> show the password, click again -> hide it. Display only: the form is sent exactly as before.
// The button sits over the field (absolute position) so the field, its rules list and its error message stay
// siblings as Moodle and the signup-form script expect.
// A marked block in core additionalhtmlfooter (styles + script); core and theme files untouched.
//   php signup_eye.php            -> save old value (first run only) + apply (safe to re-run)
//   php signup_eye.php rollback   -> block removed
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

const B_START = '<!-- MISHKAT SIGNUP-EYE START -->';
const B_END = '<!-- MISHKAT SIGNUP-EYE END -->';
$oldfile = __DIR__ . '/signup_eye_old_value.json';

function strip_block(string $html): string {
    return preg_replace('/\n?' . preg_quote(B_START, '/') . '.*?' . preg_quote(B_END, '/') . '\n?/s', '', $html);
}

if (($argv[1] ?? '') === 'rollback') {
    set_config('additionalhtmlfooter', strip_block((string)$CFG->additionalhtmlfooter));
    exit("Signup eye rolled back.\n");
}

if (!file_exists($oldfile)) {
    file_put_contents($oldfile, json_encode(['saved_at' => date('c'), 'additionalhtmlfooter' => $CFG->additionalhtmlfooter],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo "old value saved\n";
}

$html = <<<'HTML'
<style>
#page-login-signup .mishkat-eye-host { position: relative; }
#page-login-signup input.mishkat-eye-field { padding-inline-end: 46px; }
#page-login-signup .mishkat-eye {
    position: absolute; z-index: 2; width: 36px; height: 36px; padding: 0;
    display: inline-flex; align-items: center; justify-content: center;
    background: transparent; border: 0; border-radius: 8px; color: #0f5132; cursor: pointer;
}
#page-login-signup .mishkat-eye:hover, #page-login-signup .mishkat-eye:focus-visible {
    color: #c39237; background: rgba(195, 146, 55, .12); outline: none;
}
#page-login-signup .mishkat-eye svg { width: 22px; height: 22px; display: block; }
#page-login-signup .mishkat-eye .eye-off { display: none; }
#page-login-signup .mishkat-eye[aria-pressed="true"] .eye-on { display: none; }
#page-login-signup .mishkat-eye[aria-pressed="true"] .eye-off { display: block; }
</style>
<script>
(function () {
    if (document.body.id !== "page-login-signup") { return; }
    var ICON = '<svg class="eye-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>'
        + '<svg class="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 19c-7 0-11-7-11-7a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 7 11 7a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
    ["id_password", "id_password2"].forEach(function (id) {
        var input = document.getElementById(id);
        if (!input || input.getAttribute("data-mishkat-eye")) { return; }
        input.setAttribute("data-mishkat-eye", "1");
        var host = input.parentElement;
        host.classList.add("mishkat-eye-host");
        input.classList.add("mishkat-eye-field");
        var btn = document.createElement("button");
        btn.type = "button";
        btn.className = "mishkat-eye";
        btn.setAttribute("aria-pressed", "false");
        btn.setAttribute("aria-label", "إظهار كلمة المرور");
        btn.setAttribute("aria-controls", id);
        btn.innerHTML = ICON;
        host.appendChild(btn);
        function place() {
            // At the end side of the field (left in Arabic), vertically centred on it.
            var rtl = getComputedStyle(input).direction === "rtl";
            btn.style.top = (input.offsetTop + (input.offsetHeight - 36) / 2) + "px";
            btn.style.left = rtl ? (input.offsetLeft + 5) + "px" : (input.offsetLeft + input.offsetWidth - 41) + "px";
        }
        place();
        window.addEventListener("resize", place);
        if (window.ResizeObserver) { new ResizeObserver(place).observe(host); }
        btn.addEventListener("click", function () {
            var show = input.type === "password";
            var pos = input.selectionStart;
            input.type = show ? "text" : "password";
            btn.setAttribute("aria-pressed", show ? "true" : "false");
            btn.setAttribute("aria-label", show ? "إخفاء كلمة المرور" : "إظهار كلمة المرور");
            input.focus();
            try { if (pos !== null) { input.setSelectionRange(pos, pos); } } catch (e) {}
        });
        // Always send the form with the field hidden again (nothing changes in what is sent).
        if (input.form) {
            input.form.addEventListener("submit", function () {
                input.type = "password";
                btn.setAttribute("aria-pressed", "false");
                btn.setAttribute("aria-label", "إظهار كلمة المرور");
            });
        }
    });
})();
</script>
HTML;
$block = B_START . "\n" . $html . "\n" . B_END;
set_config('additionalhtmlfooter', rtrim(strip_block((string)$CFG->additionalhtmlfooter)) . "\n" . $block . "\n");
echo "Signup eye applied.\n";
