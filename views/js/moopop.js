(function () {
  function qs(sel, root) {
    return (root || document).querySelector(sel);
  }

  function showAlert(type, text) {
    var alertEl = qs('#moopopAlert');
    if (!alertEl) {
      return;
    }

    alertEl.classList.remove('d-none', 'alert-success', 'alert-danger');
    alertEl.classList.add(type === 'success' ? 'alert-success' : 'alert-danger');
    alertEl.textContent = text;
  }

  function setLoading(isLoading) {
    var btn = qs('#moopopSubmit');
    if (!btn) {
      return;
    }

    btn.disabled = isLoading;
  }

  document.addEventListener('click', function (e) {
    var btn = e.target && e.target.closest ? e.target.closest('[data-moopop-open]') : null;
    if (!btn) {
      return;
    }

    var modalEl = qs('#moopopModal');
    if (!modalEl) {
      return;
    }

    var sourceLabel = btn.getAttribute('data-moopop-source-label') || '';
    var sourceUrl = btn.getAttribute('data-moopop-source-url') || '';

    var sourceLabelInput = qs('#moopopSourceLabel');
    var sourceUrlInput = qs('#moopopSourceUrl');
    if (sourceLabelInput) {
      sourceLabelInput.value = sourceLabel;
    }
    if (sourceUrlInput) {
      sourceUrlInput.value = sourceUrl;
    }

    var alertEl = qs('#moopopAlert');
    if (alertEl) {
      alertEl.classList.add('d-none');
      alertEl.textContent = '';
    }

    // If the theme uses Bootstrap data attributes (data-bs-toggle), Bootstrap will open the modal.
    // Otherwise, try to open programmatically when available.
    var usesDataToggle = btn.hasAttribute('data-bs-toggle') || btn.hasAttribute('data-toggle');
    if (!usesDataToggle && window.bootstrap && window.bootstrap.Modal) {
      var modal = window.bootstrap.Modal.getOrCreateInstance(modalEl);
      modal.show();
    }
  });

  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form || form.id !== 'moopopForm') {
      return;
    }

    e.preventDefault();

    if (!window.moopop || !window.moopop.ajaxUrl) {
      showAlert('error', 'Missing configuration.');
      return;
    }

    setLoading(true);

    var fd = new FormData(form);

    fetch(window.moopop.ajaxUrl, {
      method: 'POST',
      credentials: 'same-origin',
      body: fd,
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
      },
    })
      .then(function (r) {
        return r.json();
      })
      .then(function (data) {
        if (data && data.success) {
          showAlert('success', data.message || 'OK');
          form.reset();
          return;
        }

        showAlert('error', (data && data.message) || 'Error');
      })
      .catch(function () {
        showAlert('error', 'Error');
      })
      .finally(function () {
        setLoading(false);
      });
  });
})();
