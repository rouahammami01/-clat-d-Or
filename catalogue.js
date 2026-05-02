let cart = JSON.parse(localStorage.getItem('lo-cart') || '[]');

function saveCart() {
  localStorage.setItem('lo-cart', JSON.stringify(cart));
  document.getElementById('cart-count').textContent = cart.length;
}

function addToCart(product) {
  cart.push(product);
  saveCart();
  showToast(`${product.name} ajouté au panier`);
}

function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 2500);
}

saveCart();