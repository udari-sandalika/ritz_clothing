<?php 
require_once 'db.php';

// Initialize filter variables
$filter_by = isset($_GET['filter_by']) ? $_GET['filter_by'] : '';
$filter_value = isset($_GET['filter_value']) ? $_GET['filter_value'] : '';

// Build the base SQL query
$sql = "SELECT * FROM employee_details";

// If there's a filter selected, modify the query accordingly
if (!empty($filter_by) && !empty($filter_value)) {
    // Prevent SQL injection by escaping the filter_by and filter_value inputs
    $filter_by = mysqli_real_escape_string($connection, $filter_by);
    $filter_value = mysqli_real_escape_string($connection, $filter_value);

    // For gender, use exact match
    if ($filter_by === 'gender') {
        $sql .= " WHERE $filter_by = '$filter_value'";
    } else {
        $sql .= " WHERE $filter_by LIKE '%$filter_value%'";
    }
}

$result = $connection->query($sql);

// Check for query error
if (!$result) {
    die("Invalid query: " . $connection->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <link rel="stylesheet" href="css/admin-table.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Ritz Training & Development</title>
    <script>
    function confirmDelete(empId) {
        return confirm('Are you sure you want to delete the employee with ID: ' + empId + '?');
    }

    // Clear the form fields
    function clearForm() {
        document.getElementById('filter_by').selectedIndex = 0;
        updateInputType(); // Reset the filter_value field to default text input
        window.location.href = 'admin-user-view.php'; // Reload the page to reset the filter
    }

    // Function to change input field type based on selected filter_by option
    function updateInputType() {
        var filterBy = document.getElementById('filter_by').value;
        var filterValueContainer = document.getElementById('filter_value_container');
        
        if (filterBy === 'gender') {
            // If filter_by is 'gender', change to a dropdown
            filterValueContainer.innerHTML = `
                <select name="filter_value" id="filter_value">
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            `;
        } else if (filterBy === 'startDate') {
            // If 'startDate' is selected, show a date picker
            filterValueContainer.innerHTML = `
                <input type="date" name="filter_value" id="filter_value" placeholder="Select Date">
            `;
        } else {
            // For other options, keep it as a text input
            filterValueContainer.innerHTML = `
                <input type="text" name="filter_value" id="filter_value" placeholder="Enter Value">
            `;
        }
    }
    </script>
</head>
<body>
    <header>
        <div class="navbar">
            <div class="nav-links">
                <div class="logo">
                    <img src="../ritz_clothing/Images/logo.png" alt="Logo">
                </div>
                <div class="heading">RITZ CLOTHING</div>
            </div>
            <ul class="links">
                <li><a href="admin-home.php">Home</a></li>
                <li class="user-logout"><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </header>

    <div class="container">
        <h1>List of Employees</h1>
        <div class="filter-section">
            <a href="admin-home.php"><button class="new-employee-btn">Add New Employee</button></a>
            
            <form method="GET" action="admin-user-view.php" class="filter-form">
                <label for="filter_by">Filter By:</label>
                <select name="filter_by" id="filter_by" onchange="updateInputType()">
                    <option value="">Select</option>
                    <option value="emp_id" <?= ($filter_by == 'emp_id') ? 'selected' : ''; ?>>Employee ID</option>
                    <option value="nic" <?= ($filter_by == 'nic') ? 'selected' : ''; ?>>NIC</option>
                    <option value="branch" <?= ($filter_by == 'branch') ? 'selected' : ''; ?>>Branch</option>
                    <option value="fullName" <?= ($filter_by == 'fullName') ? 'selected' : ''; ?>>Name</option>
                    <option value="gender" <?= ($filter_by == 'gender') ? 'selected' : ''; ?>>Gender</option>
                    <option value="startDate" <?= ($filter_by == 'startDate') ? 'selected' : ''; ?>>Start Date</option>
                </select>

                <label for="filter_value">Value:</label>
                <div id="filter_value_container">
                    <!-- Dynamic input field will be rendered here -->
                    <input type="text" name="filter_value" id="filter_value" value="<?= htmlspecialchars($filter_value); ?>" placeholder="Enter Value">
                </div>
                <div class="filter_button">
                    <button type="submit" class="search-btn">Search</button>
                    <button type="button" class="clear-btn" onclick="clearForm()">Clear</button>
                </div>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Employee ID</th>
                    <th>Name with Initials</th>
                    <th>Full Name</th>
                    <th>NIC</th>
                    <th>Gender</th>
                    <th>Birthday</th>
                    <th>Email</th>
                    <th>Contact Number</th>
                    <th>Address</th>
                    <th>Branch</th>
                    <th>Start Date</th>
                    <th>Display Name</th>
                    <th>Action</th>   
                </tr> 
            </thead>
            <tbody>
            <?php 
                $counter = 1; // Initialize counter variable

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()){
                        // Output HTML with properly escaped PHP variables
                        echo "<tr>
                            <td>$counter. " . htmlspecialchars($row['emp_id']) . "</td>
                            <td>" . htmlspecialchars($row['initials']) . "</td>
                            <td>" . htmlspecialchars($row['fullName']) . "</td>
                            <td>" . htmlspecialchars($row['nic']) . "</td>
                            <td>" . htmlspecialchars($row['gender']) . "</td>
                            <td>" . htmlspecialchars($row['dob']) . "</td>
                            <td>" . htmlspecialchars($row['email']) . "</td>
                            <td>" . htmlspecialchars($row['contactNo']) . "</td>
                            <td>" . htmlspecialchars($row['address']) . "</td>
                            <td>" . htmlspecialchars($row['branch']) . "</td>
                            <td>" . htmlspecialchars($row['startDate']) . "</td>
                            <td>" . htmlspecialchars($row['display_name']) . "</td>
                            <td>
                                <a href='admin-user-edit.php?id=" . htmlspecialchars($row['emp_id']) . "' class='btn edit-btn'>Edit</a>
                                <a href='admin-user-delete.php?id=" . htmlspecialchars($row['emp_id']) . "' 
                                   class='btn delete-btn' 
                                   onclick='return confirmDelete(\"" . htmlspecialchars($row['emp_id']) . "\")'>Delete</a>
                            </td>
                        </tr>";
                        $counter++; // Increment counter variable
                    }
                } else {
                    // Show a message if no records found
                    echo "<tr><td colspan='14'>No information available for filter \"$filter_by\" = \"$filter_value\".</td></tr>";
                }
            ?>
            </tbody>
        </table>
    </div>
</body>
</html>
