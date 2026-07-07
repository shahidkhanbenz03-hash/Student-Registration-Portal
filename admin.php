<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db_connect.php';

/* ===============================
   DASHBOARD STATISTICS
================================= */

// Total Students
$totalStudents = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM students"));

// Today's Registrations
$today = date("Y-m-d");

$todayResult = mysqli_query($conn,
"SELECT COUNT(*) AS total
FROM students
WHERE DATE(created_at)='$today'");

$todayStudents = mysqli_fetch_assoc($todayResult)['total'];

// Monthly Registrations
$month = date("Y-m");

$monthResult = mysqli_query($conn,
"SELECT COUNT(*) AS total
FROM students
WHERE DATE_FORMAT(created_at,'%Y-%m')='$month'");

$monthStudents = mysqli_fetch_assoc($monthResult)['total'];

// Total Courses
$totalCourses = 5;

/* ===============================
   COURSE CHART
================================= */

$chartQuery =
"SELECT course, COUNT(*) AS total
FROM students
GROUP BY course";

$chartResult = mysqli_query($conn,$chartQuery);

$courseNames=[];
$courseTotals=[];

while($row=mysqli_fetch_assoc($chartResult))
{
    $courseNames[]=$row['course'];
    $courseTotals[]=$row['total'];
}

/* ===============================
   REGISTRATION BY DATE
================================= */

$dateQuery=
"SELECT DATE(created_at) AS reg_date,
COUNT(*) AS total
FROM students
GROUP BY DATE(created_at)
ORDER BY reg_date";

$dateResult=mysqli_query($conn,$dateQuery);

$dates=[];
$dateTotals=[];

while($row=mysqli_fetch_assoc($dateResult))
{
    $dates[]=$row['reg_date'];
    $dateTotals[]=$row['total'];
}

/* ===============================
   PAGINATION
================================= */

$limit=5;

$page=isset($_GET['page']) ?
(int)$_GET['page'] : 1;

$start=($page-1)*$limit;

$totalResult=mysqli_query($conn,
"SELECT COUNT(*) AS total FROM students");

$totalRow=mysqli_fetch_assoc($totalResult);

$totalRecords=$totalRow['total'];

$totalPages=ceil($totalRecords/$limit);

/* ===============================
   SEARCH
================================= */

if(isset($_GET['search']) &&
$_GET['search']!="")
{

$search=mysqli_real_escape_string(
$conn,
$_GET['search']
);

$sql="
SELECT *
FROM students
WHERE fullname LIKE '%$search%'
OR email LIKE '%$search%'
OR phone LIKE '%$search%'
LIMIT $start,$limit";

}
else
{

$sql="
SELECT *
FROM students
LIMIT $start,$limit";

}

$result=mysqli_query($conn,$sql);

?> 
<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Admin Dashboard</title>

<link rel="stylesheet" href="style.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>
    <div class="sidebar">
    <h2>🎓 SRP</h2>

    <a href="admin.php" class="active">🏠 Dashboard</a>
    <a href="#students">👨‍🎓 Students</a>
    <a href="excel.php">📊 Export Excel</a>
    <a href="pdf.php" target="_blank">📄 Export PDF</a>
    <a href="logout.php">🚪 Logout</a>
</div>


<div class="main-content">

<div class="dashboard-container">

<h2 class="table-title">
    Student Management System
</h2>
<div class="top-actions">

    <a href="excel.php" class="excel-btn">
        📊 Export Excel
    </a>

    <a href="pdf.php" target="_blank" class="pdf-btn">
        📄 Export PDF
    </a>

    <form method="GET" class="search-box">

        <input
            type="text"
            name="search"
            placeholder="Search Name, Email or Phone"
            value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

        <button type="submit">Search</button>

        <a href="admin.php" class="reset-btn">Reset</a>

    </form>

</div>

<input
type="text"
name="search"
placeholder="Search Name, Email or Phone"
value="<?php
echo isset($_GET['search']) ?
$_GET['search'] : '';
?>">

<button type="submit">

Search

</button>

<a href="admin.php">

Reset

</a>

</form>
<table>

<thead>

<tr>

<th>ID</th>

<th>Photo</th>

<th>Full Name</th>

<th>Email</th>

<th>Phone</th>

<th>Course</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>

<?php

if(
!empty($row['photo']) &&
file_exists("uploads/".$row['photo'])
){

?>

<img
src="uploads/<?php echo $row['photo'];?>"
width="60"
height="60"
style="border-radius:50%;object-fit:cover;">

<?php

}else{

echo "No Photo";

}

?>

</td>

<td><?php echo $row['fullname']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['course']; ?></td>

<td>

<a
class="edit-btn"
href="edit.php?id=<?php echo $row['id']; ?>">

Edit

</a>

<a
class="view-btn"
href="view.php?id=<?php echo $row['id']; ?>">

View

</a>

<a
class="delete-btn"
href="delete.php?id=<?php echo $row['id']; ?>">

Delete

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>
<div class="pagination">

<?php

for($i=1;$i<=$totalPages;$i++)
{

echo "

<a href='admin.php?page=$i'>

$i

</a>

";

}

?>

</div>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard-container">

<div class="dashboard-header">
    <div>
        <h1>🎓 Student Registration Portal</h1>
        <p>Admin Dashboard</p>
    </div>

    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="dashboard-cards">

    <div class="card">
        <h3>Total Students</h3>
        <h2><?php echo $totalStudents; ?></h2>
    </div>

    <div class="card">
        <h3>Today's Registrations</h3>
        <h2><?php echo $todayStudents; ?></h2>
    </div>

    <div class="card">
        <h3>Monthly Registrations</h3>
        <h2><?php echo $monthStudents; ?></h2>
    </div>

    <div class="card">
        <h3>Total Courses</h3>
        <h2><?php echo $totalCourses; ?></h2>
    </div>

</div>

<div class="chart-container">

    <div class="chart-box">
        <h3>Students by Course</h3>
        <canvas id="courseChart"></canvas>
    </div>

    <div class="chart-box">
        <h3>Student Registrations by Date</h3>
        <canvas id="dateChart"></canvas>
    </div>

</div>

<h2>Student Management System</h2>

<div class="action-bar">

    <form method="GET" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="🔍 Search Name, Email or Phone"
            value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

        <button type="submit">Search</button>

        <a href="admin.php">Reset</a>

    </form>

    <div class="export-buttons">

        <a href="excel.php" class="excel-btn">
            📊 Export Excel
        </a>

        <a href="pdf.php" target="_blank" class="pdf-btn">
            📄 Download PDF
        </a>

    </div>

</div>
<table border="1" cellpadding="10" cellspacing="0" width="100%">
<tr>
    <th>ID</th>
    <th>photo</th>
    <th>Full Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>

<td>
<?php
if(!empty($row['photo']) && file_exists("uploads/".$row['photo'])){
?>
    <img src="uploads/<?php echo $row['photo']; ?>"
         width="60"
         height="60"
         style="border-radius:50%; object-fit:cover;">
<?php
}else{
    echo "No Photo";
}
?>
</td>

<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['course']; ?></td>

<td>
<a class="edit-btn" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
<a href="view.php?id=<?php echo $row['id']; ?>"
style="
background:#17a2b8;
color:white;
padding:8px 14px;
text-decoration:none;
border-radius:5px;
margin:0 5px;">
View
</a>

<a class="delete-btn"
   href="delete.php?id=<?php echo $row['id']; ?>"
   onclick="return confirm('Are you sure you want to delete this student?');">
   Delete
</a>
</td>

</tr>

<?php } ?>

</table>
<div style="margin-top:20px; text-align:center;">

<?php
for($i = 1; $i <= $totalPages; $i++){
    echo "<a href='admin.php?page=$i'
    style='padding:10px 15px;
    margin:5px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    border-radius:5px;'>$i</a>";
}
?>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>

// Pie Chart
const courseCtx = document.getElementById('courseChart');

new Chart(courseCtx,{
    type:'pie',
    data:{
        labels: <?php echo json_encode($courseNames); ?>,
        datasets:[{
            data: <?php echo json_encode($courseTotals); ?>,
            backgroundColor:[
                '#2563eb',
                '#22c55e',
                '#f59e0b',
                '#ef4444',
                '#8b5cf6',
                '#06b6d4'
            ]
        }]
    },
    options:{
        responsive:true,
        plugins:{
            legend:{
                position:'bottom'
            }
        }
    }
});

// Bar Chart
const dateCtx = document.getElementById('dateChart');

new Chart(dateCtx,{
    type:'bar',
    data:{
        labels: <?php echo json_encode($dates); ?>,
        datasets:[{
            label:'Registrations',
            data: <?php echo json_encode($dateTotals); ?>,
            backgroundColor:'#2563eb'
        }]
    },
    options:{
        responsive:true,
        scales:{
            y:{
                beginAtZero:true
            }
        }
    }
});

</script>
<footer style="
text-align:center;
padding:20px;
margin-top:40px;
color:#666;
font-size:14px;
">
© 2026 Student Registration Portal | Developed by Shahid Khan
</footer>
</div>
</div>
</div>
</body>
</html>

