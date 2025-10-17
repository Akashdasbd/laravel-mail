<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student List</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f6f8fa;
      margin: 0;
      padding: 40px;
    }
    .container {
      max-width: 900px;
      margin: auto;
      background: #fff;
      padding: 25px 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #2d3436;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }
    th {
      background-color: #0984e3;
      color: white;
    }
    tr:nth-child(even) {
      background-color: #f2f2f2;
    }
    .btn {
      display: inline-block;
      padding: 6px 12px;
      background: #0984e3;
      color: #fff;
      border-radius: 4px;
      text-decoration: none;
        margin-bottom: 15px;
    }
    .btn:hover {
      background: #065fa5;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Student List</h2>
    <a href="{{ route('students.create') }}" class="btn">Add New Student</a>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Address</th>
          <th>Bangla</th>
          <th>English</th>
          <th>Math</th>
          <th>Science</th>
          <th>History</th>
        </tr>
      </thead>
      <tbody>
        <!-- Example static rows -->
        <tr>
          <td>1</td>
          <td>Akash Das</td>
          <td>akash@example.com</td>
          <td>Dhaka</td>
          <td>90</td>
          <td>88</td>
          <td>92</td>
          <td>85</td>
          <td>80</td>
        </tr>
        <tr>
          <td>2</td>
          <td>John Smith</td>
          <td>john@example.com</td>
          <td>Chittagong</td>
          <td>78</td>
          <td>82</td>
          <td>76</td>
          <td>89</td>
          <td>74</td>
        </tr>
      </tbody>
    </table>
  </div>

</body>
</html>
