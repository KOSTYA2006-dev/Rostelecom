@if (session('success'))
<div class="notification success" style="display: block;">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

@if (session('error'))
<div class="notification error" style="display: block;">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
</div>
@endif

@if (session('info'))
<div class="notification info" style="display: block;">
    <i class="fas fa-info-circle"></i> {{ session('info') }}
</div>
@endif

@if ($errors->any())
<div class="notification error" style="display: block;">
    <i class="fas fa-exclamation-circle"></i>
    <ul style="margin: 0; padding-left: 20px;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<style>
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    background: white;
    padding: 15px 20px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    z-index: 10000;
    font-weight: 600;
    max-width: 400px;
    animation: slideIn 0.3s ease;
}

@keyframes slideIn {
    from {
        transform: translateX(120%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.notification.success {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.notification.error {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.notification.info {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
}

.notification ul {
    margin: 0;
    padding-left: 20px;
}

.notification li {
    margin-bottom: 5px;
}

.notification {
    animation: slideOut 0.3s ease 4.7s forwards;
}

@keyframes slideOut {
    to {
        transform: translateX(120%);
        opacity: 0;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const notifications = document.querySelectorAll('.notification');
    
    notifications.forEach(notification => {
        // Auto-remove after 5 seconds
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease forwards';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 4700);
    });
});
</script>

