<?php include "../db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - SkillPath Finder</title>
</head>
<body>
    <h1>SkillPath Finder</h1>
    {% if error %}<p style="color:red;">{{ error }}</p>{% endif %}
    <form method="POST" action="/">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>
    <h3>Signup</h3>
    <form method="POST" action="/signup">
        <input type="text" name="name" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Signup</button>
    </form>
</body>
</html>
