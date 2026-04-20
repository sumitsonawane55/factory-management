<?php 
require_once 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $msg = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO inquiries (name, email, message) VALUES ('$name', '$email', '$msg')";

    if ($conn->query($sql) === TRUE) {
        $message = "<div class='alert alert-success'>Message sent! Our team will contact you soon.</div>";
    } else {
        $message = "<div class='alert alert-error'>Error: " . $conn->error . "</div>";
    }
}

include 'header.php'; 
?>

<section style="margin-top: 4rem;">
    <div class="section-title">
        <p>GET IN TOUCH</p>
        <h2>CONTACT US</h2>
    </div>

    <div class="grid-3" style="grid-template-columns: 1fr 2fr;">
        <div class="card">
            <h3 style="color: var(--primary); margin-bottom: 1rem;">Corporate HQ</h3>
            <p style="margin-bottom: 1rem;"><strong>Address:</strong> 123 Industrial Dr, Metro City</p>
            <p style="margin-bottom: 1rem;"><strong>Email:</strong> sales@precisionfab.com</p>
            <p style="margin-bottom: 1rem;"><strong>Phone:</strong> +1 555-0102</p>
            
            <div style="margin-top: 2rem;">
                <h4 style="margin-bottom: 0.5rem;">Operation Hours</h4>
                <p style="font-size: 0.9rem; color: var(--text-muted);">Office: 09:00 - 18:00 (M-F)</p>
                <p style="font-size: 0.9rem; color: var(--text-muted);">Facility: 24/7 Operations</p>
            </div>
        </div>

        <div class="card">
            <?php echo $message; ?>
            <form action="contact.php" method="POST">
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" name="name" required placeholder="Full Name">
                </div>
                <div class="form-group">
                    <label>Your Email</label>
                    <input type="email" name="email" required placeholder="email@address.com">
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" rows="5" required placeholder="How can we help you?"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
