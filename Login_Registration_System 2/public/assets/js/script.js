// Optional client-side helpers. The REAL validation is done in PHP.
(function () {
  var form = document.getElementById('authForm');
  if (!form) return;

  // Trim the email and prevent double submits (e.g. double-clicking the button).
  var submitted = false;
  form.addEventListener('submit', function (e) {
    var email = form.querySelector('#email');
    if (email) email.value = email.value.trim();
    if (submitted) { e.preventDefault(); return; }
    submitted = true;
  });

  // "Forgot password?" is shown in the design but password reset is outside this exam's scope.
  var forgot = document.getElementById('forgotLink');
  if (forgot) {
    forgot.addEventListener('click', function (e) {
      e.preventDefault();
      alert('Password reset is not available yet. Please contact the registrar.');
    });
  }
})();
