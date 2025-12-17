// Function to toggle the visibility of the bank account dropdown
function toggleDropdown() {
    console.log("dropdown");
    var dropdown = document.getElementById("bank-accounts");
    dropdown.classList.toggle("show");
}

// Close the dropdown if the user clicks outside of it
window.onclick = function(event) {
    if (!event.target.matches('.dropbtn_bank') && !event.target.closest('.dropdown_bank')) {
        var dropdowns = document.getElementsByClassName("dropdown-content_bank");
        var i;
        for (i = 0; i < dropdowns.length; i++) {
            var openDropdown = dropdowns[i];
            if (openDropdown.classList.contains('show')) {
                openDropdown.classList.remove('show');
            }
        }
    }
}

// Function to populate the bank account dropdown with fetched data
function populateBankAccounts(linkedBankAccounts) {
    console.log("called");
    var dropdownContent = document.getElementById("bank-accounts");
    dropdownContent.innerHTML = ''; // Clear existing content
    linkedBankAccounts.forEach(function(account) {
        var option = document.createElement("option");
        option.value = account;
        option.textContent = account;
        dropdownContent.appendChild(option);
    });

    // Add an event listener to the dropdown to trigger selectBankAccount
    dropdownContent.addEventListener("change", function() {
        var selectedAccount = dropdownContent.value;
        var selectedAccountParts = selectedAccount.split(" - ");
        if (selectedAccountParts.length === 2) {
            selectBankAccount(selectedAccountParts[1], selectedAccountParts[0]);
        }
    });
}


function selectBankAccount(accountNumber, bankName) {
    var selectedAccount = document.getElementById("selected-account");
    selectedAccount.value = bankName + " - " + accountNumber;
    // Close the dropdown after selecting a bank account
    var dropdown = document.getElementById("bank-accounts");
    dropdown.classList.remove("show");
}

// Populate the bank account dropdown when the page loads
window.onload = function() {
    populateBankAccounts(linkedBankAccounts);
}
