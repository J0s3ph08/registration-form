<?php
  if(isset($_POST['sbmt']))
  {
    header('Location:success.php');

  }
?>

<!DOCTYPE html> 

    <html>

      <head> 
          <title> Register </title>
          <link rel="stylesheet" href="assets/stylesheet/style.css">
          <link rel="script" href="assets/script/script.js">
      </head>

      <body>
  <div class="backdraft">
    <div class="form">
      <h1 class="heading">Register Here!</h1>
      <form onsubmit="return validateForm()" method="post">
        <p>First name</p>
        <input class="iptname" type="text" placeholder="Enter first name" required>
        <p>Middle name</p>
        <input class="iptname" type="text" placeholder="Enter middle name" required>
        <p>Last name</p>
        <input class="iptname" type="text" placeholder="Enter last name" required>
        <p>Suffix</p>
        <input class="iptname" type="text" placeholder="Enter suffix">

        <p class="yas">Year and Section</p>
        <span class="year">1</span><input type="checkbox">
        <span class="year">2</span><input type="checkbox">
        <span class="year">3</span><input type="checkbox">

        <span class="section">
          <select class="ddsec">
            <option value="">Section</option>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>
            <option value="E">E</option>
            <option value="F">F</option>
            <option value="G">G</option>
            <option value="H">H</option>
            <option value="I">I</option>
            <option value="J">J</option>
            <option value="K">K</option>
            <option value="L">L</option>
            <option value="M">M</option>
            <option value="N">N</option>
            <option value="O">O</option>
            <option value="P">P</option>
          </select>
        </span>

        <span class="IDno">ID number:</span>
        <span><input type="text"></span>
        <span><input type="text"></span>
        <span><input type="text"></span>

        <p class="tech">Technology</p>
        <select class="diploma">
          <option value="">Diploma in...</option>
          <option value="Electrical">Diploma in Electrical Engineering Technology</option>
          <option value="Computer">Diploma in Computer Engineering Technology</option>
          <option value="Electronics">Diploma in Electronics Engineering Technology</option>
          <option value="Mechanical">Diploma in Mechanical Engineering Technology</option>
        </select>

        <input type="submit" name="sbmt" class="register">

      </form>

      
    </div>
  </div>
</body>

    </html>