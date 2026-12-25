document.addEventListener('DOMContentLoaded', function() {
    document.body.addEventListener('click', function(e) {
        // Use closest to catch clicks on the icon inside the button
        const favoriteButton = e.target.closest('.btn-favorite');
        if (favoriteButton) {
            const propertyId = favoriteButton.dataset.propertyId;
            const icon = favoriteButton.querySelector('i');

            fetch('toggle_favorite.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    property_id: propertyId,
                    csrf: document.querySelector('meta[name="csrf"]').content
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    if (data.action === 'added') {
                        icon.classList.remove('bi-heart');
                        icon.classList.add('bi-heart-fill');
                        favoriteButton.classList.add('text-danger');
                    } else {
                        icon.classList.remove('bi-heart-fill');
                        icon.classList.add('bi-heart');
                        favoriteButton.classList.remove('text-danger');
                    }
                } else {
                    // Optionally alert the user if they need to log in
                    if (data.message === 'You must be logged in.') {
                        window.location.href = 'login.php';
                    }
                }
            });
        }
    });
});