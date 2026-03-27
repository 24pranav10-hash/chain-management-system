<?php
$conn = new mysqli("localhost", "root", "", "group_management");

// ADD COMPANY
$msg = "";
if (isset($_POST['add'])) {
    $name = $_POST['company_name'];
    $gst = $_POST['gstn_no'];
    $group = $_POST['group_id'];

    if ($name == "" || $gst == "") {
        $msg = "All fields required";
    } else {
        $check = $conn->query("SELECT * FROM chains WHERE gstn_no='$gst'");
        if ($check->num_rows > 0) {
            $msg = "GST already exists";
        } else {
            $conn->query("INSERT INTO chains (company_name, gstn_no, group_id) 
                          VALUES ('$name','$gst','$group')");
            header("Location: chain.php");
        }
    }
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("UPDATE chains SET is_active=0 WHERE chain_id=$id");
    header("Location: chain.php");
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['company_name'];
    $gst = $_POST['gstn_no'];
    $group = $_POST['group_id'];

    $conn->query("UPDATE chains SET company_name='$name', gstn_no='$gst', group_id='$group' WHERE chain_id=$id");
    header("Location: chain.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Chains</title>
<style>
body { font-family: Arial; background:#f4f4f4; }
.container { width:80%; margin:auto; background:white; padding:20px; }
input, select { padding:8px; margin:5px; }
button { padding:8px; }
</style>
</head>
<body>

<div class="container">
<h2>Manage Chain / Company</h2>

<form method="POST">
    <input type="text" name="company_name" placeholder="Company Name">
    <input type="text" name="gstn_no" placeholder="GST Number">

    <select name="group_id">
        <option value="">Select Group</option>
        <?php
        $groups = $conn->query("SELECT * FROM groups WHERE is_active=1");
        while ($g = $groups->fetch_assoc()) {
            echo "<option value='{$g['group_id']}'>{$g['group_name']}</option>";
        }
        ?>
    </select>

    <button name="add">Add Company</button>
</form>

<p style="color:red;"><?php echo $msg; ?></p>

<hr>

<form method="GET">
    <select name="filter">
        <option value="">Filter by Group</option>
        <?php
        $groups = $conn->query("SELECT * FROM groups WHERE is_active=1");
        while ($g = $groups->fetch_assoc()) {
            echo "<option value='{$g['group_id']}'>{$g['group_name']}</option>";
        }
        ?>
    </select>
    <button>Filter</button>
</form>

<table border="1" width="100%">
<tr>
<th>ID</th>
<th>Group</th>
<th>Company</th>
<th>GST</th>
<th>Edit</th>
<th>Delete</th>
</tr>

<?php
$where = "";
if (isset($_GET['filter']) && $_GET['filter'] != "") {
    $gid = $_GET['filter'];
    $where = "AND c.group_id=$gid";
}

$query = "
SELECT c.*, g.group_name 
FROM chains c 
JOIN groups g ON c.group_id = g.group_id 
WHERE c.is_active=1 $where
";

$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
?>

<tr>
<td><?php echo $row['chain_id']; ?></td>
<td><?php echo $row['group_name']; ?></td>

<td>
<form method="POST">
<input type="hidden" name="id" value="<?php echo $row['chain_id']; ?>">
<input type="text" name="company_name" value="<?php echo $row['company_name']; ?>">
</td>

<td>
<input type="text" name="gstn_no" value="<?php echo $row['gstn_no']; ?>">
</td>

<td>
<select name="group_id">
<?php
$groups = $conn->query("SELECT * FROM groups WHERE is_active=1");
while ($g = $groups->fetch_assoc()) {
    $selected = ($g['group_id'] == $row['group_id']) ? "selected" : "";
    echo "<option value='{$g['group_id']}' $selected>{$g['group_name']}</option>";
}
?>
</select>
<button name="update">Update</button>
</form>
</td>

<td>
<a href="?delete=<?php echo $row['chain_id']; ?>">
<button>Delete</button>
</a>
</td>
</tr>

<?php } ?>
</table>

</div>
</body>
</html>