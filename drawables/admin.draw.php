<?php

function drawAdmin($select) { ?>
    <section id="sub-header">
        <a href="../viewer/admin.php?select=dashboard" <?=$select == "dashboard" ? 'selected' : ''?>>STATISTICS</a>
        <a href="../viewer/admin.php?select=promote" <?=$select == "promote" ? 'selected' : ''?>>PROMOTE USERS</a>
        <a href="../viewer/admin.php?select=category" <?=$select == "category" ? 'selected' : ''?>>ADD/REMOVE CATEGORY</a>
    </section>
    
    <?php
        if ($select == 'promote') drawPromote();
        else if ($select == 'category') drawCategory();
        else drawDashboard();
    ?>
<?php }

function drawDashboard() { 

    $db = getDbConnection();
    
    $stmt = $db->query("SELECT COUNT(*) AS total_users FROM Account");
    $totalUsers = $stmt->fetch()['total_users'];
    
    $stmt = $db->query("SELECT COUNT(*) AS total_admins FROM Admin");
    $totalAdmins = $stmt->fetch()['total_admins'];
    
    $stmt = $db->query("SELECT COUNT(*) AS total_freelancers FROM Admin");
    $totalFreelancers = $stmt->fetch()['total_freelancers'];
    
    $stmt = $db->query("SELECT COUNT(*) AS total_categories FROM Category");
    $totalCategories = $stmt->fetch()['total_categories'];
    
    $stmt = $db->query("SELECT COUNT(*) AS total_services FROM Service");
    $totalServices = $stmt->fetch()['total_services'];

    $stmt = $db->query("SELECT COUNT(*) AS total_reviews FROM Review");
    $totalReviews = $stmt->fetch()['total_reviews'];

    $stmt = $db->query("SELECT COUNT(*) AS total_orders FROM Payment");
    $totalOrders = $stmt->fetch()['total_orders'];

    $stmt = $db->query("SELECT COUNT(*) AS total_messages FROM Message");
    $totalMessages = $stmt->fetch()['total_messages'];
    ?>

    <section id="admin-dashboard" class="admin-box">
        <h3>Statistics</h3>       
        <ul>
            <li><strong>Total Users:</strong> <?= htmlspecialchars($totalUsers) ?></li>
            <li><strong>Total Admins:</strong> <?= htmlspecialchars($totalAdmins) ?></li>
            <li><strong>Total Freelancers:</strong> <?= htmlspecialchars($totalFreelancers) ?></li>
            <li><strong>Total Categories:</strong> <?= htmlspecialchars($totalCategories) ?></li>
            <li><strong>Total Services:</strong> <?= htmlspecialchars($totalServices) ?></li>
            <li><strong>Total Reviews:</strong> <?= htmlspecialchars($totalReviews) ?></li>
            <li><strong>Total Orders:</strong> <?= htmlspecialchars($totalOrders) ?></li>
            <li><strong>Total Messages:</strong> <?= htmlspecialchars($totalMessages) ?></li>
        </ul>
    </section>
<?php }


function drawPromote() { ?>
    <section id="admin-promote" class="admin-box">
        <h3>Promote Users to Admin</h3>

        <form class="promote-form" method="post" action="../action/promote_user.php">
            <input type="email" name="email" placeholder="example@gmail.com" required>
            <button type="submit">Promote</button>
        </form>

        <h3>Remove Admin</h3>
        <form class="promote-form" method="post" action="../action/remove_admin.php">
            <input type="email" name="email" placeholder="example@gmail.com" required>
            <button type="submit">Remove Admin</button>
        </form>
    </section>
<?php }


function drawCategory() { ?>
    <section id="admin-category" class="admin-box">
        <h3>Add New Service Category</h3>
        
        <form class="category-form" method="post" action="../action/add-category.php">
            <input type="text" name="name" placeholder="Category Name" required>
            <input type="text" name="description" placeholder="Category Description (optional)">
            <button type="submit">Add Category</button>
        </form>
        
        <h3 style="margin-top: 2rem;">Remove Service Category</h3>
        <form class="category-form" method="post" action="../action/remove-category.php">
            <input type="text" name="name" placeholder="Category Name to Remove" required>
            <button type="submit">Remove Category</button>
        </form>
    </section>
<?php }
