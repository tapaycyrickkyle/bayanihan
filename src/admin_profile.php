<?php
session_start();
include 'database_connection.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: signIn_page.php");
    exit();
}
// Admin is logged in
$admin_id = $_SESSION['admin_id'];
?>



<!DOCTYPE html>
<html lang="en" data-theme="dark">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/png" href="images/Official Bayanihan Logo.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="other.css?v=40">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400..800&family=Poppins:wght@100..900&display=swap" rel="stylesheet">
    <link
      href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    />

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="output.css?v=40">
    <title>Bayanihan</title>
  </head>
  <body class="app-shell font-poppins bg-dark-modeB min-h-screen flex flex-col relative">

      <!-- Header -->
      <header
        class="navbar app-topbar bg-dark-modeF px-5 flex items-center justify-between fixed top-0 z-50 w-full profile-drop"
      >
      <a href="admin.php" class="brand-mark text-4xl font-black font-baloo">B</a>
      <div>
        <label
          class="swap swap-rotate theme-toggle js-theme-toggle transform hover:scale-120 transition duration-300 "
        >
          <!-- this hidden checkbox controls the state -->
          <input
            type="checkbox"
            onchange="document.documentElement.setAttribute('data-theme', this.checked ? 'lofi' : 'dark')"
          />
          <!-- sun icon -->
          <svg
            class="swap-on h-10 w-7 fill-current text-yellow-400"
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
          >
            <path
              d="M5.64,17l-.71.71a1,1,0,0,0,0,1.41,1,1,0,0,0,1.41,0l.71-.71A1,1,0,0,0,5.64,17ZM5,12a1,1,0,0,0-1-1H3a1,1,0,0,0,0,2H4A1,1,0,0,0,5,12Zm7-7a1,1,0,0,0,1-1V3a1,1,0,0,0-2,0V4A1,1,0,0,0,12,5ZM5.64,7.05a1,1,0,0,0,.7.29,1,1,0,0,0,.71-.29,1,1,0,0,0,0-1.41l-.71-.71A1,1,0,0,0,4.93,6.34Zm12,.29a1,1,0,0,0,.7-.29l.71-.71a1,1,0,1,0-1.41-1.41L17,5.64a1,1,0,0,0,0,1.41A1,1,0,0,0,17.66,7.34ZM21,11H20a1,1,0,0,0,0,2h1a1,1,0,0,0,0-2Zm-9,8a1,1,0,0,0-1,1v1a1,1,0,0,0,2,0V20A1,1,0,0,0,12,19ZM18.36,17A1,1,0,0,0,17,18.36l.71.71a1,1,0,0,0,1.41,0,1,1,0,0,0,0-1.41ZM12,6.5A5.5,5.5,0,1,0,17.5,12,5.51,5.51,0,0,0,12,6.5Zm0,9A3.5,3.5,0,1,1,15.5,12,3.5,3.5,0,0,1,12,15.5Z"
            />
          </svg>
          <!-- moon icon -->
          <svg
            class="swap-off h-10 w-6 fill-current text-blue-500"
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
          >
            <path
              d="M21.64,13a1,1,0,0,0-1.05-.14,8.05,8.05,0,0,1-3.37.73A8.15,8.15,0,0,1,9.08,5.49a8.59,8.59,0,0,1,.25-2A1,1,0,0,0,8,2.36,10.14,10.14,0,1,0,22,14.05,1,1,0,0,0,21.64,13Zm-9.5,6.69A8.14,8.14,0,0,1,7.08,5.22v.27A10.15,10.15,0,0,0,17.22,15.63a9.79,9.79,0,0,0,2.1-.22A8.11,8.11,0,0,1,12.14,19.73Z"
            />
          </svg>
        </label>
        
        <!-- Profile -->
        <div class="dropdown dropdown-bottom dropdown-end">
          <div
            tabindex="0"
            role="button"
            class="btn btn-ghost border-none shadow-none hover-bg-icon-dark-mode transform hover:scale-120 transition duration-300"
          >
            <img
              class="w-7 h-7 overflow-hidden object-cover rounded-full border-2 border-gray-300 hover:border-blue-500"
              src="uploads/defaultProfile.png"
              alt="Profile Picture"
            />
          </div>
          <ul
            tabindex="-1"
            class="dropdown-content menu app-popover rounded-box z-1 w-80 p-3 shadow-md mt-6 bg-dark-modeF"
          >
            <div class="flex items-center gap-2 ml-1 mt-1 pb-3 profile-drop">
                  <div class="avatar">
                    <div class="w-9 h-9 overflow-hidden rounded-full object-cover">
                      <img src="uploads/defaultProfile.png" />
                    </div>
                  </div>
                  <p class="text-sm font-medium ml-2">Admin</p>
                </div>
            
            <li>
              <a
                href="admin_profile.php"
                class="py-2 mt-2 hover:bg-base-300 hover:text-blue-400 active:bg-base-300 focus:bg-base-300 font-medium rounded-md"
                ><i class="fa-solid fa-user"></i><p class="text-sm">Profile</p></a
              </a>
            </li>
            <li>
              <a
                id="admin_signOutBtn"
                class="py-2 mt-2 hover:bg-base-300 hover:text-blue-400 active:bg-base-300 focus:bg-base-300 font-medium rounded-md"
                ><i class="bx bx-log-out-circle text-xl"></i><p class="text-sm">Sign Out</p></a
              >
            </li>
          </ul>
        </div>
      </div>
      </header>

      <main>

      <?php 

        $sql = "SELECT * FROM admin WHERE admin_id = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("s", $admin_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {


                echo '
                
                <div class="flex justify-center pt-22">
          <section class="flex justify-center relative w-[60%] pt-22">
          <!-- Profile Picture -->
                <div class="absolute rounded-full top-[px] w-[16rem] h-[16rem] border-dark-mode overflow-hidden object-cover">
                </div>
                <img src="uploads/defaultProfile.png" alt="" class="rounded-full absolute top-[1.5px] w-[16rem] h-[16rem] overflow-hidden object-cover z-20 border-dark-modev2">
            <div class="flex flex-col items-center bg-dark-modeF border-dark-mode rounded-xl w-full p-10 relative">
                <div class="mt-[9rem] z-10">
                  <h1 class="text-[2rem] font-semibold">Admin</h1>
                </div>
                <div class="mt-2">
                  <h2><i class="fa-regular fa-envelope"></i> '. $row['email'] .'</h2>
                </div>

                <!-- You can open the modal using ID.showModal() method -->
                <button class="absolute top-4 right-4 outline-none border-none bg-dark-modeF hover:opacity-40 opacity-20" onclick="my_modal_3.showModal()"><i class="fa-regular fa-pen-to-square cursor-pointer transition ease-in-out duration-300"></i></button>
                <dialog id="my_modal_3" class="modal">
                  <div class="modal-box max-w-130 max-h-140 bg-dark-modeF">
                    <form method="dialog">
                      <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                    </form>
                    <h3 class="text-lg font-bold text-center text-blue-500">Edit Profile</h3>

                    <form action="admin_UpdateProfile.php" method="POST"  enctype="multipart/form-data">
            <!-- Image Preview Container -->
                <div class="flex justify-center items-center mt-5">
                    <div id="profilePreviewContainer" class="border-2 border-blue-400 rounded-full p-2">
                      <div class="relative">
                        <img id="profilePreview" src="uploads/defaultProfile.png" alt="Preview" class="w-[10rem] h-[10rem] overflow-hidden object-cover rounded-full" />
                      </div>
                    </div>
                </div>
                <h1 class="text-center text-xl font-medium mt-4">Admin</h1>
                <div class="mt-2">
                    <label class="font-medium text-sm">Email</label>
                    <input type="email" name="email" value="'. $row['email'] .'" class="input outline-none w-full mt-1 bg-dark-modeF border-dark-mode" placeholder="Email"/>
                </div>
                <div class="mt-2">
                    <label class="font-medium text-xs">Password</label>
                    <div class="w-full bg-dark-modeF relative">
                        <input id="inputText" type="password" name="password" value="'. $row['password'] .'" class="input outline-none w-full mt-1 bg-dark-modeF border-dark-mode" placeholder="Password" required pattern="^(?=.*[a-z])(?=.*\d).{8,}|.{15,}$"/>
                        <button type="button" onclick="passView()" class="absolute top-3 right-3 z-10 cursor-pointer text-gray-600"><i id="eyeIcon" class="fa-regular fa-eye text-sm"></i></button>
                    </div>
                    <p class="mt-1 text-xs opacity-90">Password should be at least 15 characters OR at least 8 characters including a number and a lowercase letter.</p>
                </div>
                
                <button class="btn text-white py-6 bg-blue-500 rounded-md mt-5 w-full hover:bg-blue-700 transition ease-in-out duration-300">Update Profile</button>
             </form>
                  </div>
                </dialog>
                
            </div>
                
          </section>
        </div>';
            }
        } else {
            echo "No user found for this admin_id.";
        }
        $stmt->close();
        ?>
        
      </main>
    <script src="admin_other.js?v=40"></script>
    <script src="other.js?v=40"></script>
  </body>


    <?php if (isset($_GET['adminProfile_flag'])): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            <?php if ($_GET['adminProfile_flag'] === 'updated'): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Update Success!',
                    text: 'Your profile has been updated successfully.',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                // Remove ?flag=success from URL to prevent popup on refresh
               const url = new URL(window.location);
               url.searchParams.delete("adminProfile_flag");
               window.history.replaceState({}, document.title, url);
            });
                
            <?php elseif ($_GET['adminProfile_flag'] === 'error'): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: 'Something went wrong. Please try again.',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                // Remove ?flag=success from URL to prevent popup on refresh
               const url = new URL(window.location);
               url.searchParams.delete("adminProfile_flag");
               window.history.replaceState({}, document.title, url);
            });
            <?php endif; ?>
        });
    </script>
<?php endif; ?>


</html>
