$(function () {
  var $form = $('#appForm');

  function setError($el, msg) {
    var $f = $el.closest('.field');
    $f.addClass('invalid').find('.error').text(msg);
  }
  function clearError($el) {
    $el.closest('.field').removeClass('invalid').find('.error').text('');
  }

  var rules = {
    fullname: function (v) { return /^[A-Za-z .'-]{3,60}$/.test(v) || 'Enter a valid name (letters only, min 3 chars).'; },
    email: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) || 'Enter a valid email address.'; },
    phone: function (v) { return /^[6-9]\d{9}$/.test(v) || 'Enter a valid 10-digit mobile number.'; },
    dob: function (v) {
      if (!v) return 'Select your date of birth.';
      return new Date(v) < new Date() || 'Date of birth cannot be in the future.';
    },
    address: function (v) { return v.length >= 5 || 'Enter your address.'; },
    city: function (v) { return v.length >= 2 || 'Enter your city.'; },
    state: function (v) { return v !== '' || 'Select a state.'; },
    pincode: function (v) { return /^\d{6}$/.test(v) || 'PIN code must be 6 digits.'; },
    course: function (v) { return v !== '' || 'Select a course.'; },
    qualification: function (v) { return v !== '' || 'Select your qualification.'; },
    percentage: function (v) { return (v !== '' && v >= 0 && v <= 100) || 'Enter a value between 0 and 100.'; },
    statement: function (v) { return v.length >= 20 || 'Write at least 20 characters.'; }
  };

  function validateField(name) {
    var $el = $form.find('[name="' + name + '"]');
    var res = rules[name]($.trim($el.val()));
    if (res !== true) { setError($el, res); return false; }
    clearError($el); return true;
  }

  // Live validation on blur / change
  $.each(rules, function (name) {
    $form.find('[name="' + name + '"]').on('blur change', function () { validateField(name); });
  });

  // Digits only for phone & pincode
  $('#phone, #pincode').on('input', function () { this.value = this.value.replace(/\D/g, ''); });

  // Character counter
  $('#statement').on('input', function () { $('#charCount').text(this.value.length); });

  // Age hint from DOB
  $('#dob').on('change', function () {
    var v = this.value;
    if (!v) return $('#ageHint').text('');
    var b = new Date(v), t = new Date();
    var age = t.getFullYear() - b.getFullYear();
    var m = t.getMonth() - b.getMonth();
    if (m < 0 || (m === 0 && t.getDate() < b.getDate())) age--;
    $('#ageHint').text(age >= 0 ? 'Age: ' + age + ' years' : '');
  });

  // Submit
  $form.on('submit', function (e) {
    var ok = true;
    $.each(rules, function (name) { if (!validateField(name)) ok = false; });

    var $g = $form.find('[name="gender"]');
    if (!$g.filter(':checked').length) { setError($g.first(), 'Select a gender.'); ok = false; }
    else clearError($g.first());

    var $d = $('#declare');
    if (!$d.is(':checked')) { setError($d, 'Please accept the declaration.'); ok = false; }
    else clearError($d);

    if (!ok) {
      e.preventDefault();
      $('html, body').animate({ scrollTop: $('.invalid').first().offset().top - 100 }, 300);
    }
  });

  $form.on('reset', function () {
    $('.field').removeClass('invalid').find('.error').text('');
    $('#charCount').text(0); $('#ageHint').text('');
  });
});
