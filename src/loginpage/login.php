<?php
require __DIR__ . '/../config/database.php';
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){

// print_r($_POST);

$email=$_POST['email'];
$pass=$_POST['password'];

$stmt=$pdo->prepare('SELECT  id,nom,email,mot_de_passe FROM utilisateurs WHERE email=:email ');
$result=$stmt->execute([':email'=>$email]);

$user=$stmt->fetch();

// print_r($user);
// print_r($user['mot_de_passe']);


if($user&&password_verify($pass,$user['mot_de_passe'])){
    header("Location: index.php");
    exit();
}
else{
    $err="password incorrect";
}
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login</title>
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center">

    <div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-lg">

        <h1 class="text-3xl font-bold text-center text-gray-800 mb-2">
            Welcome Back
        </h1>

        <p class="text-gray-500 text-center mb-8">
            Login to your account
        </p>

        <form action="#" method="POST" class="space-y-5">

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="example@email.com"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
                <?php if($err!=''):?>
                 <p class="text-red-600 text-sm mb-4"><?= htmlspecialchars($err) ?></p>
                 <?php endif ?>
            </div>

            <!-- Remember me -->
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 text-sm text-gray-600">
                    <input type="checkbox" name="remember"
                        class="w-4 h-4 accent-blue-600">
                    Remember me
                </label>

                <a href="#" class="text-sm text-blue-600 hover:underline">
                    Forgot password?
                </a>
            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300"
            >
                Login
            </button>

        </form>

        <p class="text-center text-gray-500 text-sm mt-6">
            Don't have an account?
            <a href="signup.php" class="text-blue-600 font-semibold hover:underline">
                Sign Up
            </a>
        </p>

    </div>

</body>
</html>
