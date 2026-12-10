/**
 * KSMB The Royal Retreat - Enquiry Form Validation & PHP Backend Integration
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var forms = document.querySelectorAll('.js-enquiry-form');
        if (!forms.length) {
            return;
        }

        forms.forEach(function (form) {
            bindLiveValidation(form);

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                handleFormSubmit(form);
            });
        });
    });

    function bindLiveValidation(form) {
        var inputs = form.querySelectorAll('input, select');
        inputs.forEach(function (el) {
            var evt = el.type === 'checkbox' || el.tagName === 'SELECT' ? 'change' : 'input';
            el.addEventListener(evt, function () {
                clearFieldError(el);
            });
        });
    }

    function clearFieldError(input) {
        input.removeAttribute('aria-invalid');
        var wrapper = input.closest('.form-field');
        if (!wrapper) {
            return;
        }
        var err = wrapper.querySelector('.field-error');
        if (err) {
            err.textContent = '';
        }
    }

    function setFieldError(input, message) {
        input.setAttribute('aria-invalid', 'true');
        var wrapper = input.closest('.form-field');
        if (!wrapper) {
            return;
        }
        var err = wrapper.querySelector('.field-error');
        if (err) {
            err.textContent = message;
        }
    }

    function normalizeIndianMobile(raw) {
        var digits = String(raw || '').replace(/\D+/g, '');
        if (digits.length === 12 && digits.indexOf('91') === 0) {
            digits = digits.slice(2);
        } else if (digits.length === 11 && digits.indexOf('0') === 0) {
            digits = digits.slice(1);
        }
        return digits;
    }

    function validateForm(form) {
        var isValid = true;
        var firstInvalid = null;

        var nameEl = form.querySelector('[name="full_name"]');
        var phoneEl = form.querySelector('[name="mobile_number"]');
        var emailEl = form.querySelector('[name="email"]');
        var configEl = form.querySelector('[name="configuration"]');
        var typeEl = form.querySelector('[name="enquiry_type"]');
        var timelineEl = form.querySelector('[name="purchase_timeline"]');
        var consentEl = form.querySelector('[name="consent"]');

        if (nameEl) {
            var nameVal = nameEl.value.trim();
            if (nameVal.length < 2) {
                setFieldError(nameEl, 'Please enter your full name (at least 2 characters).');
                isValid = false;
                firstInvalid = firstInvalid || nameEl;
            } else {
                clearFieldError(nameEl);
            }
        }

        if (phoneEl) {
            var normalized = normalizeIndianMobile(phoneEl.value);
            if (!/^[6-9]\d{9}$/.test(normalized)) {
                setFieldError(phoneEl, 'Please enter a valid 10-digit Indian mobile number.');
                isValid = false;
                firstInvalid = firstInvalid || phoneEl;
            } else {
                clearFieldError(phoneEl);
            }
        }

        if (emailEl && emailEl.value.trim() !== '') {
            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(emailEl.value.trim())) {
                setFieldError(emailEl, 'Please enter a valid email address.');
                isValid = false;
                firstInvalid = firstInvalid || emailEl;
            } else {
                clearFieldError(emailEl);
            }
        }

        if (configEl && configEl.type !== 'hidden' && !configEl.value) {
            setFieldError(configEl, 'Please select a preferred configuration.');
            isValid = false;
            firstInvalid = firstInvalid || configEl;
        }

        if (typeEl && typeEl.type !== 'hidden' && !typeEl.value) {
            setFieldError(typeEl, 'Please select an enquiry type.');
            isValid = false;
            firstInvalid = firstInvalid || typeEl;
        }

        if (timelineEl && timelineEl.type !== 'hidden' && !timelineEl.value) {
            setFieldError(timelineEl, 'Please select a purchase timeline.');
            isValid = false;
            firstInvalid = firstInvalid || timelineEl;
        }

        if (consentEl && !consentEl.checked) {
            setFieldError(consentEl, 'Please accept the Privacy Policy consent to proceed.');
            isValid = false;
            firstInvalid = firstInvalid || consentEl;
        } else if (consentEl) {
            clearFieldError(consentEl);
        }

        if (firstInvalid) {
            firstInvalid.focus();
        }

        return isValid;
    }

    function showFeedback(form, isError, textMessage) {
        var box = form.querySelector('.form-feedback');
        if (!box) {
            return;
        }
        box.classList.toggle('is-error', Boolean(isError));
        box.textContent = textMessage;
        box.hidden = false;
    }

    function applyServerFieldErrors(form, fieldErrors) {
        if (!fieldErrors || typeof fieldErrors !== 'object') {
            return;
        }
        Object.keys(fieldErrors).forEach(function (fieldName) {
            var input = form.querySelector('[name="' + fieldName + '"]');
            if (input) {
                setFieldError(input, String(fieldErrors[fieldName]));
            }
        });
    }

    function handleFormSubmit(form) {
        if (form.dataset.submitting === 'true') {
            return;
        }
        if (!validateForm(form)) {
            return;
        }

        if (window.RoyalRetreatTracking) {
            window.RoyalRetreatTracking.populateFormFields(form);
        }

        var submitBtn = form.querySelector('button[type="submit"]');
        var endpoint = form.getAttribute('action') || document.body.getAttribute('data-form-endpoint') || 'api/submit-enquiry.php';
        var formData = new FormData(form);
        var originalText = submitBtn ? submitBtn.textContent : '';

        form.dataset.submitting = 'true';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'SUBMITTING...';
        }

        fetch(endpoint, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
            .then(function (response) {
                return response.text().then(function (text) {
                    var parsed = null;
                    try {
                        parsed = JSON.parse(text);
                    } catch (e) {
                        parsed = null;
                    }
                    return { ok: response.ok, status: response.status, data: parsed };
                });
            })
            .then(function (result) {
                if (result.ok && result.data && result.data.success) {
                    var target = result.data.redirect_url || 'thank-you.php';
                    showFeedback(form, false, result.data.message || 'Thank you. Redirecting to confirmation...');
                    form.reset();
                    window.location.href = target;
                    return;
                }

                if (result.data && result.data.errors) {
                    applyServerFieldErrors(form, result.data.errors);
                }

                var msg = (result.data && result.data.message)
                    ? result.data.message
                    : 'Unable to submit your enquiry right now. Please try again or call our advisory desk.';
                showFeedback(form, true, msg);
            })
            .catch(function () {
                showFeedback(form, true, 'Connection issue while submitting your enquiry. Please try again or call our advisory desk directly.');
            })
            .finally(function () {
                form.dataset.submitting = 'false';
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            });
    }
})();
