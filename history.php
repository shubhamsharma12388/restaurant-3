<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order History – Restaurant Ordering System</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
  <div class="nav-brand">🍽 TableFlow <span>Restaurant Ordering System</span></div>
  <div class="nav-links">
    <a href="waiter.php">🧑‍🍳 Waiter</a>
    <a href="kitchen.php">👨‍🍳 Kitchen</a>
    <a href="history.php" class="active">📋 History</a>
  </div>
</nav>

<div class="container">
  <div class="page-header">
    <h1>📋 Order History</h1>
  </div>
  <div id="tableContainer"><div class="loading">Loading orders...</div></div>
</div>

<script>
async function loadHistory() {
  try {
    const res = await fetch('api.php?action=get_history');
    const data = await res.json();
    if (!data.success || data.orders.length === 0) {
      document.getElementById('tableContainer').innerHTML = '<div class="loading">No orders found.</div>';
      return;
    }
    let rows = data.orders.map(o => {
      const items = o.items.map(i => `<span><strong>×${i.quantity}</strong> ${i.item_name}</span>`).join('');
      const d = new Date(o.created_at.replace(' ','T'));
      const dateStr = d.toLocaleDateString('en-GB') + ' ' + d.toLocaleTimeString('en-GB',{hour:'2-digit',minute:'2-digit'});
      return `<tr>
        <td>#${o.id}</td>
        <td>Table ${o.table_number}</td>
        <td>${o.waiter_name}</td>
        <td><div class="items-list">${items}</div></td>
        <td><span class="badge ${o.status}">${o.status}</span></td>
        <td style="color:var(--muted);font-size:0.8rem;">${dateStr}</td>
      </tr>`;
    }).join('');

    document.getElementById('tableContainer').innerHTML = `
      <table>
        <thead><tr><th>#</th><th>Table</th><th>Waiter</th><th>Items</th><th>Status</th><th>Time</th></tr></thead>
        <tbody>${rows}</tbody>
      </table>`;
  } catch(e) {
    document.getElementById('tableContainer').innerHTML = '<div class="loading" style="color:#e05252;">Failed to load history.</div>';
  }
}
loadHistory();
</script>
</body>
</html>
