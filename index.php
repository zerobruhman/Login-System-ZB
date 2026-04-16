<?php
session_start();

$login_berhasil = false;    
$hasil = "";
$username = "";
$password = "";
//database
$user = [
    ["username" => "admin", "password" => "123"],
    ["username" => "jojo", "password" => "ora"],
    ["username" => "dio", "password" => "wry"]
];

if (isset($_POST['username']) && isset($_POST['password'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === ""){
        $hasil = "Username tolong disi!";
    }
    else if ($password === ""){
        $hasil = "Password tolong disi!";
    }
    else {
        foreach ($user as $data_user){
            if ($username === $data_user['username'] && $password === $data_user['password']){
                $login_berhasil = true;
                break;
            }
        }
        if ($login_berhasil){
            $_SESSION['login'] = true;
            $_SESSION['username'] = htmlspecialchars($username);

            header("Location: dashboard.php");
            exit();
        }
        else {
            $hasil = "Username atau Password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<form method="POST">
    <label>Username:</label>
    <input type="text" name="username" placeholder="Username" value="<?php echo htmlspecialchars($username);?>">
    <label>Password:</label>
    <input type="password" name="password" placeholder="Password">
    <button type="submit">Login</button>
</form>

<p><?php echo htmlspecialchars($hasil); ?></p>

</body>
</html>