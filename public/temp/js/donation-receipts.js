(() => {
  function initialize() {
    document.querySelectorAll('[data-plan-select]').forEach(select => {
      const update = () => {
        const price = document.querySelector('[data-plan-price="' + select.dataset.planSelect + '"]');
        if (price) price.textContent = select.selectedOptions[0].dataset.price;
        const saving = document.querySelector('[data-plan-saving="' + select.dataset.planSelect + '"]');
        if (saving) {
          saving.textContent = select.selectedOptions[0].dataset.saving || '';
          saving.hidden = !saving.textContent;
        }
      };
      select.addEventListener('change', update);
      update();
    });
    document.querySelectorAll('[data-copy-card]').forEach(button => {
      button.addEventListener('click', async () => {
        const field = document.getElementById('donation-card');
        const original = button.textContent;
        try {
          await navigator.clipboard.writeText(field.value.replace(/\s/g, ''));
          button.textContent = button.dataset.copied;
        } catch {
          field.focus();
          field.select();
          button.textContent = button.dataset.failed;
        }
        window.setTimeout(() => { button.textContent = original; }, 2500);
      });
    });
    document.querySelectorAll('[data-receipt-input]').forEach(input => {
      let previewUrl = null;
      input.addEventListener('change', () => {
        const container = input.closest('.dr-upload');
        const preview = container.querySelector('[data-receipt-preview]');
        const label = container.querySelector('[data-file-name]');
        const file = input.files[0];
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        preview.hidden = true;
        preview.removeAttribute('src');
        label.textContent = file ? file.name : '';
        input.setCustomValidity('');
        if (!file) return;
        if (file.size > Number(input.dataset.maxSize)) {
          input.setCustomValidity(input.dataset.sizeError);
          input.reportValidity();
          return;
        }
        if (['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
          previewUrl = URL.createObjectURL(file);
          preview.src = previewUrl;
          preview.hidden = false;
        }
      });
    });
    document.querySelectorAll('[data-receipt-form], [data-busy-form]').forEach(form => {
      form.addEventListener('submit', () => {
        // Keep button names/values available for admin decision forms.
        const button = form.querySelector('button[type="submit"]');
        if (button && !button.name) button.disabled = true;
        if (button && form.dataset.sending) button.textContent = form.dataset.sending;
      });
    });
    document.querySelector('[data-form-errors]')?.focus();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialize, { once: true });
  else initialize();
})();
