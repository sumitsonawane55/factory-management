<?php 
require_once 'db.php';
$message = "";

// Get products for the dropdown
$inventory_query = "SELECT * FROM inventory";
$inventory_result = $conn->query($inventory_query);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['customer_email']);
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    // Check if customer exists
    $check_customer = "SELECT id FROM customers WHERE email = '$email'";
    $customer_res = $conn->query($check_customer);

    if ($customer_res->num_rows > 0) {
        $customer_data = $customer_res->fetch_assoc();
        $customer_id = $customer_data['id'];

        // Get product price
        $price_query = "SELECT price FROM inventory WHERE id = $product_id";
        $price_res = $conn->query($price_query);
        $product_data = $price_res->fetch_assoc();
        $total_price = $product_data['price'] * $quantity;

        $sql = "INSERT INTO orders (customer_id, product_id, quantity, total_price) VALUES ($customer_id, $product_id, $quantity, $total_price)";
        if ($conn->query($sql) === TRUE) {
            $message = "<div class='alert alert-success'>Order placed successfully! Check your dashboard for production updates.</div>";
        } else {
            $message = "<div class='alert alert-error'>Order error: " . $conn->error . "</div>";
        }
    } else {
        $message = "<div class='alert alert-error'>Customer email not found. Please register as a partner first!</div>";
    }
}

include 'header.php'; 
?>

<section style="margin-top: 4rem;">
    <div class="section-title">
        <p>INDUSTRIAL CATALOG</p>
        <h2>COMPONENTS & EQUIPMENT</h2>
    </div>

    <div style="max-width: 1000px; margin: 0 auto;" class="grid-3">
        <?php 
        $inventory_result_display = $conn->query($inventory_query);
        while($row = $inventory_result_display->fetch_assoc()): 
        ?>
        <div class="card" style="padding: 1.5rem;">
            <span style="font-size: 0.7rem; color: var(--primary); font-weight: bold;"><?php echo $row['sku']; ?></span>
            <h4 style="margin: 0.5rem 0;"><?php echo $row['product_name']; ?></h4>
            <p style="font-size: 0.8rem; margin-bottom: 1rem; color: var(--text-muted);"><?php echo $row['description']; ?></p>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: 800; color: var(--primary);">$<?php echo number_format($row['price'], 2); ?></span>
                <span style="font-size: 0.7rem;">Stock: <?php echo $row['stock_quantity']; ?></span>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <div style="max-width: 600px; margin: 4rem auto;">
        <div class="card">
            <h3 style="text-align: center; margin-bottom: 2rem;">Place Purchase Order</h3>
            <?php echo $message; ?>
            <form action="products.php" method="POST">
                <div class="form-group">
                    <label>Partner Email</label>
                    <input type="email" name="customer_email" required placeholder="procurement@company.com">
                </div>
                <div class="grid-3" style="grid-template-columns: 2fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Select Component</label>
                        <select name="product_id" required>
                            <?php 
                            $inventory_result->data_seek(0);
                            while($row = $inventory_result->fetch_assoc()): 
                            ?>
                            <option value="<?php echo $row['id']; ?>"><?php echo $row['product_name']; ?> ($<?php echo number_format($row['price'], 2); ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" name="quantity" value="1" min="1" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Submit Order</button>
            </form>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
