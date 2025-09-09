document.addEventListener('DOMContentLoaded', function() {
    const nidInput = document.getElementById('nid');
    const nidStatus = document.getElementById('nid_status');

    if (nidInput) {
        nidInput.addEventListener('keyup', function() {
            const nidValue = this.value;

            // Clear status if input is too short
            if (nidValue.length < 10) {
                nidStatus.innerHTML = '';
                return;
            }
            
            nidStatus.innerHTML = '<span class="text-warning">Verifying...</span>';

            // Use Fetch API to send data to the server
            fetch('nid_verify_ajax.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'nid=' + encodeURIComponent(nidValue)
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    nidStatus.innerHTML = `<span class="text-success fw-bold">${data.message}</span>`;
                } else {
                    nidStatus.innerHTML = `<span class="text-danger fw-bold">${data.message}</span>`;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                nidStatus.innerHTML = '<span class="text-danger">Verification failed. Please try again.</span>';
            });
        });
    }
});
