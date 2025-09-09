document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('searchForm');
    const searchResultsContainer = document.getElementById('searchResults');
    const topListingsSection = document.getElementById('topListingsSection');


    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault(); // Prevent normal form submission

            const formData = new FormData(searchForm);
            
            // Show a loading message
            searchResultsContainer.innerHTML = '<div class="text-center col-12"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>';

            fetch('search_handler.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(html => {
                // Hide the default "Top Listings" and show search results
                if(topListingsSection) topListingsSection.style.display = 'none';
                
                searchResultsContainer.innerHTML = html;
            })
            .catch(error => {
                console.error('Error:', error);
                searchResultsContainer.innerHTML = '<div class="alert alert-danger">An error occurred during the search.</div>';
            });
        });
    }
});