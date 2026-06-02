
<?php

if(isset($_POST['name'])) {

    if(empty($_POST['name'])) {
        echo "Name field cannot be empty";
    } else {
        echo "Welcome " . htmlspecialchars($_POST['name']);
    }

}

?>
<form action="" method="post">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name">
    <input type="submit" value="Submit">
</form>
