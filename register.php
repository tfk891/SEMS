<form action="php/register.php" method="POST">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <select name="role">
        <option value="participant">Participant</option>
        <option value="organizer">Organizer</option>
        <option value="admin">Admin</option>
    </select>
    <input type="submit" value="Register">
</form>