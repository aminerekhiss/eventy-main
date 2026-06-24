import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// AJAX order status update (admin)
document.addEventListener('DOMContentLoaded', function () {
	function getCsrfToken() {
		const m = document.querySelector('meta[name="csrf-token"]');
		return m ? m.getAttribute('content') : '';
	}

	document.body.addEventListener('click', function (e) {
		const btn = e.target.closest('.order-status-btn');
		if (!btn) return;
		e.preventDefault();
		const orderId = btn.getAttribute('data-id');
		const status = btn.getAttribute('data-status');
		if (!orderId || !status) return;

		fetch('/orders/' + orderId + '/status', {
			method: 'PATCH',
			headers: {
				'Content-Type': 'application/json',
				'X-CSRF-TOKEN': getCsrfToken(),
				'Accept': 'application/json'
			},
			body: JSON.stringify({ status: status })
		}).then(res => res.json())
		  .then(data => {
			  if (data && data.success) {
				  const span = document.getElementById('order-status-' + orderId);
				  if (span) {
					  span.textContent = data.status;
					  // adjust color classes quickly
					  span.className = 'px-3 py-1 rounded-full';
					  if (data.status.toLowerCase().includes('pend')) {
						  span.classList.add('bg-yellow-500', 'text-white');
					  } else if (data.status.toLowerCase().includes('confirm')) {
						  span.classList.add('bg-blue-600', 'text-white');
					  } else {
						  span.classList.add('bg-gray-600', 'text-white');
					  }
				  }
			  }
		  }).catch(err => console.error('Order status update failed', err));
	});
});
