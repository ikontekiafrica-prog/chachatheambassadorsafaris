(function () {
  'use strict';

  function setFieldError(form, name, msg) {
    var input = form.querySelector('[name="' + name + '"]');
    var errEl = form.querySelector('[data-field-error="' + name + '"]');
    if (input) {
      if (msg) {
        input.classList.add('is-invalid');
        input.setAttribute('aria-invalid', 'true');
      } else {
        input.classList.remove('is-invalid');
        input.removeAttribute('aria-invalid');
      }
    }
    if (errEl) {
      errEl.textContent = msg || '';
      errEl.style.display = msg ? 'block' : 'none';
    }
  }

  function clearAllErrors(form) {
    Array.prototype.forEach.call(form.querySelectorAll('[name]'), function (el) {
      setFieldError(form, el.name, '');
    });
  }

  function validateBookingForm(form) {
    clearAllErrors(form);
    var valid = true;

    var pkgTitle = (form.querySelector('[name="package_title"]') || {}).value || '';
    var adults = parseInt((form.querySelector('[name="adults"]') || {}).value, 10);
    var kidsVal = (form.querySelector('[name="kids"]') || {}).value;
    var kids = kidsVal === '' ? 0 : parseInt(kidsVal, 10);
    var travelDate = ((form.querySelector('[name="travel_date"]') || {}).value || '').trim();
    var fullName = ((form.querySelector('[name="full_name"]') || {}).value || '').trim();
    var country = ((form.querySelector('[name="country"]') || {}).value || '').trim();
    var whatsapp = ((form.querySelector('[name="whatsapp"]') || {}).value || '').trim();
    var email = ((form.querySelector('[name="email"]') || {}).value || '').trim();

    if (!pkgTitle.trim()) {
      setFieldError(form, 'package_title', 'Please choose a tour package.');
      valid = false;
    }
    if (isNaN(adults) || adults < 1 || adults > 60) {
      setFieldError(form, 'adults', 'Enter at least 1 adult (1–60).');
      valid = false;
    }
    if (isNaN(kids) || kids < 0 || kids > 60) {
      setFieldError(form, 'kids', 'Enter 0 or more children.');
      valid = false;
    }

    var todayStr = new Date().toISOString().split('T')[0];
    if (!/^\d{4}-\d{2}-\d{2}$/.test(travelDate) || travelDate < todayStr) {
      setFieldError(form, 'travel_date', 'Select today or an upcoming travel date.');
      valid = false;
    }
    if (fullName.length < 2) {
      setFieldError(form, 'full_name', 'Enter your full name.');
      valid = false;
    }
    if (country.length < 2) {
      setFieldError(form, 'country', 'Enter your country.');
      valid = false;
    }
    var digits = whatsapp.replace(/\D/g, '');
    if (digits.length < 7 || digits.length > 20) {
      setFieldError(form, 'whatsapp', 'Include country code (e.g. +1 555 234 5678).');
      valid = false;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      setFieldError(form, 'email', 'Enter a valid email address.');
      valid = false;
    }
    return valid;
  }

  function formatUsd(n) {
    return '$' + Math.round(n).toLocaleString('en-US');
  }

  function initBookingLiveHelpers(form) {
    var box = form.querySelector('[data-unit-price]');
    var waBtn = form.querySelector('.js-wa-quick-book');
    var adultsEl = form.querySelector('[name="adults"]');
    var kidsEl = form.querySelector('[name="kids"]');
    var dateEl = form.querySelector('[name="travel_date"]');
    var pkgEl = form.querySelector('[name="package_title"]');

    function refresh() {
      var adults = Math.max(1, parseInt((adultsEl && adultsEl.value) || '2', 10) || 2);
      var kids = Math.max(0, parseInt((kidsEl && kidsEl.value) || '0', 10) || 0);
      var pkgName = ((pkgEl && pkgEl.value) || 'Custom Safari').trim();
      var dateVal = ((dateEl && dateEl.value) || '').trim();

      if (box) {
        var unit = parseFloat(box.getAttribute('data-unit-price') || '0') || 0;
        var billableUnits = adults + (kids * 0.5);
        var estTotal = unit * billableUnits;
        var estDeposit = estTotal * 0.30;
        var partyNode = box.querySelector('[data-est-party-label]');
        var totalNode = box.querySelector('[data-est-total]');
        var depNode = box.querySelector('[data-est-deposit]');
        if (partyNode) {
          partyNode.textContent = adults + ' adult' + (adults === 1 ? '' : 's') + (kids > 0 ? ' + ' + kids + ' kid' + (kids === 1 ? '' : 's') : '');
        }
        if (totalNode) totalNode.textContent = formatUsd(estTotal) + ' USD';
        if (depNode) depNode.textContent = formatUsd(estDeposit) + ' USD (30% later)';
      }

      if (waBtn) {
        var waBase = waBtn.getAttribute('data-wa-base') || '';
        if (waBase) {
          var msg = 'Hello Chacha Safaris! I am inquiring about "' + pkgName + '" for ' +
            adults + ' adult' + (adults === 1 ? '' : 's') +
            (kids > 0 ? ' and ' + kids + ' child' + (kids === 1 ? '' : 'ren') : '') +
            (dateVal ? ' starting around ' + dateVal : '') + '. Please share availability and quote.';
          waBtn.setAttribute('href', waBase + '?text=' + encodeURIComponent(msg));
        }
      }
    }

    [adultsEl, kidsEl, dateEl, pkgEl].forEach(function (el) {
      if (el) {
        el.addEventListener('input', refresh);
        el.addEventListener('change', refresh);
      }
    });
    refresh();
    return refresh;
  }

  document.addEventListener('DOMContentLoaded', function () {
    var forms = document.querySelectorAll('.js-booking-form');
    if (!forms.length) return;

    var ctxPromise = null;
    function ensureBookingContext() {
      var needsToken = Array.prototype.some.call(forms, function (f) {
        var tok = f.querySelector('[name="csrf_token"]');
        return tok && !tok.value;
      });
      if (!needsToken) return Promise.resolve();
      if (!ctxPromise) {
        var apiBase = (window.SAFARI_API_BASE || '/api').replace(/\/+$/, '');
        ctxPromise = fetch(apiBase + '/booking-context.php', {
          headers: { 'Accept': 'application/json' },
          credentials: 'same-origin'
        })
          .then(function (r) { return r.ok ? r.json() : null; })
          .then(function (ctx) {
            if (ctx && ctx.csrf_token) {
              Array.prototype.forEach.call(forms, function (f) {
                var tok = f.querySelector('[name="csrf_token"]');
                if (tok) tok.value = ctx.csrf_token;
              });
            }
          })
          .catch(function () {});
      }
      return ctxPromise;
    }

    ensureBookingContext();

    Array.prototype.forEach.call(forms, function (form) {
      var dateInput = form.querySelector('input[name="travel_date"]');
      if (dateInput && !dateInput.getAttribute('min')) {
        dateInput.setAttribute('min', new Date().toISOString().split('T')[0]);
      }
      var refreshLive = initBookingLiveHelpers(form);

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var feedback = form.querySelector('.js-booking-feedback');
        if (feedback) {
          feedback.style.display = 'none';
          feedback.className = 'js-booking-feedback';
          feedback.innerHTML = '';
        }

        if (!validateBookingForm(form)) {
          if (feedback) {
            feedback.className = 'js-booking-feedback alert alert-danger mt-3';
            feedback.textContent = 'Please check the highlighted required fields before submitting.';
            feedback.style.display = 'block';
          }
          return;
        }

        var btn = form.querySelector('button[type="submit"]');
        var origHtml = btn ? btn.innerHTML : '';
        if (btn) {
          btn.disabled = true;
          btn.innerHTML = '<span>Sending Booking Request...</span>';
        }

        ensureBookingContext()
          .then(function () {
            var formData = new FormData(form);
            return fetch(form.getAttribute('action'), {
              method: 'POST',
              body: formData,
              headers: { 'Accept': 'application/json' },
              credentials: 'same-origin'
            });
          })
          .then(function (res) {
            return res.json().then(function (data) {
              return { status: res.status, data: data };
            });
          })
          .then(function (resp) {
            var data = resp.data || {};
            if (data.ok) {
              if (feedback) {
                feedback.className = 'js-booking-feedback alert alert-success mt-3';
                feedback.innerHTML =
                  '<strong>Booking Inquiry Confirmed!</strong><br>' +
                  '<span>' + (data.message || 'Thank you! We will respond shortly.') + '</span>';
                feedback.style.display = 'block';
              }
              var keepPkgId = (form.querySelector('[name="package_id"]') || {}).value || '';
              var keepPkgTitle = (form.querySelector('[name="package_title"]') || {}).value || '';
              var keepCsrf = (form.querySelector('[name="csrf_token"]') || {}).value || '';
              form.reset();
              if (form.querySelector('[name="package_id"]')) form.querySelector('[name="package_id"]').value = keepPkgId;
              if (form.querySelector('[name="package_title"]')) form.querySelector('[name="package_title"]').value = keepPkgTitle;
              if (form.querySelector('[name="csrf_token"]')) form.querySelector('[name="csrf_token"]').value = keepCsrf;
              if (form.querySelector('[name="adults"]')) form.querySelector('[name="adults"]').value = '2';
              if (form.querySelector('[name="kids"]')) form.querySelector('[name="kids"]').value = '0';
              if (typeof refreshLive === 'function') refreshLive();
              if (feedback) feedback.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } else {
              if (data.errors) {
                Object.keys(data.errors).forEach(function (field) {
                  setFieldError(form, field, data.errors[field]);
                });
              }
              if (feedback) {
                feedback.className = 'js-booking-feedback alert alert-danger mt-3';
                feedback.textContent = data.message || 'Please fix the errors above and try again.';
                feedback.style.display = 'block';
              }
            }
          })
          .catch(function () {
            if (feedback) {
              feedback.className = 'js-booking-feedback alert alert-danger mt-3';
              feedback.textContent = 'Connection error. Please try again or reach us directly on WhatsApp.';
              feedback.style.display = 'block';
            }
          })
          .finally(function () {
            if (btn) {
              btn.disabled = false;
              btn.innerHTML = origHtml;
            }
          });
      });
    });
  });
})();
