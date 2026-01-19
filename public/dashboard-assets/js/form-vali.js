/**
 * TARA Bay Form Validator
 * A centralized, reusable form validation system for Laravel Blade templates
 *
 * Features:
 * - Real-time validation (on input/blur events)
 * - Consistent error display with icons
 * - Easy to implement with data attributes
 * - Reusable across the entire project
 * - Works with existing form styling
 */

class TaraFormValidator {
  constructor() {
    this.validators = {
      required: (value) => value.trim() !== "",
      email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
      phone: (value) => {
        const cleanPhone = value.replace(/\D/g, "");
        return cleanPhone.length >= 8 && cleanPhone.length <= 15;
      },
      saudiPhone: (value) => {
        const clean = value.replace(/\D/g, "");
        // Accepts 9 digits starting with 5 or 10 digits starting with 05
        return /^0?5\d{8}$/.test(clean);
      },
      equalTo: (value, target) => value === document.querySelector(`[name="${target}"]`).value,
      minLength: (value, min) => value.length >= parseInt(min),
      maxLength: (value, max) => value.length <= parseInt(max),
      min: (value, min) => parseFloat(value) >= parseFloat(min),
      max: (value, max) => parseFloat(value) <= parseFloat(max),
      numeric: (value) => /^\d+$/.test(value),
      alphanumeric: (value) => /^[a-zA-Z0-9\u0600-\u06FF\s]+$/.test(value),
      password: (value) => value.length >= 6,
      passwordStrong: (value) => value.length >= 6,
      url: (value) => {
        try {
          new URL(value);
          return true;
        } catch {
          return false;
        }
      },
      regex: (value, pattern) => {
        try {
          const regex = new RegExp(pattern);
          const v = (value || '').trim();
          return regex.test(v);
        } catch {
          return false;
        }
      },
      saudiMobile: (value) => {
        const clean = (value || '').replace(/\D/g, '');
        return /^0?5\d{8}$/.test(clean);
      },
      saudiCR: (value) => /^\d{10}$/.test((value || '').trim()),
      saudiVAT: (value) => /^3\d{14}$/.test((value || '').trim()),
      baladiyaLicense: (value) => /^\d{8,12}$/.test((value || '').trim()),
      accountNumber: (value) => /^\d{8,20}$/.test((value || '').trim()),
      saudiIBAN: (value) => /^SA\d{22}$/.test((value || '').trim()),
      afterField: (value, target, inputEl) => {
        if (!value || !target) return true;
        const other = document.querySelector(`[name="${target}"]`);
        if (!other || !other.value) return true;
        try {
          return new Date(value) > new Date(other.value);
        } catch { return true; }
      },
      inList: (value, list, inputEl) => {
        if (!list) return true;
        const allowed = ('' + list).split(',').map(v => v.trim());
        if (inputEl && inputEl.tagName === 'SELECT' && inputEl.multiple) {
          const selected = Array.from(inputEl.selectedOptions).map(o => o.value);
          if (!selected.length) return true;
          return selected.every(v => allowed.includes(v));
        }
        if (!value) return true;
        return allowed.includes(value);
      },
    };

    this.messages = {
      required: "هذا الحقل مطلوب",
      email: "البريد الإلكتروني غير صالح",
      phone: "رقم الجوال غير صالح (يجب أن يكون بين 8-15 رقم)",
      saudiPhone: "رقم الجوال غير صالح، يجب أن يبدأ بـ 5 أو 05",
      minLength: "يجب أن يكون {min} أحرف على الأقل",
      maxLength: "يجب أن يكون أقل من {max} حرف",
      min: "القيمة يجب أن تكون {min} على الأقل",
      max: "القيمة يجب أن تكون {max} على الأكثر",
      numeric: "يجب أن يحتوي على أرقام فقط",
      alphanumeric: "يجب أن يحتوي على أحرف وأرقام فقط",
      password: "كلمة المرور يجب أن تكون 6 أحرف على الأقل",
      passwordStrong:
        "كلمه المرور يجب ان تكون 6 أرقام أو حروف علي الأقل",
      url: "الرابط غير صالح",
      equalTo: "القيمتان غير متطابقتان",
      regex: "التنسيق غير صحيح",
      match: "القيمتان غير متطابقتان",
      saudiMobile: "رقم الجوال يجب أن يبدأ بـ 5 أو 05 ويتكون من 9 أو 10 أرقام",
      saudiCR: "رقم السجل التجاري يجب أن يكون 10 أرقام",
      saudiVAT: "الرقم الضريبي يجب أن يكون 15 رقماً ويبدأ بالرقم 3",
      baladiyaLicense: "رقم رخصة البلدية يجب أن يكون بين 8 و 12 رقماً",
      accountNumber: "رقم الحساب يجب أن يكون بين 8 و 20 رقماً",
      saudiIBAN: "رقم الآيبان يجب أن يبدأ بـ SA ويكون مكوناً من 24 حرفاً",
      afterField: "التاريخ يجب أن يكون بعد التاريخ السابق",
      inList: "اختيار غير صالح",
    };

    this.init();
  }

  init() {
    // Auto-initialize forms with data-validate attribute
    // Check if DOM is already loaded (in case script loads after DOMContentLoaded)
    if (document.readyState === 'loading') {
      document.addEventListener("DOMContentLoaded", () => {
        this.initializeForms();
      });
    } else {
      // DOM is already loaded, initialize immediately
      this.initializeForms();
    }
  }

  initializeForms() {
    const forms = document.querySelectorAll("[data-validate]");
    forms.forEach((form) => this.initializeForm(form));
  }

  initializeForm(form) {
    // Support both data-rules and data-validation attributes
    const inputs = form.querySelectorAll("[data-rules], [data-validation]");

    inputs.forEach((input) => {
      // Add real-time validation
      input.addEventListener("blur", () => {
        this.validateField(input);
        this.updateSubmitButton(form);
      });
      input.addEventListener("input", () => {
        // Debounce input validation
        clearTimeout(input.validationTimeout);
        input.validationTimeout = setTimeout(() => {
          this.validateField(input);
          this.updateSubmitButton(form);
        }, 300);
      });
    });

    // Add form submission validation
    form.addEventListener("submit", (e) => {
      if (!this.validateForm(form)) {
        e.preventDefault();
        e.stopPropagation();
      }
    });

    // Initial submit button state check
    this.updateSubmitButton(form);
  }



  validateField(input) {
    // Support both data-rules and data-validation attributes
    const rulesAttr = input.getAttribute("data-rules") || input.getAttribute("data-validation");
    if (!rulesAttr) {
      return true;
    }

    const rules = rulesAttr.split("|");
    // Support both data-message and data-validation-error-msg attributes
    const customMessage = input.getAttribute("data-message") || input.getAttribute("data-validation-error-msg");

    // Parse custom messages JSON if available
    let customMessages = {};
    const customMessagesAttr = input.getAttribute("data-messages");
    if (customMessagesAttr) {
      try {
        customMessages = JSON.parse(customMessagesAttr);
      } catch (e) {
        console.warn('Failed to parse data-messages attribute:', e);
      }
    }

    const isRequired = rules.includes("required");

    // Get value - handle checkboxes differently
    let value;
    let isEmpty;

    if (input.type === "checkbox" || input.type === "radio") {
      value = input.checked;
      isEmpty = !input.checked;
    } else {
      // intlTelInput updates the input.value, so we can use it directly
      value = input.value || "";
      isEmpty = value.trim() === "";
    }

    // Skip validation for optional empty fields
    if (!isRequired && isEmpty) {
      this.clearError(input);
      return true;
    }

    for (let rule of rules) {
      const [ruleName, ruleValue] = rule.split(":");

      // Skip 'required' check here as we handle it above
      if (ruleName === "required") {
        if (isEmpty) {
          const errorMsg = customMessages[ruleName] || customMessage || this.messages.required;
          this.showError(input, errorMsg);
          return false;
        }
        continue;
      }

      // Handle special cases
      if (ruleName === "match") {
        const targetInput = document.querySelector(`[name="${ruleValue}"]`);
        // Only validate match if current field has value OR target field has value
        if (targetInput) {
          const targetValue = targetInput.value || "";
          const targetIsEmpty = targetValue.trim() === "";
          // Skip match validation if both fields are empty and not required
          if (isEmpty && targetIsEmpty && !isRequired) {
            continue;
          }
          // Validate match if either field has value
          if (value !== targetValue) {
            const errorMsg = customMessages[ruleName] || customMessage || this.messages.match;
            this.showError(input, errorMsg);
            return false;
          }
        }
      } else if (this.validators[ruleName]) {
        if (!this.validators[ruleName](value, ruleValue, input)) {
          let message = customMessages[ruleName] || customMessage || this.messages[ruleName];
          if (ruleValue) {
            message = message
              .replace("{min}", ruleValue)
              .replace("{max}", ruleValue)
              .replace(
                `{${ruleName.replace(/[A-Z]/g, (letter) =>
                  letter.toLowerCase()
                )}}`,
                ruleValue
              );
          }
          this.showError(input, message);
          return false;
        }
      }
    }

    this.clearError(input);
    return true;
  }

  validateForm(form) {
    // Support both data-rules and data-validation attributes
    const inputs = form.querySelectorAll("[data-rules], [data-validation]");
    let isValid = true;

    inputs.forEach((input) => {
      if (!this.validateField(input)) {
        isValid = false;
      }
    });

    return isValid;
  }

  updateSubmitButton(form) {
    // Find submit button(s) in the form
    const submitButtons = form.querySelectorAll('button[type="submit"], input[type="submit"], .submit-btn[type="submit"]');

    if (submitButtons.length === 0) return;

    // Check if form has any validation errors
    const hasErrors = form.querySelectorAll('.validation-error').length > 0;

    // Disable button ONLY if there are validation errors
    // Don't check for empty required fields on initial load
    submitButtons.forEach((button) => {
      if (hasErrors) {
        button.disabled = true;
        button.style.opacity = '0.6';
        button.style.cursor = 'not-allowed';
      } else {
        button.disabled = false;
        button.style.opacity = '1';
        button.style.cursor = 'pointer';
      }
    });
  }

  showError(input, message) {
    const form = input.closest('form');
    const name = input.getAttribute('name');
    const containerFor = form ? form.querySelector(`[data-error-for="${name}"]`) : null;
    const col = input.closest('.col-md-6, .col-md-4, .col-12, .form-group');
    const invalidFeedback = col ? col.querySelector('.invalid-feedback') : null;

    // Check if input currently has focus - we'll preserve it
    const hadFocus = document.activeElement === input;
    const cursorPosition = hadFocus ? input.selectionStart : null;

    // Remove existing error elements
    this.clearError(input);

    // Create error message (NO ICON)
    const errorMessage = document.createElement("span");
    errorMessage.className = "form-error validation-error-message";
    errorMessage.textContent = message;
    errorMessage.style.cssText = `
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 400;
            margin: 2px 0 0;
            color: #e24a56;
            animation: fadeInError 0.3s ease-in-out;
            text-align: right;
            direction: rtl;
            width: 100%;
            justify-content: flex-start;
        `;

    input.style.borderColor = "#e24a56";
    input.classList.add("validation-error", "is-invalid");
    input.classList.remove("is-valid");

    // Handle different input container types
    const passwordContent = col ? col.querySelector(".password-content") : null;
    const iconedInput = col ? col.querySelector(".iconed-input") : null;
    const intlTelInput = col ? col.querySelector(".intl-tel-input") : null;
    const checkboxContainer = col ? col.querySelector(".checkbox") : null;
    const termsGroup = input.closest(".terms-group");

    if (containerFor) {
      containerFor.textContent = message;
      containerFor.classList.add('d-block');
    } else if (invalidFeedback) {
      invalidFeedback.textContent = message;
      invalidFeedback.classList.add('d-block');
    } else if (checkboxContainer || termsGroup) {
      // Checkbox input (like terms checkbox)
      const container = checkboxContainer || termsGroup;

      // Only insert message if not already present
      if (!errorMessage.parentNode) {
        container.parentNode.insertBefore(
          errorMessage,
          container.nextSibling
        );
      }
    } else if (passwordContent) {
      // Password input with toggle
      passwordContent.style.position = "relative";

      // Only insert message if not already present
      if (!errorMessage.parentNode) {
        passwordContent.parentNode.insertBefore(
          errorMessage,
          passwordContent.nextSibling
        );
      }
    } else if (intlTelInput) {
      // Phone input with international tel input
      intlTelInput.style.position = "relative";

      // Only insert message if not already present
      if (!errorMessage.parentNode) {
        intlTelInput.parentNode.insertBefore(
          errorMessage,
          intlTelInput.nextSibling
        );
      }
    } else if (iconedInput) {
      // Input with icon wrapper
      iconedInput.style.position = "relative";

      // Only insert message if not already present
      if (!errorMessage.parentNode) {
        iconedInput.parentNode.insertBefore(
          errorMessage,
          iconedInput.nextSibling
        );
      }
    } else {
      // Check if this is a file upload input inside .upload__btn-box
      const uploadBtnBox = input.closest('.upload__btn-box');
      if (uploadBtnBox && uploadBtnBox.parentNode) {
        // Insert error message after the upload__btn-box container
        if (!errorMessage.parentNode) {
          uploadBtnBox.parentNode.insertBefore(errorMessage, uploadBtnBox.nextSibling);
        }
      } else {
        // Regular input in custom website forms
        const formInputDiv = input.closest('.form-input-div');
        if (formInputDiv && formInputDiv.parentNode) {
          // Do NOT change input wrapper; insert message after the input container
          // This prevents container height changes that misalign absolute icons
          if (!errorMessage.parentNode) {
            formInputDiv.parentNode.insertBefore(errorMessage, formInputDiv.nextSibling);
          }
        } else {
          // Fallback to previous behavior if no form-input-div
          const existingWrapper = input.parentNode.classList?.contains('validation-wrapper')
            ? input.parentNode
            : null;

          if (existingWrapper) {
            if (!errorMessage.parentNode) {
              existingWrapper.parentNode.insertBefore(errorMessage, existingWrapper.nextSibling);
            }
          } else {
            if (!hadFocus) {
              const wrapper = document.createElement("div");
              wrapper.className = "validation-wrapper";
              wrapper.style.cssText = "position: relative; width: 100%;";

              input.parentNode.insertBefore(wrapper, input);
              wrapper.appendChild(input);
              wrapper.parentNode.insertBefore(errorMessage, wrapper.nextSibling);
            } else {
              input.parentNode.insertBefore(errorMessage, input.nextSibling);
            }
          }
        }
      }
    }

    // Restore focus and cursor position if input had focus
    if (hadFocus) {
      // Use setTimeout to ensure DOM updates are complete
      setTimeout(() => {
        input.focus();
        if (cursorPosition !== null && input.setSelectionRange) {
          input.setSelectionRange(cursorPosition, cursorPosition);
        }
      }, 0);
    }

    if (!document.querySelector("#validation-animations")) {
      const style = document.createElement("style");
      style.id = "validation-animations";
      style.textContent = `
                @keyframes fadeInError {
                    from { opacity: 0; transform: translateY(-5px); }
                    to { opacity: 1; transform: translateY(0); }
                }
                .is-invalid ~ .invalid-feedback { display: block; }
                .validation-error-message {
                    text-align: right !important;
                    direction: rtl !important;
                    width: 100% !important;
                    padding-right: 20px;
                }
                .form-group:has([intlTelInput]) .validation-error-message {
                    text-align: right !important;
                    direction: rtl !important;
                }
                /* Disabled submit button styling */
                button[type="submit"]:disabled,
                input[type="submit"]:disabled,
                .submit-btn[type="submit"]:disabled {
                    opacity: 0.6 !important;
                    cursor: not-allowed !important;
                    pointer-events: none !important;
                }
            `;
      document.head.appendChild(style);
    }
  }

  clearError(input) {
    const form = input.closest('form');
    const name = input.getAttribute('name');
    const col = input.closest('.col-md-6, .col-md-4, .col-12, .form-group');
    const containerFor = form ? form.querySelector(`[data-error-for="${name}"]`) : null;
    const invalidFeedback = col ? col.querySelector('.invalid-feedback') : null;

    // Check if input currently has focus
    const hadFocus = document.activeElement === input;
    const cursorPosition = hadFocus ? input.selectionStart : null;

    // Check if input is inside a validation-wrapper
    const existingWrapper = input.parentNode && input.parentNode.classList && input.parentNode.classList.contains('validation-wrapper')
      ? input.parentNode
      : null;

    // Aggressively find and remove ALL error messages in the vicinity
    // 1. Check inside col if it exists
    if (col) {
      col.querySelectorAll('.validation-error-message, .validation-error-icon').forEach(el => el.remove());
    }

    // 2. Check inside .form-input-div if it exists
    const formInputDiv = input.closest('.form-input-div');
    if (formInputDiv && formInputDiv.parentNode) {
      formInputDiv.parentNode.querySelectorAll('.validation-error-message').forEach(el => el.remove());
    }

    // 3. Check siblings of the input itself
    let sibling = input.nextElementSibling;
    while (sibling && sibling.classList.contains('validation-error-message')) {
      const next = sibling.nextElementSibling;
      sibling.remove();
      sibling = next;
    }

    // 4. Check siblings of the validation-wrapper if input is wrapped
    if (existingWrapper) {
      let wrapperSibling = existingWrapper.nextElementSibling;
      while (wrapperSibling && wrapperSibling.classList.contains('validation-error-message')) {
        const next = wrapperSibling.nextElementSibling;
        wrapperSibling.remove();
        wrapperSibling = next;
      }
      // Also check parent of wrapper for any stray error messages
      if (existingWrapper.parentNode) {
        existingWrapper.parentNode.querySelectorAll('.validation-error-message').forEach(el => el.remove());
      }
    }

    // 5. Clean up parent's siblings too (for .form-block scenarios)
    if (input.parentNode && input.parentNode.parentNode) {
      input.parentNode.parentNode.querySelectorAll('.validation-error-message').forEach(el => el.remove());
    }

    // Unwrap input from validation-wrapper if present
    if (existingWrapper && existingWrapper.parentNode) {
      existingWrapper.parentNode.insertBefore(input, existingWrapper);
      existingWrapper.remove();
    }

    if (containerFor) { containerFor.textContent = ''; containerFor.classList.remove('d-block'); }
    if (invalidFeedback) { invalidFeedback.textContent = ''; invalidFeedback.classList.remove('d-block'); }

    input.style.borderColor = "";
    input.classList.remove("validation-error", "is-invalid");
    input.classList.add("is-valid");

    // Restore focus if input had it
    if (hadFocus) {
      setTimeout(() => {
        input.focus();
        if (cursorPosition !== null && input.setSelectionRange) {
          input.setSelectionRange(cursorPosition, cursorPosition);
        }
      }, 0);
    }
  }

  // Public method to manually validate a form
  validate(formSelector) {
    const form = document.querySelector(formSelector);
    if (form) {
      return this.validateForm(form);
    }
    return false;
  }

  // Public method to add custom validator
  addValidator(name, validator, message) {
    this.validators[name] = validator;
    this.messages[name] = message;
  }

  // Public method to manually initialize a form
  initForm(formSelector) {
    const form = document.querySelector(formSelector);
    if (form) {
      this.initializeForm(form);
    }
  }
}

// Initialize the global validator
window.TaraValidator = new TaraFormValidator();

// Export for module systems
if (typeof module !== "undefined" && module.exports) {
  module.exports = TaraFormValidator;
}
