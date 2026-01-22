
<?php
require_once __DIR__ . '/../config.php';
session_start();

if (empty($_SESSION['is_admin'])) {
  header("Location: login.php");
  exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Admin Dashboard</title>

  <style>
    body{
      font-family: Arial, sans-serif;
      background:#f5f6fb;
      margin:0;
      padding:24px;
      color:#0f172a;
    }
    .top{
      display:flex;
      justify-content:space-between;
      align-items:center;
      flex-wrap:wrap;
      gap:10px;
      margin-bottom:14px;
    }
    .btn{
      padding:10px 14px;
      border-radius:10px;
      border:0;
      cursor:pointer;
      font-weight:700;
    }
    .btn-dark{background:#0f172a;color:#fff}
    .btn-red{background:#dc2626;color:#fff}
    .btn-green{background:#16a34a;color:#fff}
    .btn-blue{background:#2563eb;color:#fff}

    .card{
      background:#fff;
      border-radius:14px;
      box-shadow:0 10px 30px rgba(0,0,0,.08);
      padding:14px;
    }
    table{
      width:100%;
      border-collapse:collapse;
      font-size:14px;
    }
    th,td{
      padding:10px;
      border-bottom:1px solid #e5e7eb;
      vertical-align:top;
      text-align:left;
    }
    th{color:#334155;font-size:13px}
    .muted{color:#64748b;font-size:12px}
    .badge{
      display:inline-block;
      padding:4px 10px;
      border-radius:999px;
      font-size:12px;
      background:#e2e8f0;
    }
    select{padding:6px;border-radius:8px}
  </style>
</head>

<body>

<div class="top">
  <h2 style="margin:0">Admin Dashboard – Orders</h2>
  <a href="logout.php" class="btn btn-dark">Logout</a>
</div>

<div class="card">
  <div id="summary" class="muted">Loading...</div>

  <div style="overflow:auto;margin-top:10px">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Order</th>
          <th>Customer</th>
          <th>Payment</th>
          <th>Total</th>
          <th>Received</th>
          <th>Due</th>
          <th>Status</th>
          <th>Items</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="rows"></tbody>
    </table>
  </div>
</div>

<script>
const rowsEl = document.getElementById("rows");
const summaryEl = document.getElementById("summary");

function money(v){
  return "৳" + Number(v||0).toFixed(2);
}
function esc(s){
  return String(s ?? "").replace(/[&<>"']/g,m=>({
    "&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#039;"
  }[m]));
}

async function loadOrders(){
  rowsEl.innerHTML = "";
  summaryEl.textContent = "Loading...";

  const res = await fetch("api_orders.php");
  const json = await res.json();
  if(!json.ok){
    summaryEl.textContent = json.msg || "Failed";
    return;
  }

  const orders = json.orders || [];

  const total = orders.reduce((s,o)=>s+Number(o.total||0),0);
  const received = orders.reduce((s,o)=>s+Number(o.amount_received||0),0);
  const due = orders.reduce((s,o)=>s+Number(o.due_amount||0),0);

  summaryEl.textContent =
    `Orders: ${orders.length} | Total: ${money(total)} | Received: ${money(received)} | Due: ${money(due)}`;

  rowsEl.innerHTML = orders.map(o=>{
    const items = (o.items||[]).map(i =>
      `${esc(i.name)} x${i.quantity ?? i.qty ?? 1}`
    ).join("<br>");

    const payInfo = `
      <b>${esc(o.payment_method)}</b><br>
      <span class="muted">${esc(o.payment_paid_from||"")}</span><br>
      <span class="muted">${esc(o.payment_trx_id||"")}</span>
    `;

    return `
      <tr>
        <td>${o.id}</td>
        <td>
          <b>${esc(o.order_code)}</b><br>
          <span class="muted">${esc(o.created_at)}</span>
        </td>
        <td>
          <b>${esc(o.customer_name)}</b><br>
          <span class="muted">${esc(o.customer_phone)}</span><br>
          <span class="muted">${esc(o.customer_address)}</span>
        </td>
        <td>${payInfo}</td>
        <td>${money(o.total)}</td>
        <td>${money(o.amount_received)}</td>
        <td>${money(o.due_amount)}</td>
        <td>
          <select onchange="updateStatus(${o.id},this.value)">
            <option ${o.status==="pending"?"selected":""}>pending</option>
            <option ${o.status==="processing"?"selected":""}>processing</option>
            <option ${o.status==="delivered"?"selected":""}>delivered</option>
            <option ${o.status==="cancelled"?"selected":""}>cancelled</option>
          </select>
        </td>
        <td>${items}</td>
        <td>
          ${Number(o.due_amount)>0
            ? `<button class="btn btn-green" onclick="markPaid(${o.id})">Mark Paid</button><br><br>`
            : `<span class="muted">Paid</span><br><br>`
          }
          <button class="btn btn-red" onclick="deleteOrder(${o.id})">Delete</button>
        </td>
      </tr>
    `;
  }).join("");
}

async function markPaid(id){
  if(!confirm("Mark this order as PAID?")) return;
  const res = await fetch("api_mark_paid.php",{
    method:"POST",
    headers:{"Content-Type":"application/json"},
    body: JSON.stringify({id})
  });
  const j = await res.json();
  if(!j.ok) alert(j.msg||"Failed");
  loadOrders();
}

async function deleteOrder(id){
  if(!confirm("Delete this order permanently?")) return;
  const res = await fetch("api_delete_order.php",{
    method:"POST",
    headers:{"Content-Type":"application/json"},
    body: JSON.stringify({id})
  });
  const j = await res.json();
  if(!j.ok) alert(j.msg||"Failed");
  loadOrders();
}

async function updateStatus(id,status){
  const res = await fetch("api_update_status.php",{
    method:"POST",
    headers:{"Content-Type":"application/json"},
    body: JSON.stringify({id,status})
  });
  const j = await res.json();
  if(!j.ok) alert(j.msg||"Failed");
}

loadOrders();
</script>

</body>
</html>
