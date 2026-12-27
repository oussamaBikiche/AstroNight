<?php 
require __DIR__ . '/../config/database.php';
$err='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    

  $name=$_POST["name"];
  $email = $_POST["email"];
  $pass=$_POST["password"];
  $pass_hashed=password_hash($pass,PASSWORD_DEFAULT);


  $stmt=$pdo->prepare('SELECT email FROM utilisateurs where email=:email');

  $result=$stmt->execute([':email'=>$email]);

  if($stmt->fetch()){

$err="Try another email ";

  }
  else{
     $sql="INSERT INTO utilisateurs (nom,email,mot_de_passe) VALUES (:nom,:email,:mot_de_passe)";
    $stmt=$pdo->prepare($sql);
    $check=$stmt->execute([
        ':nom'=>$name,
        ':email'=>$email,
        ':mot_de_passe'=>$pass_hashed,
    ]);




if ($check){
    header("Location: login.php");
    exit();
}
  }
 


}


?>
    

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Sign Up</title>
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center">

    <div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-lg">

        <h1 class="text-3xl font-bold text-center text-gray-800 mb-2">
            Create Account
        </h1>

        <p class="text-gray-500 text-center mb-8">
            Sign up to get started
        </p>

        <form action="#" method="POST" class="space-y-5">

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Full Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your name"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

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
                <?php if($err !==''): ?>
                    <p class="text-red-600 text-sm mb-4"><?= htmlspecialchars($err) ?></p>
                <?php endif ; ?>
               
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
                    minlength="8"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300"
            >
                Create Account
            </button>

        </form>

        <p class="text-center text-gray-500 text-sm mt-6">
            Already have an account?
            <a href="login.php" class="text-blue-600 font-semibold hover:underline">
                Login
            </a>
        </p>
</div>

</body>
</html>
