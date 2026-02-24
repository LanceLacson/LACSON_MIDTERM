<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
table, th, td {
  border: 1px solid black; /* Sets width, style, and color for all elements */
  border-collapse: collapse; /* Merges adjacent borders into a single line */
}
th, td {
  padding: 10px; /* Adds space between the content and the border */
}
</style>

<p>Lance Lacson - BSCS</p>
<a href="http://127.0.0.1:8000/features">features</a>
<h1>Laravel Features</h1>
<table>

  <tr>
    <th>ID</th>
    <th>Feature Name</th>
    <th>Description</th>
  </tr>

  <tr>
    <td>1</td>
    <td>Model</td>
    <td>Stores designated data but does not perform logic, communicates with the database via eloquent ORM, also communicates to the controller.</td>
  </tr>

  <tr>
    <td>2</td>
    <td>View</td>
    <td>Governs what the user can see and interact with. Holds the UI logic, can be changed according to the controller and usually oversees the blade templates.</td>
  </tr>

  <tr>
    <td>3</td>
    <td>Controller</td>
    <td>Controls most of the flow of data within the site. A mediator that allows communication between model and view. Handles each request separately</td>
  </tr>

  <tr>
    <td>4</td>
    <td>Routes</td>
    <td>Controls what the URL shows, usually the first thing that the user interacts with. Commuicates requests to the middleware.</td>
  </tr>

  <tr>
    <td>5</td>
    <td>Middleware</td>
    <td>A form of security, it inspects incoming requests from the user activity in routes and can terminate or continue the process/request accordingly.</td>
  </tr>

  <tr>
    <td>6 </td>
    <td>Blade Templates</td>
    <td>Malleable UI that changes based on what the controller has received from the model's exchange with the database. Constantly refreshes and changes based on user input and site output.</td>
  </tr>

  <tr>
    <td>7</td>
    <td>Migrations</td>
    <td>Version control for the laravel site and database, allows the creator to share or preserve the program's schema for future use.</td>
  </tr>

  <tr>
    <td>8</td>
    <td>Seeders</td>
    <td>Allows the user to input "fake" information into pre-existing tables and databases for easier prototyping, testing, and troubleshooting.</td>
  </tr>

  <tr>
    <td>9</td>
    <td>Database</td>
    <td>What actually holds the information and data of the site, also performs most SQL commands. Communicates to the model through the eloquent ORM</td>
  </tr>

  <tr>
    <td>10 </td>
    <td>Eloquent ORM</td>
    <td>A "translator" that lets the model execute SQL commands on the database</td>
  </tr>
</table>

<p>
© 2025 Web Development Technologies - Midterm Exam
</p>

<body>
    
</body>
</html>