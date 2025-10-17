<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Report</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #f6f9fc;
      font-family: 'Arial', sans-serif;
    }
    .email-container {
      max-width: 600px;
      background: #ffffff;
      margin: 40px auto;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }
    .header {
      background: #0984e3;
      color: #ffffff;
      text-align: center;
      padding: 20px;
      font-size: 20px;
      font-weight: bold;
      letter-spacing: 1px;
    }
    .content {
      padding: 20px;
      color: #333;
    }
    .content h3 {
      margin-bottom: 10px;
      color: #2d3436;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      border: 1px solid #e0e0e0;
      padding: 10px;
      text-align: left;
      font-size: 14px;
    }
    th {
      background-color: #f1f2f6;
      font-weight: bold;
    }
    .footer {
      background: #f1f2f6;
      text-align: center;
      color: #636e72;
      padding: 15px;
      font-size: 13px;
    }
    @media (max-width: 600px) {
      .email-container {
        margin: 10px;
        border-radius: 0;
      }
    }
  </style>
</head>
<body>

  <div class="email-container">
    <div class="header">
      Student Information Report
    </div>
    <div>
        <p><strong>Name:</strong> {{$name}}</p>
        <p><strong>Address:</strong> {{$address}}</p>
        <p><strong>Email:</strong> {{$email}}</p>
    </div>

    <div class="content">
      <p>Here are your submitted marks:</p>

      <table>
        <thead>
            <tr>
                <th>Subject</th>
                <th>Marks</th>
            </tr>
        </thead>
        <tbody>
            <tr>
              <td><strong>Bangla</strong></td>
              <td>{{$bangla}}</td>
            </tr>
        <tr>
          <td><strong>English</strong></td>
          <td>{{$english}}</td>
        </tr>
        <tr>
          <td><strong>Math</strong></td>
          <td>{{$math}}</td>
        </tr>
        <tr>
          <td><strong>Science</strong></td>
          <td>{{$science}}</td>
        </tr>
        <tr>
          <td><strong>History</strong></td>
          <td>{{$history}}</td>
        </tr>
        <tr>
            <td><strong>Total Marks</strong></td>
            <td>{{$bangla + $english + $math + $science + $history}}</td>
        </tr>
        </tbody>
      </table>

      <p style="margin-top:20px;">If you have any questions, feel free to contact us.</p>
    </div>

    <div class="footer">
      ©  Your School Name | All Rights Reserved
    </div>
  </div>

</body>
</html>
