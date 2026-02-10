<!DOCTYPE html>
<html>
<head>
    <title>Eco-Track Sustainability Form</title>
</head>
<body>

<h2>Eco-Track Sustainability Submission</h2>

<form action="process.php" method="POST">
    
    <label>Full Name:</label><br>
    <input type="text" name="full_name"><br><br>

    <label>Student ID:</label><br>
    <input type="text" name="student_id"><br><br>

    <label>Action Category:</label><br>
    <select name="action_category">
        <option value="Tree Planting">Tree Planting</option>
        <option value="Waste Reduction">Waste Reduction</option>
        <option value="Energy Saving">Energy Saving</option>
    </select><br><br>

    <label>Impact Description:</label><br>
    <textarea name="impact_description" rows="5" cols="30"></textarea><br><br>

    <input type="submit" value="Submit Data">

</form>

</body>
</html>