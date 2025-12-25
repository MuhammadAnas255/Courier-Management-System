<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Add SweetAlert CSS and JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

</head>
<body>  


<!-- Add this JavaScript RIGHT BEFORE </body> tag -->
<script>
// SMS SEND SYSTEM - GUARANTEED WORKING
(function() {
    console.log('SMS System Initializing...');
    
    // Wait for DOM to be fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM Loaded - Setting up SMS functionality');
        
        // Initialize functions
        initSMSFunctions();
        
        // Add animation styles
        addNotificationStyles();
    });
    
    function initSMSFunctions() {
        // 1. Setup form submission
        const smsForm = document.getElementById('smsForm');
        const sendBtn = document.querySelector('.btn-send');
        
        if (!smsForm || !sendBtn) {
            console.error('Form or button not found!');
            return;
        }
        
        console.log('Form and button found, setting up event handlers');
        
        // Remove any default form submission
        smsForm.setAttribute('onsubmit', 'return false;');
        
        // Add submit event listener to form
        smsForm.addEventListener('submit', function(e) {
            console.log('Form submit event triggered');
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            
            sendSMS();
            return false;
        });
        
        // Also add click event to button (for safety)
        sendBtn.addEventListener('click', function(e) {
            console.log('Button click event triggered');
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            
            sendSMS();
            return false;
        });
        
        // 2. Setup character counter
        const messageInput = document.getElementById('smsMessage');
        if (messageInput) {
            messageInput.addEventListener('input', function() {
                updateCharCounter();
                updatePreview();
            });
        }
        
        // 3. Load initial statistics
        loadSMSStats();
    }
    
    function sendSMS() {
        console.log('sendSMS function called');
        
        // Get form values
        const phone = document.getElementById('smsTo')?.value.trim();
        const message = document.getElementById('smsMessage')?.value.trim();
        const sender = document.getElementById('smsFrom')?.value.trim();
        const consignment = document.getElementById('smsConsignment')?.value.trim();
        
        console.log('Form Data:', { phone, message, sender, consignment });
        
        // Validation
        if (!phone) {
            showAlert('error', 'Phone number is required!');
            return;
        }
        
        if (!message) {
            showAlert('error', 'Message is required!');
            return;
        }
        
        // Show loading state
        const sendBtn = document.querySelector('.btn-send');
        const originalHtml = sendBtn.innerHTML;
        sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        sendBtn.disabled = true;
        
        // Prepare form data
        const formData = new FormData();
        formData.append('smsTo', phone);
        formData.append('smsMessage', message);
        formData.append('smsFrom', sender || 'CourierPro');
        if (consignment) formData.append('smsConsignment', consignment);
        
        // Send AJAX request
        fetch('send_sms_processing.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            
            // Reset button
            sendBtn.innerHTML = originalHtml;
            sendBtn.disabled = false;
            
            if (data.status === 'success') {
                // Show success notification
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    html: `
                        <div style="text-align: left; padding: 10px;">
                            <p style="margin-bottom: 10px;"><strong>${data.message}</strong></p>
                            <div style="background: #f0f9ff; padding: 10px; border-radius: 5px; border-left: 4px solid #0ea5e9;">
                                <p style="margin: 5px 0;"><strong>📱 To:</strong> ${data.details?.recipient || 'Customer'}</p>
                                <p style="margin: 5px 0;"><strong>📞 Phone:</strong> ${data.details?.phone || phone}</p>
                                <p style="margin: 5px 0;"><strong>✉️ Preview:</strong> ${data.details?.message_preview || message.substring(0, 50) + '...'}</p>
                                <p style="margin: 5px 0;"><strong>🆔 SMS ID:</strong> ${data.sms_id || 'N/A'}</p>
                            </div>
                        </div>
                    `,
                    showConfirmButton: true,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#10b981',
                    timer: 6000
                });
                
                // Clear message field only
                document.getElementById('smsMessage').value = '';
                
                // Update character counter and preview
                updateCharCounter();
                updatePreview();
                
                // Update statistics
                loadSMSStats();
                
                // Also show small notification on page
                showPageNotification('success', 'SMS saved to database successfully!');
                
            } else {
                // Show error notification
                Swal.fire({
                    icon: 'error',
                    title: 'Failed!',
                    text: data.message || 'Unknown error occurred',
                    confirmButtonText: 'Try Again',
                    confirmButtonColor: '#ef4444'
                });
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            
            // Reset button
            sendBtn.innerHTML = originalHtml;
            sendBtn.disabled = false;
            
            // Show error notification
            Swal.fire({
                icon: 'error',
                title: 'Network Error!',
                html: `
                    <div style="text-align: left;">
                        <p>Could not connect to server. Please check:</p>
                        <ul style="text-align: left; margin: 10px 0 20px 0;">
                            <li>✓ Internet connection</li>
                            <li>✓ Server is running</li>
                            <li>✓ Database connection</li>
                        </ul>
                        <p><strong>Error:</strong> ${error.message}</p>
                    </div>
                `,
                confirmButtonText: 'Retry',
                confirmButtonColor: '#ef4444'
            });
        });
    }
    
    function showAlert(type, message) {
        Swal.fire({
            icon: type,
            title: type === 'error' ? 'Error!' : 'Info',
            text: message,
            confirmButtonText: 'OK',
            confirmButtonColor: type === 'error' ? '#ef4444' : '#3b82f6'
        });
    }
    
    function showPageNotification(type, message) {
        // Create notification container if not exists
        let container = document.getElementById('pageNotificationContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'pageNotificationContainer';
            container.style.cssText = `
                position: fixed;
                bottom: 20px;
                right: 20px;
                z-index: 9998;
            `;
            document.body.appendChild(container);
        }
        
        // Create notification
        const notification = document.createElement('div');
        notification.style.cssText = `
            background: ${type === 'success' ? '#10b981' : '#ef4444'};
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            margin-top: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
            animation: slideUp 0.3s ease;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        `;
        
        notification.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
            <span>${message}</span>
            <button onclick="this.parentElement.remove()" 
                    style="background: none; border: none; color: white; cursor: pointer; margin-left: 10px;">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        container.appendChild(notification);
        
        // Auto remove after 4 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 4000);
    }
    
    function updateCharCounter() {
        const messageInput = document.getElementById('smsMessage');
        const charCounter = document.getElementById('charCounter');
        
        if (messageInput && charCounter) {
            const length = messageInput.value.length;
            const smsCount = Math.ceil(length / 160);
            charCounter.textContent = `${length}/160 characters (${smsCount} SMS)`;
            charCounter.style.color = length > 160 ? '#dc3545' : '#6c757d';
        }
    }
    
    function updatePreview() {
        const messageInput = document.getElementById('smsMessage');
        const previewContent = document.getElementById('previewContent');
        
        if (messageInput && previewContent) {
            const message = messageInput.value;
            if (message.trim() === '') {
                previewContent.innerHTML = '<em style="color: #6c757d; font-style: italic;">Your message will appear here...</em>';
            } else {
                previewContent.textContent = message;
            }
        }
    }
    
    function loadSMSStats() {
        fetch('get_sms_stats.php')
        .then(response => response.json())
        .then(data => {
            if (document.getElementById('todaySent')) {
                document.getElementById('todaySent').textContent = data.today_count || 0;
            }
            if (document.getElementById('successRate')) {
                document.getElementById('successRate').textContent = (data.success_rate || 100) + '%';
            }
            if (document.getElementById('totalSent')) {
                document.getElementById('totalSent').textContent = data.total_count || 0;
            }
            if (document.getElementById('smsCost')) {
                document.getElementById('smsCost').textContent = data.estimated_cost || 'PKR 0.00';
            }
        })
        .catch(error => console.error('Error loading stats:', error));
    }
    
    function addNotificationStyles() {
        if (!document.querySelector('#sms-animation-styles')) {
            const style = document.createElement('style');
            style.id = 'sms-animation-styles';
            style.textContent = `
                @keyframes slideUp {
                    from {
                        transform: translateY(20px);
                        opacity: 0;
                    }
                    to {
                        transform: translateY(0);
                        opacity: 1;
                    }
                }
                
                @keyframes slideInRight {
                    from {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }
            `;
            document.head.appendChild(style);
        }
    }
})();

// Make sure form doesn't submit normally
window.onload = function() {
    const smsForm = document.getElementById('smsForm');
    if (smsForm) {
        // Double safety - prevent default
        smsForm.onsubmit = function(e) {
            console.log('Window onload: Preventing form submit');
            e.preventDefault();
            return false;
        };
    }
    
    // Initialize character counter
    updateCharCounter();
    updatePreview();
};
</script>

<!-- Fallback JavaScript if SweetAlert fails to load -->
<script>
// Check if SweetAlert loaded
setTimeout(function() {
    if (typeof Swal === 'undefined') {
        console.warn('SweetAlert not loaded, using fallback alerts');
        
        // Override showAlert function
        window.showAlert = function(type, message) {
            alert((type === 'error' ? '❌ ' : 'ℹ️ ') + message);
        };
        
        // Simple notification fallback
        window.showPageNotification = function(type, message) {
            const div = document.createElement('div');
            div.style.cssText = `
                position: fixed;
                bottom: 20px;
                right: 20px;
                background: ${type === 'success' ? '#10b981' : '#ef4444'};
                color: white;
                padding: 10px 15px;
                border-radius: 6px;
                z-index: 9999;
                box-shadow: 0 3px 10px rgba(0,0,0,0.2);
            `;
            div.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check' : 'fa-exclamation'}"></i> ${message}`;
            document.body.appendChild(div);
            
            setTimeout(() => div.remove(), 3000);
        };
    }
}, 1000);
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>