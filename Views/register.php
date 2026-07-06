<form action="../controllers/AuthController.php" method="POST">
    <input type="text" name="name" placeholder="Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <select name="role">
        <option value="customer">Customer</option>
        <option value="farmer">Farmer</option>
    </select><br>
    <button type="submit" name="register">Register</button>
</form>
