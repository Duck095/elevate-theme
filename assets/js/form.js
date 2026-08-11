/**
 * Elevate PT - Form Validation & Submission
 * Handles: validation, honeypot, AJAX submit, success/error states
 */

(function () {
  'use strict';

  // ── Email validation regex ────────────────────────
  var EMAIL_REGEX = /^[a-zA-Z0-9.!#$%&'*+\/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/;

  // ── Initialize all forms on the page ──────────────
  var forms = document.querySelectorAll('.contact-form');

  forms.forEach(function (form) {
    initForm(form);
  });

  function initForm(form) {
    var submitBtn = form.querySelector('[type="submit"]');
    var successEl = form.nextElementSibling; // .form__success should be the next sibling

    form.addEventListener('submit', function (e) {
      e.preventDefault();

      // Clear previous errors
      clearErrors(form);

      // Validate
      var errors = validateForm(form);

      if (Object.keys(errors).length > 0) {
        showErrors(form, errors);
        // Focus first error field
        var firstErrorField = form.querySelector('.error');
        if (firstErrorField) firstErrorField.focus();
        return;
      }

      // Check honeypot
      var honeypot = form.querySelector('[name="website_url"]');
      if (honeypot && honeypot.value) {
        // Silently fail for bots
        showSuccess(form, successEl);
        return;
      }

      // Disable button
      var originalText = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span style="display:inline-flex;align-items:center;gap:8px;">Sending<span class="btn-spinner"></span></span>';

      // Submit via AJAX
      var formData = new FormData(form);

      // Check if WordPress AJAX is available
      var ajaxUrl = (typeof elevateAjax !== 'undefined') ? elevateAjax.ajaxurl : null;

      if (ajaxUrl) {
        // WordPress AJAX submission
        fetch(ajaxUrl, {
          method: 'POST',
          body: formData,
          credentials: 'same-origin',
        })
          .then(function (response) { return response.json(); })
          .then(function (data) {
            if (data.success) {
              showSuccess(form, successEl);
            } else if (data.data && data.data.errors) {
              showErrors(form, data.data.errors);
              submitBtn.disabled = false;
              submitBtn.innerHTML = originalText;
            } else {
              alert(data.data?.message || 'Something went wrong. Please try again.');
              submitBtn.disabled = false;
              submitBtn.innerHTML = originalText;
            }
          })
          .catch(function () {
            alert('Network error. Please check your connection and try again.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
          });
      } else {
        // Demo mode - log to console and show success
        console.log('── Elevate PT Form Submission (Demo Mode) ──');
        var entries = {};
        formData.forEach(function (value, key) {
          if (key !== 'website_url') entries[key] = value;
        });
        console.table(entries);
        console.log('── In production, this would be sent to the server ──');

        // Simulate delay
        setTimeout(function () {
          showSuccess(form, successEl);
        }, 800);
      }
    });

    // Real-time validation on blur
    form.querySelectorAll('.form__input, .form__select, .form__textarea').forEach(function (input) {
      input.addEventListener('blur', function () {
        var group = input.closest('.form__group');
        if (group && group.classList.contains('has-error')) {
          // Re-validate this field
          var fieldErrors = validateField(input);
          if (!fieldErrors) {
            group.classList.remove('has-error');
            input.classList.remove('error');
          }
        }
      });

      // Clear error on input
      input.addEventListener('input', function () {
        var group = input.closest('.form__group');
        if (group && group.classList.contains('has-error')) {
          group.classList.remove('has-error');
          input.classList.remove('error');
        }
      });
    });

    // Checkbox validation
    form.querySelectorAll('.form__checkbox').forEach(function (checkbox) {
      checkbox.addEventListener('change', function () {
        var group = checkbox.closest('.form__group');
        if (group && group.classList.contains('has-error') && checkbox.checked) {
          group.classList.remove('has-error');
        }
      });
    });
  }

  // ── Validation ────────────────────────────────────
  function validateForm(form) {
    var errors = {};

    // Required text/email inputs
    form.querySelectorAll('[required]').forEach(function (field) {
      var error = validateField(field);
      if (error) {
        errors[field.name || field.id] = error;
      }
    });

    return errors;
  }

  function validateField(field) {
    var value = field.value.trim();
    var type = field.type;
    var tagName = field.tagName.toLowerCase();

    // Checkbox
    if (type === 'checkbox') {
      if (field.required && !field.checked) {
        return 'This field is required.';
      }
      return null;
    }

    // Required check
    if (field.required && !value) {
      return getFieldLabel(field) + ' is required.';
    }

    // Email format
    if (type === 'email' && value && !EMAIL_REGEX.test(value)) {
      return 'Please enter a valid email address.';
    }

    // Select
    if (tagName === 'select' && field.required && !value) {
      return 'Please select an option.';
    }

    return null;
  }

  function getFieldLabel(field) {
    var label = field.closest('.form__group')?.querySelector('.form__label');
    if (label) {
      return label.textContent.replace('*', '').trim();
    }
    return 'This field';
  }

  // ── Error Display ─────────────────────────────────
  function showErrors(form, errors) {
    for (var key in errors) {
      var field = form.querySelector('[name="' + key + '"]') || form.querySelector('#' + key);
      if (!field) continue;

      var group = field.closest('.form__group');
      if (!group) continue;

      group.classList.add('has-error');
      field.classList.add('error');

      var errorEl = group.querySelector('.form__error');
      if (errorEl) {
        errorEl.textContent = errors[key];
      }
    }
  }

  function clearErrors(form) {
    form.querySelectorAll('.has-error').forEach(function (group) {
      group.classList.remove('has-error');
    });
    form.querySelectorAll('.error').forEach(function (field) {
      field.classList.remove('error');
    });
  }

  // ── Success State ─────────────────────────────────
  function showSuccess(form, successEl) {
    form.style.display = 'none';
    if (successEl && successEl.classList.contains('form__success')) {
      successEl.classList.add('active');
    }

    // Scroll to success message
    if (successEl) {
      successEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  }

})();
