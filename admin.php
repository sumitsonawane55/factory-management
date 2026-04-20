<?php 
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
require_once 'db.php';

$view = isset($_GET['view']) ? $_GET['view'] : 'orders';

include 'header.php'; 
?>

<section style="margin-top: 4rem;">
    <div class="section-title">
        <p>OPERATIONS CONTROL</p>
        <h2>FACTORY DASHBOARD</h2>
    </div>

    <div class="dashboard-grid">
        <aside class="sidebar">
            <h3 style="margin-bottom: 2rem; font-size: 1rem;">Navigation</h3>
            <ul>
                <li><a href="?view=orders" class="<?php echo $view == 'orders' ? 'active' : ''; ?>">Orders</a></li>
                <li><a href="?view=inventory" class="<?php echo $view == 'inventory' ? 'active' : ''; ?>">Inventory</a></li>
                <li><a href="?view=staff" class="<?php echo $view == 'staff' ? 'active' : ''; ?>">Staff</a></li>
                <li><a href="?view=customers" class="<?php echo $view == 'customers' ? 'active' : ''; ?>">Customers</a></li>
                <li><a href="?view=inquiries" class="<?php echo $view == 'inquiries' ? 'active' : ''; ?>">Inquiries</a></li>
                <li style="margin-top: 2rem;"><a href="logout.php" style="color: #f44336;">Logout</a></li>
            </ul>
        </aside>

        <main class="card" style="padding: 1.5rem; overflow-x: auto;">
            <?php if ($view == 'orders'): ?>
                <h3>Purchase Orders</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Partner</th>
                            <th>Component</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res = $conn->query("SELECT o.id, c.full_name as customer_name, i.product_name, o.quantity, o.total_price, o.status 
                                           FROM orders o 
                                           JOIN customers c ON o.customer_id = c.id 
                                           JOIN inventory i ON o.product_id = i.id 
                                           ORDER BY o.id DESC");
                        while($row = $res->fetch_assoc()):
                        ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo $row['customer_name']; ?></td>
                            <td><?php echo $row['product_name']; ?></td>
                            <td><?php echo $row['quantity']; ?></td>
                            <td><span style="color: var(--primary);">$<?php echo number_format($row['total_price'], 2); ?></span></td>
                            <td><span style="font-size: 0.8rem; padding: 0.3rem 0.6rem; border-radius: 4px; background: rgba(243, 156, 18, 0.1); color: var(--primary);"><?php echo $row['status']; ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

            <?php elseif ($view == 'inventory'): ?>
                <h3>Stock Inventory</h3>
                <table>
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Product Name</th>
                            <th>Unit Price</th>
                            <th>Stock</th>
                            <th>Category</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res = $conn->query("SELECT * FROM inventory ORDER BY product_name ASC");
                        while($row = $res->fetch_assoc()):
                        ?>
                        <tr>
                            <td style="font-family: monospace; font-size: 0.8rem;"><?php echo $row['sku']; ?></td>
                            <td><?php echo $row['product_name']; ?></td>
                            <td>$<?php echo number_format($row['price'], 2); ?></td>
                            <td style="color: <?php echo $row['stock_quantity'] < 20 ? '#f44336' : '#4caf50'; ?>;">
                                <?php echo $row['stock_quantity']; ?>
                            </td>
                            <td><?php echo $row['category']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

            <?php elseif ($view == 'staff'): ?>
                <h3>Factory Staff</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Shift</th>
                            <th>Salary</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res = $conn->query("SELECT * FROM employees ORDER BY name ASC");
                        while($row = $res->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['role']; ?></td>
                            <td><?php echo $row['shift']; ?></td>
                            <td>$<?php echo number_format($row['salary'], 2); ?>/mo</td>
                            <td><span style="color: <?php echo $row['status'] == 'Active' ? '#4caf50' : '#f44336'; ?>;"><?php echo $row['status']; ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

            <?php elseif ($view == 'customers'): ?>
                <h3>Registered Partners</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Company Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res = $conn->query("SELECT * FROM customers ORDER BY id DESC");
                        while($row = $res->fetch_assoc()):
                        ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo $row['full_name']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['phone']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

            <?php elseif ($view == 'inquiries'): ?>
                <h3>Industrial Inquiries</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res = $conn->query("SELECT * FROM inquiries ORDER BY id DESC");
                        while($row = $res->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['message']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </main>
    </div>
</section>

<?php include 'footer.php'; ?>
