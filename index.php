<!doctype html>
<html lang="en">
<head>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Save on File</title>
</head>
<body>
<?php
echo '<pre>';


if (isset($_POST['name']) && isset($_POST['surname']) && isset($_POST['email'])){
    $path = "text.txt";
    $file = fopen($path,'a');
    $date = date('Y-m-d H-i-s').':  |  '.$_POST['name'].'  |  '.$_POST['surname'].'  |  '.$_POST['email'];
    fwrite($file,$date);

    fclose($file);
}

echo '</pre>';
?>
<center><div class="form" style="margin: 10%">
    <form action="" method="POST" class="control">
        <label for="name">name :
            <input type="text" name="name">
        </label>
        <label for="surname">surname :
            <input type="text" name="surname">
        </label>
        <label for="email">email :
            <input type="email" name="email">
        </label>
<button type="submit">Save</button>
    </form>
</div></center>



</body>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</html>


