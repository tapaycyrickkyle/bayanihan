<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/png" href="images/Official Bayanihan Logo.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="other.css?v=41">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400..800&family=Poppins:wght@100..900&display=swap" rel="stylesheet">
    <link
      href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="output.css?v=41">
    <title>Sign in to Bayanihan</title>
</head>
<body class="font-poppins bg-dark-modeB flex flex-col min-h-screen">

<?php if (isset($_SESSION['login_success']) && $_SESSION['login_success']): ?>
<script>
    Swal.fire({
        title: "Welcome Back!",
        text: "Ready to make a difference in your community?",
        icon: "success",
        timer: 2000,
        showConfirmButton: false
    }).then(() => {
        window.location.href = "bayanihan.php";
    });
</script>
<?php unset($_SESSION['login_success']); endif; ?>

<?php if (isset($_SESSION['login_admin']) && $_SESSION['login_admin']): ?>
<script>
    Swal.fire({
        title: "Welcome Back Admin!",
        text: "Logged in successfully",
        icon: "success",
        timer: 2000,
        showConfirmButton: false
    }).then(() => {
        window.location.href = "admin.php";
    });
</script>
<?php unset($_SESSION['login_admin']); endif; ?>

<?php if (isset($_SESSION['error'])): ?>
<script>
    Swal.fire({
        title: "Sign In Failed",
        html: "Invalid email or password.<br><small>Please check your credentials and try again.</small>",
        icon: "error",
        timer: 2000,
        showConfirmButton: false
    }).then(() => {
        window.location.href = "signIn_page.php";
    });
</script>
<?php unset($_SESSION['error']); endif; ?>

    <header class="navbar bg-transparent fixed top-0 w-full flex justify-between p-5">
      <a href="signIn_page.php" class="text-4xl font-black font-baloo text-blue-500">B</a>
        <label class="swap swap-rotate js-theme-toggle transform hover:scale-120 transition duration-300">
          <input type="checkbox" />

          <svg
              class="swap-off h-8 w-8 fill-current text-yellow-400"
              xmlns="http://www.w3.org/2000/svg"
              viewBox="0 0 24 24">
              <path
              d="M5.64,17l-.71.71a1,1,0,0,0,0,1.41,1,1,0,0,0,1.41,0l.71-.71A1,1,0,0,0,5.64,17ZM5,12a1,1,0,0,0-1-1H3a1,1,0,0,0,0,2H4A1,1,0,0,0,5,12Zm7-7a1,1,0,0,0,1-1V3a1,1,0,0,0-2,0V4A1,1,0,0,0,12,5ZM5.64,7.05a1,1,0,0,0,.7.29,1,1,0,0,0,.71-.29,1,1,0,0,0,0-1.41l-.71-.71A1,1,0,0,0,4.93,6.34Zm12,.29a1,1,0,0,0,.7-.29l.71-.71a1,1,0,1,0-1.41-1.41L17,5.64a1,1,0,0,0,0,1.41A1,1,0,0,0,17.66,7.34ZM21,11H20a1,1,0,0,0,0,2h1a1,1,0,0,0,0-2Zm-9,8a1,1,0,0,0-1,1v1a1,1,0,0,0,2,0V20A1,1,0,0,0,12,19ZM18.36,17A1,1,0,0,0,17,18.36l.71.71a1,1,0,0,0,1.41,0,1,1,0,0,0,0-1.41ZM12,6.5A5.5,5.5,0,1,0,17.5,12,5.51,5.51,0,0,0,12,6.5Zm0,9A3.5,3.5,0,1,1,15.5,12,3.5,3.5,0,0,1,12,15.5Z" />
          </svg>

          <svg
              class="swap-on h-7 w-7 fill-current text-blue-500"
              xmlns="http://www.w3.org/2000/svg"
              viewBox="0 0 24 24">
              <path
              d="M21.64,13a1,1,0,0,0-1.05-.14,8.05,8.05,0,0,1-3.37.73A8.15,8.15,0,0,1,9.08,5.49a8.59,8.59,0,0,1,.25-2A1,1,0,0,0,8,2.36,10.14,10.14,0,1,0,22,14.05,1,1,0,0,0,21.64,13Zm-9.5,6.69A8.14,8.14,0,0,1,7.08,5.22v.27A10.15,10.15,0,0,0,17.22,15.63a9.79,9.79,0,0,0,2.1-.22A8.11,8.11,0,0,1,12.14,19.73Z" />
          </svg>
      </label>
    </header>

    <main class="w-full flex min-h-screen justify-center items-center px-4">
      <fieldset class="fieldset bg-dark-modeF border-dark-mode rounded-xl max-w-[30rem] min-w-[25rem] px-9 py-8 shadow-xl">

       <h1 class="text-3xl font-semibold text-center">Sign In</h1>
          <form action="signIn_authentication.php" method="POST">
            <div class="mt-4">
              <label class="font-medium text-sm">Email</label>
              <input type="email" name="email" class="input outline-none w-full mt-1 bg-dark-modeF border-dark-mode" placeholder="Email" required />
            </div>
            <div class="mt-5">
              <label class="font-medium text-sm">Password</label>
              <div class="w-full bg-dark-modeF relative">
                  <input id="inputText" type="password" name="password" class="input outline-none bg-dark-modeF border-dark-mode w-full mt-1 pr-9" placeholder="Password" required/>
                  <button type="button" onclick="passView()" class="absolute top-4 right-3 text-gray-600 z-10 cursor-pointer"><i id="eyeIcon" class="fa-regular fa-eye text-sm"></i></button>
              </div>
            </div>
            <button type="submit" class="btn text-white bg-blue-500 rounded-md mt-6 w-full p-5 hover:bg-blue-700 transition ease-in-out duration-300">Sign in</button>
          </form>
          <div class="flex items-center mt-2 mb-1">
            <div class="flex-grow border-t border-gray-500"></div>
            <span class="mx-4 text-base text-sm">or</span>
            <div class="flex-grow border-t border-gray-500"></div>
          </div>
          <p class="text-center">New to Bayanihan? <a href="signUp_page.php" class="text-blue-500 hover:underline">Create an account</a></p>
      </fieldset>
    </main>

    <footer class="w-full bg-dark-modeF text-sm text-center"><p>&copy; 2025 | Bayanihan</p></footer>

    <script src="other.js?v=41"></script>
</body>
</html>
