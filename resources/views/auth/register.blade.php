
<form method="POST" action="/register">
    @csrf
    <input type="text" name="name" placeholder="Nama" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
    <select name="role" required>
        <option value="pelapor">Pelapor</option>
        <option value="admin">Admin</option>
        <option value="superadmin">Superadmin</option>
    </select>
    <button type="submit">Register</button>
</form>