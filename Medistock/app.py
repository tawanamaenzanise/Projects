from ai_model import get_forecast_data
from flask import Flask, render_template, request, redirect, url_for, flash
from database import get_db_connection
from datetime import datetime, timedelta 
app = Flask(__name__)
app.secret_key = "medistock_secret_key"  # For flash messages


# HOME PAGE

@app.route('/')
def home():
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)

    cursor.execute("""
        SELECT inventory.*, items.item_name
        FROM inventory
        JOIN items ON inventory.item_id = items.item_id
    """)

    inventory = cursor.fetchall()

    # ALERT COUNTS
    from datetime import datetime, timedelta
    today = datetime.today().date()
    soon = today + timedelta(days=7)

    low_stock_count = 0
    expired_count = 0
    expiring_soon_count = 0

    item_names = []
    quantities = []

    for item in inventory:
        # Counts
        if item['quantity'] < 10:
            low_stock_count += 1

        if item['expiry_date']:
            if item['expiry_date'] < today:
                expired_count += 1
            elif item['expiry_date'] <= soon:
                expiring_soon_count += 1

        # GRAPH DATA
        item_names.append(item['item_name'])
        quantities.append(item['quantity'])

    cursor.close()
    conn.close()

    return render_template(
        "index.html",
        low_stock_count=low_stock_count,
        expired_count=expired_count,
        expiring_soon_count=expiring_soon_count,
        item_names=item_names,
        quantities=quantities
    ) 



# ADD SUPPLIER (UI FORM)

@app.route('/add_supplier_ui', methods=['POST'])
def add_supplier_ui():
    try:
        name = request.form['supplier_name']
        contact = request.form.get('contact_person')
        phone = request.form.get('phone')
        email = request.form.get('email')
        address = request.form.get('address')

        conn = get_db_connection()
        cursor = conn.cursor()

        query = """
            INSERT INTO suppliers (supplier_name, contact_person, phone, email, address)
            VALUES (%s, %s, %s, %s, %s)
        """
        cursor.execute(query, (name, contact, phone, email, address))
        conn.commit()

        cursor.close()
        conn.close()

        flash("Supplier added successfully!", "success")

    except Exception as e:
        flash(f"Error adding supplier: {str(e)}", "danger")

    return redirect(url_for('home'))



# VIEW ALL SUPPLIERS

@app.route('/view_suppliers')
def view_suppliers():
    try:
        conn = get_db_connection()
        cursor = conn.cursor(dictionary=True)

        cursor.execute("SELECT * FROM suppliers ORDER BY supplier_id DESC")
        suppliers = cursor.fetchall()

        cursor.close()
        conn.close()

        return render_template("suppliers.html", suppliers=suppliers)

    except Exception as e:
        return f"Error loading suppliers: {str(e)}"

@app.route('/add_item')
def add_item_page():
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)

    cursor.execute("SELECT * FROM suppliers")
    suppliers = cursor.fetchall()

    cursor.close()
    conn.close()

    return render_template("add_item.html", suppliers=suppliers)

@app.route('/add_item_ui', methods=['POST'])
def add_item_ui():
    name = request.form['item_name']
    category = request.form['category']
    supplier_id = request.form['supplier_id']

    conn = get_db_connection()
    cursor = conn.cursor()

    query = """
        INSERT INTO items (item_name, category, supplier_id)
        VALUES (%s, %s, %s)
    """

    cursor.execute(query, (name, category, supplier_id))
    conn.commit()

    cursor.close()
    conn.close()

    return redirect(url_for('view_items'))

@app.route('/items')
def view_items():
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)

    cursor.execute("""
        SELECT items.*, suppliers.supplier_name
        FROM items
        LEFT JOIN suppliers ON items.supplier_id = suppliers.supplier_id
    """)

    items = cursor.fetchall()

    cursor.close()
    conn.close()

    return render_template("items.html", items=items)

@app.route('/inventory')
def view_inventory():
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)

    cursor.execute("""
        SELECT inventory.*, items.item_name
        FROM inventory
        JOIN items ON inventory.item_id = items.item_id
    """)

    inventory = cursor.fetchall()

    #  ALERT LOGIC
    today = datetime.today().date()
    soon = today + timedelta(days=7)

    for item in inventory:
        # LOW STOCK
        item['low_stock'] = item['quantity'] < 10

        # EXPIRY ALERTS
        if item['expiry_date']:
            if item['expiry_date'] < today:
                item['expired'] = True
                item['expiring_soon'] = False
            elif item['expiry_date'] <= soon:
                item['expired'] = False
                item['expiring_soon'] = True
            else:
                item['expired'] = False
                item['expiring_soon'] = False
        else:
            item['expired'] = False
            item['expiring_soon'] = False

    cursor.close()
    conn.close()

    return render_template("inventory.html", inventory=inventory)

@app.route('/add_inventory')
def add_inventory_page():
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)

    cursor.execute("SELECT * FROM items")
    items = cursor.fetchall()

    cursor.close()
    conn.close()

    return render_template("add_inventory.html", items=items)

@app.route('/add_inventory_ui', methods=['POST'])
def add_inventory_ui():
    item_id = request.form['item_id']
    quantity = request.form['quantity']
    expiry_date = request.form['expiry_date']

    conn = get_db_connection()
    cursor = conn.cursor()

    query = """
        INSERT INTO inventory (item_id, quantity, expiry_date)
        VALUES (%s, %s, %s)
    """

    cursor.execute(query, (item_id, quantity, expiry_date))
    conn.commit()

    cursor.close()
    conn.close()

    return redirect(url_for('view_inventory'))

@app.route('/api/chart-data')
def chart_data():
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)

    cursor.execute("""
        SELECT items.item_name, inventory.quantity
        FROM inventory
        JOIN items ON inventory.item_id = items.item_id
    """)

    data = cursor.fetchall()

    labels = [row['item_name'] for row in data]
    quantities = [row['quantity'] for row in data]

    cursor.close()
    conn.close()

    return {
        "labels": labels,
        "data": quantities
    }

@app.route('/api/forecast')
def forecast():
    data = get_forecast_data()
    return data


# RUN APP

if __name__ == '__main__':
    app.run(debug=True)

