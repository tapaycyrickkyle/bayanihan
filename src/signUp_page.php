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
    <title>Sign up for Bayanihan</title>
</head>
<body class="font-poppins bg-dark-modeB min-h-screen">

    <?php if (isset($_SESSION['register_success']) && $_SESSION['register_success']): ?>
    <script>
        Swal.fire({
            title: "Welcome to Bayanihan!",
            text: "Your account is ready. Join our community of changemakers!",
            icon: "success",
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            window.location.href = "signIn_page.php";
        });
    </script>
    <?php unset($_SESSION['register_success']); endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
    <script>
    Swal.fire({
        title: "Account Creation Failed",
        html: "We couldn't create your account.<br><small>Please try again later or use a different email address.</small>",
        timer: 2000,
        showConfirmButton: false
    });
    </script>
    <?php unset($_SESSION['error']); endif; ?>

    <?php if (isset($_SESSION['user_exists']) && $_SESSION['user_exists']): ?>
    <script>
    Swal.fire({
        title: "User Already Exists",
        text: "This email is already registered. Please try signing in or use another email.",
        icon: "warning",
        timer: 2000,
        showConfirmButton: false
    });
    </script>
    <?php unset($_SESSION['user_exists']); endif; ?>

    <?php $old = $_SESSION['old_input'] ?? [];
    unset($_SESSION['old_input']); ?>

    <header class="navbar bg-transparent fixed top-0 w-full flex justify-end p-5">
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

    <main class="flex min-h-screen justify-between">

        <div class="w-full relative bg-cover bg-center" style="background-image: url('images/bg.png');">
            <div class="absolute inset-0 bg-black/45"></div>
            <div class="relative z-10">
              <h3 class="text-white text-3xl font-medium text-center mt-20">Create your free account</h3>
              <p class="text-center mt-2 text-white">Be part of a community where every concern matters <br> and every voice counts</p>
            </div>
        </div>

        <div class="bg-dark-modeF border-dark-mode w-[75rem] px-[5rem] shadow-xl">
            <fieldset class="fieldset px-9 py-8 mt-3">
            <div class="flex justify-center items-center gap-2">
                <h1 class="text-2xl font-semibold text-center">Sign up for</h1>
                <h1 class="text-blue-500 font-baloo font-bold text-3xl">Bayanihan</h1>
            </div>
            <form action="signUp_registering.php" method="POST"  enctype="multipart/form-data">

                <div class="flex justify-center items-center mt-5">
                    <div class="border-2 border-blue-400 rounded-full p-2">
                      <div class="relative">
                        <img id="profilePreview" src="uploads/defaultProfile.png" alt="Preview" class="w-[10rem] h-[10rem] overflow-hidden rounded-full object-cover" />
                      </div>
                    </div>
                </div>

                  <div>
                    <legend class="fieldset-legend text-sm">Profile Picture</legend>
                    <input
                      type="file"
                      name="profile"
                      id="profileInput"
                      accept="image/*"
                      required
                      class="file-input outline-none text-sm w-full bg-dark-modeF border-dark-mode"
                    />
                  </div>
                <div class="mt-2">
                    <label class="font-medium text-sm">Firstname</label>
                    <input type="text" name="firstname" class="input outline-none w-full mt-1 bg-dark-modeF border-dark-mode" placeholder="Firstname" required oninput="formatInput(this)" value="<?= htmlspecialchars($old['firstname'] ?? '') ?>"/>
                </div>
                <div class="mt-2">
                    <label class="font-medium text-sm">Middlename</label>
                    <input type="text" name="middlename" class="input outline-none w-full mt-1 bg-dark-modeF border-dark-mode" placeholder="Middlename" required oninput="formatInput(this)" value="<?= htmlspecialchars($old['middlename'] ?? '') ?>"/>
                </div>
                <div class="mt-2">
                    <label class="font-medium text-sm">Lastname</label>
                    <input type="text" name="lastname" class="input outline-none w-full mt-1 bg-dark-modeF border-dark-mode" placeholder="Lastname" required oninput="formatInput(this)" value="<?= htmlspecialchars($old['lastname'] ?? '') ?>"/>
                </div>
                <div class="mt-2">
                    <label class="font-medium text-sm">Municipality</label>
                    <input type="text" name="municipality" class="input outline-none w-full mt-1 bg-dark-modeF border-dark-mode" placeholder="Municipality" required oninput="formatInput(this)" value="<?= htmlspecialchars($old['municipality'] ?? '') ?>"/>
                </div>
                <div class="mt-2">
                    <label class="font-medium text-sm">
                    Barangay
                    <span class="text-xs text-gray-500">(e.g., Barangay Maypangdan)</span>
                    </label>

                    <input type="text" name="barangay" class="input outline-none w-full mt-1 bg-dark-modeF border-dark-mode" placeholder="Barangay" required oninput="formatInput3(this)" value="<?= htmlspecialchars($old['barangay'] ?? '') ?>"/>
                </div>
                <div class="mt-7">
                    <label class="font-medium text-sm">Email</label>
                    <input type="email" name="email" class="input outline-none w-full mt-1 bg-dark-modeF border-dark-mode" placeholder="Email" required />
                </div>
                <div class="mt-2">
                    <label class="font-medium text-sm">Password</label>
                    <div class="w-full bg-dark-modeF relative">
                        <input id="inputText" type="password" name="password" class="input outline-none w-full mt-1 bg-dark-modeF border-dark-mode" placeholder="Password" required pattern="^(?=.*[a-z])(?=.*\d).{8,}|.{15,}$"/>
                        <button type="button" onclick="passView()" class="absolute top-4 right-3 z-10 cursor-pointer text-gray-600"><i id="eyeIcon" class="fa-regular fa-eye text-sm"></i></button>
                    </div>
                    <p class="mt-1 text-xs">Password should be at least 15 characters OR at least 8 characters including a number and a lowercase letter.</p>
                </div>

                <button class="btn text-white py-6 bg-blue-500 rounded-md mt-5 w-full hover:bg-blue-700 transition ease-in-out duration-300">Create account</button>
            </form>
            <div class="flex items-center mt-2 mb-1">
            <div class="flex-grow border-t border-gray-500"></div>
            <span class="mx-4 text-base text-sm">or</span>
            <div class="flex-grow border-t border-gray-500"></div>
            </div>
             <p class="text-center mt-3">Already have an account? <a href="signIn_page.php" class="text-blue-500 hover:underline">Sign in</a></p>
        </fieldset>
        </div>
    </main>

    <script src="other.js?v=41"></script>
</body>
</html>
