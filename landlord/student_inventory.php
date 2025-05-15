<!DOCTYPE html>
<html>
<head>
    <title>Student Inventory Table</title>
    <link rel="stylesheet" href="css/student_inventory.css">
</head>
<body>

<div class="header-bar">
    <div class="search-bar">
        <input type="text" placeholder="Search student...">
        <button>Search</button>
    </div>
    <button class="add-btn"><a href="views_students/student_form.php">Add Student</a></button>
</div>

<table>
    <tr>
        <th>Room ID</th>
        <th>Student ID</th>
        <th>Student Name</th>
        <th>Student Status</th>
        <th>Actions</th>
    </tr>

    <tr>
        <td>101</td>
        <td>S001</td>
        <td>Alice Johnson</td>
        <td>Active</td>
        <td class="action-buttons">
            <button>View</button>
            <button>Edit</button>
            <button>Delete</button>
        </td>
    </tr>
</table>

</body>
</html>
