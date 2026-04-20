<?php 
require_once 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO customers (full_name, email, phone, address, password) VALUES ('$name', '$email', '$phone', '$address', '$password')";

    if ($conn->query($sql) === TRUE) {
        $message = "<div class='alert alert-success'>Registration successful! Welcome to Precision Fab, $name.</div>";
    } else {
        $message = "<div class='alert alert-error'>Registration failed: " . $conn->error . "</div>";
    }
}

include 'header.php'; 
?>

<section style="margin-top: 4rem;">
    <div class="section-title">
        <p>ENTERPRISE PARTNERSHIP</p>
        <h2>CUSTOMER REGISTRATION</h2>
    </div>

    <div class="grid-3" style="gap: 2rem; margin-bottom: 4rem;">
        <div class="card" style="text-align: center;">
            <h3 style="color: var(--primary);">Global Shipping</h3>
            <p style="margin-top: 1rem; color: var(--text-muted);">Access our international logistics network for seamless delivery.</p>
        </div>
        <div class="card" style="text-align: center; border: 1px solid var(--primary);">
            <h3 style="color: var(--primary);">Bulk Pricing</h3>
            <p style="margin-top: 1rem; color: var(--text-muted);">Registered partners receive exclusive volume discounts on all catalog items.</p>
        </div>
        <div class="card" style="text-align: center;">
            <h3 style="color: var(--primary);">24/7 Support</h3>
            <p style="margin-top: 1rem; color: var(--text-muted);">Priority technical assistance for all industrial components.</p>
        </div>
    </div>

    <div style="max-width: 600px; margin: 0 auto;">
        <div class="card">
            <h3 style="margin-bottom: 2rem; text-align: center;">Join the Network</h3>
            <?php echo $message; ?>
            <form action="registration.php" method="POST">
                <div class="form-group">
                    <label>Company / Full Name</label>
                    <input type="text" name="full_name" required placeholder="Precision Engineering Ltd.">
                </div>
                <div class="form-group">
                    <label>Business Email</label>
                    <input type="email" name="email" required placeholder="procurement@company.com">
                </div>
                <div class="form-group">
                    <label>Contact Phone</label>
                    <input type="tel" name="phone" required placeholder="+1 555-0123">
                </div>
                <div class="form-group">
                    <label>Business Address</label>
                    <textarea name="address" required placeholder="123 Industrial Park, City, Country" style="height: 100px;"></textarea>
                </div>
                <div class="form-group">
                    <label>Create Password</label>
                    <input type="password" name="password" required placeholder="********">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Create Account</button>
            </form>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
