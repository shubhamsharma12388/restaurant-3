<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Waiter Panel – Restaurant Ordering System</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
  <div class="nav-brand">
    🍽 TableFlow
    <span>Restaurant Ordering System</span>
  </div>
  <div class="nav-links">
    <a href="waiter.php" class="active">🧑‍🍳 Waiter</a>
    <a href="kitchen.php">👨‍🍳 Kitchen</a>
    <a href="history.php">📋 History</a>
  </div>
</nav>

<div class="container">
  <div class="grid">

    <!-- LEFT: Menu Selection -->
    <div>
      <div class="card" style="margin-bottom:1.5rem;">
        <div class="card-header">
          <span class="card-icon">👤</span>
          <h2>Order Details</h2>
        </div>
        <div class="card-body">
          <div class="form-row">
            <div class="form-group">
              <label>Waiter Name</label>
              <input type="text" id="waiterName" placeholder="Your name..." />
            </div>
            <div class="form-group">
              <label>Table Number</label>
              <input type="number" id="tableInput" placeholder="e.g. 5" min="1" max="20" />
            </div>
          </div>
          <div class="form-group" style="margin-bottom:0.5rem;">
            <label>Quick Table Select</label>
            <div class="table-grid" id="tableGrid"></div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <span class="card-icon">📖</span>
          <h2>Menu</h2>
        </div>
        <div class="card-body">
          <div class="menu-tabs" id="menuTabs">
            <button class="tab-btn active" onclick="filterMenu('all',this)">All</button>
          </div>
          <div class="menu-grid" id="menuGrid">
            <div style="color:var(--muted);font-size:0.85rem;">Loading menu...</div>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT: Cart & Submit -->
    <div style="position:sticky; top:80px;">
      <div class="card">
        <div class="card-header">
          <span class="card-icon">🛒</span>
          <h2>Current Order</h2>
          <span id="cartCount" style="margin-left:auto;background:var(--accent);color:#000;font-size:0.7rem;font-weight:700;padding:2px 8px;border-radius:20px;display:none;"></span>
        </div>
        <div class="card-body">
          <div class="cart-items" id="cartItems">
            <div class="cart-empty">No items added yet.<br>Tap items from the menu →</div>
          </div>

          <div class="form-group" style="margin-top:1rem;">
            <label>Order Notes (Optional)</label>
            <textarea id="orderNotes" rows="2" placeholder="Allergies, special requests..." style="resize:none;"></textarea>
          </div>

          <div id="orderTotal" style="display:none;margin-top:0.75rem;padding:0.75rem;background:var(--accent-dim);border-radius:8px;border:1px solid var(--accent);font-size:0.875rem;">
            <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted);">Items</span><span id="totalItems">0</span></div>
            <div style="display:flex;justify-content:space-between;margin-top:4px;font-weight:700;font-size:1rem;"><span>Total</span><span style="color:var(--accent);" id="totalPrice">£0.00</span></div>
          </div>

          <button class="btn-submit" id="submitBtn" onclick="submitOrder()">
            🚀 Send to Kitchen
          </button>
        </div>
      </div>
    </div>

  </div>
</div>

<div id="toast"></div>

<script>
let menuData = {};
let cart = [];
let activeCategory = 'all';

// Build table selector
const tableGrid = document.getElementById('tableGrid');
for (let i = 1; i <= 20; i++) {
  const btn = document.createElement('button');
  btn.className = 'table-btn';
  btn.textContent = i;
  btn.onclick = () => selectTable(i, btn);
  tableGrid.appendChild(btn);
}

function selectTable(num, btn) {
  document.querySelectorAll('.table-btn').forEach(b => b.classList.remove('selected'));
  btn.classList.add('selected');
  document.getElementById('tableInput').value = num;
}

// Load menu from API
async function loadMenu() {
  try {
    const res = await fetch('api.php?action=get_menu');
    const data = await res.json();
    if (!data.success) return;
    menuData = data.menu;

    // Build category tabs
    const tabs = document.getElementById('menuTabs');
    Object.keys(menuData).forEach(cat => {
      const btn = document.createElement('button');
      btn.className = 'tab-btn';
      btn.textContent = cat;
      btn.onclick = () => filterMenu(cat, btn);
      tabs.appendChild(btn);
    });

    renderMenu();
  } catch(e) {
    document.getElementById('menuGrid').innerHTML = '<div style="color:var(--red);">Failed to load menu. Check database connection.</div>';
  }
}

function filterMenu(cat, btn) {
  activeCategory = cat;
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  renderMenu();
}

function renderMenu() {
  const grid = document.getElementById('menuGrid');
  grid.innerHTML = '';
  const cats = activeCategory === 'all' ? Object.keys(menuData) : [activeCategory];
  cats.forEach(cat => {
    if (!menuData[cat]) return;
    menuData[cat].forEach(item => {
      const inCart = cart.some(c => c.name === item.item_name);
      const div = document.createElement('div');
      div.className = 'menu-item' + (inCart ? ' selected' : '');
      div.dataset.name = item.item_name;
      div.dataset.price = item.price;
      div.innerHTML = `
        <span class="check">✓</span>
        <div class="item-name">${item.item_name}</div>
        <div class="item-price">£${parseFloat(item.price).toFixed(2)}</div>
      `;
      div.onclick = () => addToCart(item.item_name, parseFloat(item.price), div);
      grid.appendChild(div);
    });
  });
}

function addToCart(name, price, el) {
  const exists = cart.find(c => c.name === name);
  if (exists) {
    exists.quantity++;
  } else {
    cart.push({ name, price, quantity: 1, special: '' });
  }
  el.classList.add('selected');
  renderCart();
}

function removeFromCart(name) {
  cart = cart.filter(c => c.name !== name);
  document.querySelectorAll('.menu-item').forEach(el => {
    if (el.dataset.name === name) el.classList.remove('selected');
  });
  renderCart();
}

function changeQty(name, delta) {
  const item = cart.find(c => c.name === name);
  if (!item) return;
  item.quantity += delta;
  if (item.quantity <= 0) { removeFromCart(name); return; }
  renderCart();
}

function updateSpecial(name, val) {
  const item = cart.find(c => c.name === name);
  if (item) item.special = val;
}

function renderCart() {
  const container = document.getElementById('cartItems');
  const count = document.getElementById('cartCount');
  const totalBox = document.getElementById('orderTotal');

  if (cart.length === 0) {
    container.innerHTML = '<div class="cart-empty">No items added yet.<br>Tap items from the menu →</div>';
    count.style.display = 'none';
    totalBox.style.display = 'none';
    return;
  }

  count.textContent = cart.reduce((s,i)=>s+i.quantity,0) + ' items';
  count.style.display = 'inline';

  container.innerHTML = '';
  cart.forEach(item => {
    const div = document.createElement('div');
    div.className = 'cart-item';
    div.innerHTML = `
      <div style="flex:1;">
        <div class="cart-item-name">${item.name}</div>
        <input class="special-input" placeholder="note..." value="${item.special}" oninput="updateSpecial('${item.name}', this.value)" />
      </div>
      <div class="qty-ctrl">
        <button class="qty-btn" onclick="changeQty('${item.name}',-1)">−</button>
        <span class="qty-num">${item.quantity}</span>
        <button class="qty-btn" onclick="changeQty('${item.name}',1)">+</button>
      </div>
      <button class="remove-btn" onclick="removeFromCart('${item.name}')">✕</button>
    `;
    container.appendChild(div);
  });

  const total = cart.reduce((s,i) => s + (i.price * i.quantity), 0);
  const totalItems = cart.reduce((s,i) => s + i.quantity, 0);
  document.getElementById('totalItems').textContent = totalItems;
  document.getElementById('totalPrice').textContent = '£' + total.toFixed(2);
  totalBox.style.display = 'block';
}

async function submitOrder() {
  const waiter = document.getElementById('waiterName').value.trim();
  const table = document.getElementById('tableInput').value;
  const notes = document.getElementById('orderNotes').value.trim();

  if (!waiter) { showToast('Please enter your name.', true); return; }
  if (!table) { showToast('Please select a table number.', true); return; }
  if (cart.length === 0) { showToast('Add at least one item to the order.', true); return; }

  const btn = document.getElementById('submitBtn');
  btn.disabled = true;
  btn.textContent = 'Sending...';

  const formData = new FormData();
  formData.append('action', 'submit_order');
  formData.append('waiter_name', waiter);
  formData.append('table_number', table);
  formData.append('notes', notes);
  formData.append('items', JSON.stringify(cart));

  try {
    const res = await fetch('api.php', { method: 'POST', body: formData });
    const data = await res.json();
    if (data.success) {
      showToast(`✅ ${data.message}`);
      cart = [];
      renderCart();
      renderMenu();
      document.getElementById('orderNotes').value = '';
    } else {
      showToast(data.message || 'Failed to send order.', true);
    }
  } catch(e) {
    showToast('Network error. Check your connection.', true);
  }

  btn.disabled = false;
  btn.textContent = '🚀 Send to Kitchen';
}

function showToast(msg, isError = false) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.className = isError ? 'error show' : 'show';
  setTimeout(() => t.className = '', 3500);
}

loadMenu();
</script>
</body>
</html>
