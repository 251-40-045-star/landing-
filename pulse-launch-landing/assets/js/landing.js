(() => {
  // Monthly / Yearly billing toggle
  const billBtns = document.querySelectorAll('.bill-btn');
  const priceVals = document.querySelectorAll('.price-val');
  billBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      billBtns.forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      const yearly = btn.dataset.cycle === 'yearly';
      priceVals.forEach((el) => {
        el.textContent = (yearly ? el.dataset.y : el.dataset.m) + '/mo';
      });
    });
  });

  // Lead capture CTA form
  const form = document.getElementById('lpLeadForm');
  const msg = document.getElementById('lpLeadMsg');
  if (form && msg) {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const email = document.getElementById('lpEmail').value.trim();
      if (!email.includes('@')) {
        msg.textContent = 'Please enter a valid email address.';
        return;
      }
      msg.textContent = `Demo only: no account was created and your email was not sent or stored.`;
      form.reset();
    });
  }
})();
