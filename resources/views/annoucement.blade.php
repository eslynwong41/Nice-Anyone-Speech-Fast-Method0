<!DOCTYPE html>
<html>
<head>
    <title>Create Announcement</title>
</head>
<body>

<h2>Create Announcement</h2>

<form method="POST" action="/admin/announcements">
    @csrf

    <label>Type</label>
    <select name="type">
        <option value="normal">Normal</option>
        <option value="special">Special</option>
    </select>
    <br><br>

    <label>Language</label>
    <input type="text" name="language" placeholder="en / my / cn">
    <br><br>

    <label>Description</label>
    <textarea name="description"></textarea>
    <br><br>

    <label>Status</label>
    <select name="status">
        <option value="1">Active</option>
        <option value="0">Inactive</option>
    </select>
    <br><br>

    <button type="submit">Create</button>
</form>

</body>
</html>
