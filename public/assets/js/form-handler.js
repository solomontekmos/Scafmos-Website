/**
 * Scafmos Form Submission Handler (AJAX)
 */

document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', async (e) => {
            // Only handle forms that are meant to be submitted to /send-email
            // If action is "#" or empty, we handle it
            const action = form.getAttribute('action');
            if (action !== '#' && action !== '' && !action.includes('send-email')) return;
            
            e.preventDefault();
            
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            
            const formData = new FormData(form);
            
            try {
                const response = await fetch('/send-email', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                
                const result = await response.json();
                
                if (response.ok && result.status === 'success') {
                    // Success Toaster
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: result.message,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 5000,
                        timerProgressBar: true
                    });
                    
                    form.reset();
                } else if (response.status === 422) {
                    // Validation errors
                    let errorMsg = 'Please check the following errors:\n';
                    if (result.errors) {
                        errorMsg = Object.values(result.errors).flat().join('\n');
                    }
                    throw new Error(errorMsg);
                } else {
                    throw new Error(result.message || 'Something went wrong. Please try again.');
                }
                
            } catch (error) {
                // Error Toaster
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: error.message,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true
                });
            } finally {
                // Restore button state
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            }
        });
    });
});
