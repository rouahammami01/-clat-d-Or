let cart = JSON.parse(localStorage.getItem('lo-cart') || '[]');
let payMethod = 'd17';

function renderCart() {
  const container = document.getElementById('cart-items');
  const totalEl = document.getElementById('cart-total');
  const countEl = document.getElementById('cart-count');

  countEl.textContent = cart.length;

  if (cart.length === 0) {
    container.innerHTML = '<p class="empty">Votre panier est vide.</p>';
    totalEl.textContent = '0 DT';
    return;
  }

  container.innerHTML = cart.map(p => `
    <div class="cart-item">
      <span>${p.name}</span>
      <span class="price">${p.price.toLocaleString('fr-TN')} DT</span>
    </div>
  `).join('');

  const total = cart.reduce((s, p) => s + p.price, 0);
  totalEl.textContent = total.toLocaleString('fr-TN') + ' DT';
}

function selectPay(id) {
  ['d17', 'cod', 'vir'].forEach(k => {
    document.getElementById('pay-' + k).classList.remove('active');
  });
  document.getElementById('pay-' + id).classList.add('active');
  payMethod = id;
}

function passerCommande() {
  const prenom = document.getElementById('f-prenom').value.trim();
  const nom = document.getElementById('f-nom').value.trim();
  const tel = document.getElementById('f-tel').value.trim();
  const adresse = document.getElementById('f-adresse').value.trim();
  const gov = document.getElementById('f-gov').value;

  if (!prenom || !nom || !tel || !adresse || !gov) {
    alert('Veuillez remplir tous les champs.');
    return;
  }
  if (cart.length === 0) {
    alert('Votre panier est vide.');
    return;
  }

  const orderId = 'LO-' + Date.now().toString().slice(-6);
  const total = cart.reduce((s, p) => s + p.price, 0);

  
  fetch('save_commande.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      order_ref: orderId,
      prenom: prenom,
      nom: nom,
      tel: tel,
      adresse: adresse,
      gouvernorat: gov,
      pay_method: payMethod,
      total: total
    })
  })
    .then(r => r.json())
    .then(res => {
      if (res.success) {
        document.getElementById('order-id').textContent = 'N° commande : ' + orderId;
        document.getElementById('overlay').classList.add('show');
        localStorage.removeItem('lo-cart');
        cart = [];
      } else {
        alert('Erreur lors de la commande.');
      }
    })
    .catch(() => alert('Erreur de connexion au serveur.'));
}
function fermer() {
  document.getElementById('overlay').classList.remove('show');
  window.location.href = 'thank.html';
}

renderCart();