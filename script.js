const searchBar = document.getElementById('search-bar');
const searchResults = document.getElementById('search-results');

const users = ['John Doe', 'Jane Smith', 'Alice Johnson', 'Bob Brown', 'Charlie Davis'];

searchBar.addEventListener('input', () => {
    const searchQuery = searchBar.value.toLowerCase();
    const filteredUsers = users.filter(user => user.toLowerCase().includes(searchQuery));
    displayResults(filteredUsers);
});

function displayResults(results) {
    searchResults.innerHTML = '';
    results.forEach(result => {
        const li = document.createElement('li');
        li.textContent = result;
        li.addEventListener('click', () => {
            searchBar.value = result;
            searchResults.style.display = 'none';
        });
        searchResults.appendChild(li);
    });
    searchResults.style.display = results.length ? 'block' : 'none';
}

document.addEventListener('click', (e) => {
    if (!searchResults.contains(e.target) && e.target !== searchBar) {
        searchResults.style.display = 'none';
    }
});



