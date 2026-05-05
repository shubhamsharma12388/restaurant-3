<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kitchen Display – Restaurant Ordering System</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
  <div class="nav-brand">🍽 TableFlow <span>Restaurant Ordering System</span></div>
  <div class="nav-links">
    <a href="waiter.php">🧑‍🍳 Waiter</a>
    <a href="kitchen.php" class="active">👨‍🍳 Kitchen</a>
    <a href="history.php">📋 History</a>
  </div>
</nav>

<div class="kitchen-header">
  <div>
    <h1>👨‍🍳 Kitchen Display</h1>
    <p style="color:var(--muted);font-size:0.85rem;margin-top:4px;">Orders update automatically every 5 seconds</p>
  </div>
  <div class="live-badge"><div class="pulse"></div> LIVE</div>
</div>

<div class="stats">
  <div class="stat pending"><div class="stat-num" id="countPending">0</div><div class="stat-label">Pending</div></div>
  <div class="stat preparing"><div class="stat-num" id="countPreparing">0</div><div class="stat-label">Preparing</div></div>
  <div class="stat ready"><div class="stat-num" id="countReady">0</div><div class="stat-label">Ready</div></div>
</div>

<div class="filter-bar">
  <button class="filter-btn active" onclick="setFilter('all',this)">All Active</button>
  <button class="filter-btn pending" onclick="setFilter('pending',this)">🟡 Pending</button>
  <button class="filter-btn preparing" onclick="setFilter('preparing',this)">🔵 Preparing</button>
  <button class="filter-btn ready" onclick="setFilter('ready',this)">🟢 Ready</button>
</div>

<div class="orders-grid" id="ordersGrid"></div>

<div id="toast"></div>

<script>
let currentFilter = 'all';
let knownOrders = new Set();

function setFilter(f, btn) {
  currentFilter = f;
  document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  loadOrders();
}

function timeSince(dateStr) {
  const d = new Date(dateStr.replace(' ', 'T'));
  const seconds = Math.floor((Date.now() - d) / 1000);
  if (seconds < 60) return seconds + 's ago';
  if (seconds < 3600) return Math.floor(seconds/60) + 'm ago';
  return Math.floor(seconds/3600) + 'h ago';
}

async function loadOrders() {
  try {
    const res = await fetch(`api.php?action=get_orders&status=${currentFilter}&_=${Date.now()}`);
    const data = await res.json();
    if (!data.success) return;

    const orders = data.orders;
    updateStats(orders);
    renderOrders(orders);
  } catch(e) {}
}

function updateStats(orders) {
  document.getElementById('countPending').textContent   = orders.filter(o=>o.status==='pending').length;
  document.getElementById('countPreparing').textContent = orders.filter(o=>o.status==='preparing').length;
  document.getElementById('countReady').textContent     = orders.filter(o=>o.status==='ready').length;
}

function renderOrders(orders) {
  const grid = document.getElementById('ordersGrid');

  if (orders.length === 0) {
    grid.innerHTML = `<div class="empty-state"><div class="icon">✅</div><p>No active orders right now.</p></div>`;
    return;
  }

  orders.forEach(o => {
    if (!knownOrders.has(o.id)) {
      if (knownOrders.size > 0) showToast(`🔔 New order! Table ${o.table_number}`);
      knownOrders.add(parseInt(o.id));
    }
  });

  grid.innerHTML = '';
  orders.forEach(order => {
    const card = document.createElement('div');
    card.className = `order-card ${order.status}`;
    card.id = `order-${order.id}`;

    let actionsHTML = '';
    if (order.status === 'pending') {
      actionsHTML = `<button class="action-btn btn-start" onclick="updateStatus(${order.id},'preparing')">🔵 Start Preparing</button>`;
    } else if (order.status === 'preparing') {
      actionsHTML = `<button class="action-btn btn-ready" onclick="updateStatus(${order.id},'ready')">🟢 Mark Ready</button>`;
    } else if (order.status === 'ready') {
      actionsHTML = `<button class="action-btn btn-served" onclick="updateStatus(${order.id},'served')">✓ Mark Served</button>`;
    }

    const itemsHTML = order.items.map(item => `
      <div class="order-item">
        <span class="item-qty">×${item.quantity}</span>
        <div>
          <div class="item-name-k">${item.item_name}</div>
          ${item.special_request ? `<div class="item-special">⚠ ${item.special_request}</div>` : ''}
        </div>
      </div>
    `).join('');

    card.innerHTML = `
      <div class="order-header">
        <div class="order-table">Table ${order.table_number} <span>Order #${order.id}</span></div>
        <span class="status-badge ${order.status}">${order.status}</span>
      </div>
      <div class="order-meta">
        <span class="waiter">🧑‍🍳 ${order.waiter_name}</span>
        <span>·</span>
        <span>${timeSince(order.created_at)}</span>
      </div>
      <div class="order-items">${itemsHTML}</div>
      ${order.notes ? `<div class="order-notes">📝 ${order.notes}</div>` : ''}
      ${actionsHTML ? `<div class="order-actions">${actionsHTML}</div>` : ''}
    `;
    grid.appendChild(card);
  });
}

async function updateStatus(orderId, newStatus) {
  const formData = new FormData();
  formData.append('action', 'update_status');
  formData.append('order_id', orderId);
  formData.append('status', newStatus);
  try {
    const res = await fetch('api.php', { method:'POST', body:formData });
    const data = await res.json();
    if (data.success) {
      const labels = { preparing:'🔵 Now Preparing', ready:'🟢 Ready to Serve!', served:'✓ Order Served' };
      showToast(labels[newStatus] || 'Updated!');
      loadOrders();
    }
  } catch(e) {}
}

function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.className = 'show';
  setTimeout(() => t.className = '', 3000);
}

loadOrders();
setInterval(loadOrders, 5000);
</script>
</body>
</html>
