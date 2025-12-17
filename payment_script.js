// Example payment methods
const paymentMethods = [
    { id: "bank-1", name: "Bank Account 1", detail: "Account ending in 1234" },
    { id: "card-1", name: "Credit Card 1", detail: "Card ending in 5678" },
    { id: "card-2", name: "Debit Card 2", detail: "Card ending in 9012" }
];

// Function to initialize the payment methods
function initPaymentMethods() {
    const container = document.getElementById('payment-methods-container');
    paymentMethods.forEach(method => {
        // Create radio input
        const input = document.createElement('input');
        input.type = 'radio';
        input.id = method.id;
        input.name = 'payment-method';
        input.value = method.id;

        // Create label
        const label = document.createElement('label');
        label.htmlFor = method.id;
        label.textContent = method.name;
        label.className = 'payment-method';

        // Append to the container
        container.appendChild(input);
        container.appendChild(label);

        // Add event listener
        input.addEventListener('change', () => updatePaymentDetails(method));
    });
}

// Function to update the payment details
function updatePaymentDetails(selectedMethod) {
    const detailsContainer = document.getElementById('payment-details-container');
    detailsContainer.textContent = ''; // Clear previous details
    const detailElement = document.createElement('div');
    detailElement.textContent = selectedMethod.detail;
    detailsContainer.appendChild(detailElement);
}

// Initialize the payment methods on page load
document.addEventListener('DOMContentLoaded', initPaymentMethods);
