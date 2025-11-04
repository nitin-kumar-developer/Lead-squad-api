<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LeadSquared Lead Capture</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            margin: 0;
            padding: 40px;
        }
        .container {
            max-width: 500px;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background-color: #F7941E;
            color: #fff;
            font-weight: bold;
            border: none;
        }
        button:hover {
            background-color: #d67e13;
        }
        h2 {
            text-align: center;
            color: #333;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Lead Capture Form</h2>
    <form action="submit_lead.php" method="POST">
        <label for="name">Full Name</label>
        <input type="text" name="name" id="name" required>

        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" required>

        <label for="mobile">Mobile Number</label>
        <input type="text" name="mobile" id="mobile" required>

        <label for="project">Project Name</label>
        <input type="text" name="project" id="project" required>

        <label for="source">Source</label>
        <select name="source" id="source">
            <option value="Google Ads">Google Ads</option>
            <option value="Facebook Ads">Facebook Ads</option>
            <option value="Website">Website</option>
        </select>

        <button type="submit">Submit Lead</button>
    </form>
</div>
</body>
</html>
