document.getElementById('amount').addEventListener('input', function() {
    const maxValue = 100000; // 1,00,00,000
    const currentValue = parseInt(this.value, 10);
    const errorMessage = document.getElementById('error-message');

    if (currentValue > maxValue) {
        this.value = maxValue; // Reset the value to the max if it exceeds
        errorMessage.style.display = 'block';
    } else {
        errorMessage.style.display = 'none';
    }
});