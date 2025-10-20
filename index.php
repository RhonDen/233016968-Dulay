<html>
<body>
<style>

        
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;    
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #3498db;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: 100% 100%;
            background-position: center;
            
        }
        .container {
            background-color:rgba(255, 255, 255, 0.43);
            padding: 80px;
            border-radius: 22px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            border: 2px solid #3498db;
            text-align: center;
            max-width: 500px;
        }
        h1 {
            color: #2c3e50;
            margin-bottom: 30px;
        }

</style>
<div class="container">

<form action="wallpaper.html" method="get">
    <label for="name">Your Name:</label>
    <input type="text" id="name" name="name" required />
    E-mail: <input type="text" name="email"><br>
    <button type="submit">Submit</button>
  </form>

</div>


</body>
</html>