(function () {
  if (typeof OpenTalerData === 'undefined' || !OpenTalerData.pollUrl) return;

  const statusEl = document.getElementById('opentaler-status-message');
  let count = 0;
  const max = 120;

  async function tick() {
    count++;

    try {
      const res = await fetch(OpenTalerData.pollUrl, {
        method: 'GET',
        credentials: 'same-origin'
      });

      const data = await res.json();

      if (data.success) {
        if (statusEl) {
          statusEl.textContent = 'Taler status: ' + (data.order_status || 'unknown');
        }

        if (data.is_paid) {
          if (statusEl) {
            statusEl.textContent = 'Payment confirmed. Reloading...';
          }
          setTimeout(() => window.location.reload(), 1200);
          return;
        }
      } else if (statusEl) {
        statusEl.textContent = data.message || 'Unable to verify payment.';
      }
    } catch (e) {
      if (statusEl) {
        statusEl.textContent = 'Network issue while checking payment status.';
      }
    }

    if (count < max) {
      setTimeout(tick, 5000);
    }
  }

  setTimeout(tick, 2500);
})();
