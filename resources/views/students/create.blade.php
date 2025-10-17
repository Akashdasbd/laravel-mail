<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Information Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f6fa;
      margin: 0;
      padding: 40px;
    }
    .form-container {
      max-width: 600px;
      background: #fff;
      margin: auto;
      padding: 25px 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #2d3436;
    }
    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
    }
    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 15px;
    }
    button {
      width: 100%;
      background: #0984e3;
      color: white;
      border: none;
      padding: 12px;
      font-size: 16px;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #074e8c;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Student Information Form</h2>
    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <label for="name">Full Name:</label>
      <input type="text" id="name" name="name" required>
      
      <label for="email">Email Address:</label>
      <input type="email" id="email" name="email" required>
      
      <label for="address">Address:</label>
      <input type="text" id="address" name="address">

      <h3>Subject Marks</h3>

      <label for="bangla">Bangla:</label>
      <input type="text" id="bangla" name="bangla">

      <label for="english">English:</label>
      <input type="text" id="english" name="english">

      <label for="math">Math:</label>
      <input type="text" id="math" name="math">

      <label for="science">Science:</label>
      <input type="text" id="science" name="science">

      <label for="history">History:</label>
      <input type="text" id="history" name="history">

      <button type="submit">Submit</button>
    </form>
  </div>

</body>
</html>
