(function () {
  function closestForm(el) {
    while (el && el.tagName !== 'FORM') {
      el = el.parentNode;
    }
    return el;
  }

  function clearTips(form) {
    form.querySelectorAll('.wpcf7-not-valid-tip').forEach(function (tip) {
      tip.parentNode.removeChild(tip);
    });
    form.querySelectorAll('.wpcf7-not-valid').forEach(function (field) {
      field.classList.remove('wpcf7-not-valid');
    });
    form.classList.remove('invalid', 'sent', 'failed', 'spam', 'submitting');
  }

  function showResponse(form, data) {
    var output = form.querySelector('.wpcf7-response-output');
    if (!output) {
      return;
    }
    output.textContent = data.message || '';
    output.setAttribute('aria-hidden', 'false');
    if (data.status === 'mail_sent') {
      form.classList.add('sent');
    } else if (data.status === 'mail_failed') {
      form.classList.add('failed');
    } else if (data.status === 'spam') {
      form.classList.add('spam');
    } else {
      form.classList.add('invalid');
    }
  }

  document.addEventListener('submit', function (event) {
    var form = event.target;
    if (!form.classList || !form.classList.contains('wpcf7-form')) {
      return;
    }
    event.preventDefault();
    clearTips(form);
    form.classList.add('submitting');

    var data = new FormData(form);
    fetch(form.getAttribute('action'), {
      method: 'POST',
      body: data,
      credentials: 'same-origin'
    }).then(function (response) {
      return response.json();
    }).then(function (payload) {
      form.classList.remove('submitting');
      if (payload.invalid_fields && payload.invalid_fields.length) {
        payload.invalid_fields.forEach(function (item) {
          var field = form.querySelector('[name="' + item.field + '"], [name="' + item.field + '[]"]');
          if (field) {
            field.classList.add('wpcf7-not-valid');
            var tip = document.createElement('span');
            tip.className = 'wpcf7-not-valid-tip';
            tip.textContent = item.message;
            var wrap = field.closest('.wpcf7-form-control-wrap') || field.parentNode;
            wrap.appendChild(tip);
          }
        });
      }
      showResponse(form, payload);
      if (payload.status === 'mail_sent') {
        form.reset();
      }
    }).catch(function () {
      form.classList.remove('submitting');
      showResponse(form, {
        status: 'mail_failed',
        message: 'There was an error trying to send your message. Please try again later.'
      });
    });
  });
})();
