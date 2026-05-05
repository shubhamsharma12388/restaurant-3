# 🍽 TableFlow – Restaurant Ordering Automation System
**Student:** Shubham Sharma | P2837596  
**Programme:** BSc (Hons) Computer Science  
**Project:** Restaurant Ordering Automation – Waiter to Kitchen Prototype

---

## 📁 File Structure
```
restaurant/
├── index.php           → Redirects to waiter page
├── waiter.php          → Waiter order input page
├── kitchen.php         → Kitchen display (auto-refreshes every 5s)
├── history.php         → Full order history
├── api.php             → All backend API logic (PHP + MySQL)
├── includes/
│   └── db.php          → Database connection config
└── database_setup.sql  → Run this ONCE to create database + tables
```

---

## ⚙️ Setup Instructions (XAMPP)

### Step 1 – Copy Files
Copy the entire `restaurant/` folder into:
```
C:\xampp\htdocs\restaurant\
```

### Step 2 – Start XAMPP
Open **XAMPP Control Panel** and start:
- ✅ Apache
- ✅ MySQL

### Step 3 – Set Up Database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click **"New"** in the left sidebar
3. Create a database named: `restaurant_orders`
4. Click the new database, then go to the **"SQL"** tab
5. Open the file `database_setup.sql` in Notepad, copy all the text
6. Paste it into phpMyAdmin's SQL box and click **"Go"**

### Step 4 – Run the App
Open your browser and visit:
```
http://localhost/restaurant/
```

---

## 🖥️ Pages

| Page | URL | Purpose |
|------|-----|---------|
| Waiter Panel | `/restaurant/waiter.php` | Enter orders for tables |
| Kitchen Display | `/restaurant/kitchen.php` | View & manage active orders |
| Order History | `/restaurant/history.php` | View all past orders |

---

## 🔄 How It Works

1. **Waiter** opens `waiter.php`, enters their name + table number
2. Selects items from the menu (loaded from the database)
3. Clicks **"Send to Kitchen"** → order saved to MySQL
4. **Kitchen** opens `kitchen.php` → orders appear automatically (refreshes every 5s)
5. Kitchen clicks **"Start Preparing"** → status changes to `preparing`
6. Kitchen clicks **"Mark Ready"** → status changes to `ready`
7. Waiter delivers food → Kitchen clicks **"Mark Served"** → order moves to history

---

## 🗄️ Database Tables

- **orders** – stores each order (table, waiter, status, notes)
- **order_items** – stores individual items per order
- **menu_items** – the restaurant menu (editable in phpMyAdmin)

---

## ⚠️ Notes
- Default XAMPP credentials: host=`localhost`, user=`root`, password=`` (empty)
- If your MySQL password is different, edit `includes/db.php`
- This is a prototype – no real backend server or WebSockets needed
- localStorage is NOT used; all data is stored in MySQL
