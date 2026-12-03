document.querySelectorAll('[data-shipping-phone]').forEach((phoneInput) => {
    phoneInput.addEventListener('input', () => {
        const startsWithPlus = phoneInput.value.startsWith('+');
        const digits = phoneInput.value.replace(/\D/g, '');

        phoneInput.value = `${startsWithPlus ? '+' : ''}${digits}`;
    });
});

document.querySelectorAll('[data-portuguese-postal-code]').forEach((postalCodeInput) => {
    postalCodeInput.addEventListener('input', () => {
        const digits = postalCodeInput.value.replace(/\D/g, '').slice(0, 7);

        postalCodeInput.value = digits.length > 4
            ? `${digits.slice(0, 4)}-${digits.slice(4)}`
            : digits;
    });
});
