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
        class="navbar app-topbar bg-dark-modeF px-5 flex items-center fixed top-0 z-50 w-full profile-drop"
      >
      <a href="admin.php" class="brand-mark mr-auto text-4xl font-black font-baloo">B</a>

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
              class="w-7 h-7 overflow-hidden rounded-full border-2 border-gray-300 hover:border-blue-600"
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
                    <div class="w-9 h-9 overflow-hidden rounded-full">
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
      </header>

      <main class="app-page pt-20 px-[2%] flex justify-center gap-5">

        <div class="w-[50rem] h-[33rem] relative">
          <?php
              include 'database_connection.php';
              if (isset($_POST['issue_id'])) {
                  $_SESSION['issue_id'] = $_POST['issue_id'];
              }
              if (isset($_SESSION['issue_id'])) {
                  $issue_id = $_SESSION['issue_id'];
                  // Fetch data from DB
                  $sql = "SELECT * FROM flag_issue WHERE issue_id = ?";
                  $stmt = $conn->prepare($sql);
                  $stmt->bind_param("s", $issue_id);
                  $stmt->execute();
                  $result = $stmt->get_result();
                  if ($row = $result->fetch_assoc()) {
                      $status = $row['status'];

                    $fullDescription = $row['description']; // Full text from DB

                    $shortDescription = $fullDescription;
                    $showSeeMore = '';
                    if (strlen($fullDescription) > 130) {
                        $shortDescription = substr($fullDescription, 0, 130) . "...";
                        $showSeeMore = '<button class="cursor-pointer font-medium hover:underline opacity-50"
                            onclick="document.getElementById(\'my_modal_' . $issue_id . '\').showModal()">
                            See more
                        </button>';
                    }

                      echo '
                      <section class="app-panel app-review-card w-full h-full bg-dark-modeF border-dark-mode rounded-xl">
                          <img src="uploads/' . $row['photo'] . '" alt="" class="w-full h-[17rem] rounded-t-xl object-cover">
                          <div class="p-3">
                            <h1 class="text-center font-bold text-lg">' . $row['issue'] . '</h1>
                            <p class="text-sm font-medium"><i class="fa-solid fa-location-dot mt-3"></i> ' . $row['location'] . '</p>
                            <p class="text-sm font-medium"><i class="fa-solid fa-layer-group"></i> ' . $row['category'] . '</p>
                            <p class="text-justify text-sm mt-2 w-full leading-snug tracking-normal break-words hyphens-auto">
                            ' . $shortDescription . '
                            '. $showSeeMore .'
                            </p>
                          </div>
                          <br>

                          <dialog id="my_modal_'.$issue_id.'" class="modal">
                            <div class="modal-box max-w-[50rem] max-h-140 rounded-xl px-3 pt-6 pb-3 bg-dark-modeF border-dark-mode">
                              <form method="dialog">
                                <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                              </form>

                                <div id="caption" class="text-sm px-4">
                                  <p class="font-semibold text-light text-xl text-center">' . htmlspecialchars($row['issue']) . '</p>
                                  <br>
                                  <p class="font-semibold"><i class="fa-solid fa-location-dot"></i> ' . htmlspecialchars($row['location']) . '</p>
                                  <p class="font-semibold"><i class="fa-solid fa-leaf"></i> ' . htmlspecialchars($row['category']) . '</p>
                                  <br />
                                  <p class="text-justify w-full leading-snug tracking-normal break-words hyphens-auto">
                                    ' . nl2br(htmlspecialchars($row['description'])) . '
                                  </p>
                                  <br />
                                </div>
                              </div>
                          </dialog>
          
                          <div>
                              <div class="absolute bottom-4 left-4">
                                  <button onclick="window.location.href=\'admin.php\'" class="btn app-secondary-btn btn-ghost bg-dark-modeF border-dark-mode px-5"><i class="fa-solid fa-arrow-left"></i></button>
                              </div>
                              <div class="absolute bottom-4 right-4">
                                <div class="flex gap-3">
                                    <form action="admin_issueStatusUpdate.php" method="POST">
                                        <input type="hidden" name="status" value="approved">
                                        <input type="hidden" name="issue_id" value="'. $issue_id .'">
                                        <button type="submit" class="btn btn-outline btn-success text-sm hover:text-white"
                                        ' . ($status === "approved" ? 'disabled style="opacity: 0.4; cursor: not-allowed;"' : '') . '
                                        ' . ($status === "resolved" ? 'disabled style="opacity: 0.4; cursor: not-allowed;"' : '') . '
                                        >
                                        Approve
                                        </button>
                                    </form>
                                    <form action="admin_issueStatusUpdate.php" method="POST">
                                        <input type="hidden" name="status" value="rejected">
                                        <input type="hidden" name="issue_id" value="'. $issue_id .'">
                                        <button type="submit" class="btn btn-outline btn-error text-sm hover:text-white"
                                        ' . ($status === "rejected" ? 'disabled style="opacity: 0.4; cursor: not-allowed;"' : '') . '
                                        ' . ($status === "resolved" ? 'disabled style="opacity: 0.4; cursor: not-allowed;"' : '') . '
                                        >
                                        Reject
                                        </button>
                                    </form>
                                </div>
                              </div>
                          </div>
                      </section>';
                  }

              }

              ?>
            
        </div>
        <div class="relative w-full h-[33rem]">
        <div class="app-panel overflow-y-auto w-full h-[33rem] bg-dark-modeF border-dark-mode rounded-xl">
          <div class="w-full profile-drop py-2 sticky top-0 z-50 bg-dark-modeF">
            <h2 class="text-center font-medium text-sm">Comments Section</h2>
          </div>

                      <?php 

                                /* ---------- 1.  grab the issue ---------- */
                      if (isset($_POST['issue_id'])) {
                          $_SESSION['issue_id'] = $_POST['issue_id'];
                      }
                      $issue_id = $_SESSION['issue_id'];

                      /* ---------- 2.  new query: pull the PK (message_id) ---------- */
                      $sql_chat = "
                          SELECT 
                              m.message_id,          /* <— NEW: we need the primary key */
                              m.message,
                              m.time_sent,
                              m.user_id,
                              u.profile AS sender_profile,
                              m.username AS issue_owner_username
                          FROM messages m
                          LEFT JOIN users      u ON m.user_id = u.user_id
                          LEFT JOIN flag_issue f ON m.issue_id = f.issue_id
                          WHERE m.issue_id = ?
                          ORDER BY m.time_sent DESC
                      ";

                      $stmt = $conn->prepare($sql_chat);
                      $stmt->bind_param('s', $issue_id);
                      $stmt->execute();
                      $result_chat = $stmt->get_result();

                      /* ---------- 3.  build bubbles ---------- */
                      $comment = '';
                      if ($result_chat->num_rows === 0) {
                          $comment = '<div id="admin-no-comment-'.$issue_id.'" class="flex items-center justify-center w-full h-100">
                                          <h2 class="opacity-50">No comment yet</h2>
                                      </div>';
                      } else {
                          while ($msg = $result_chat->fetch_assoc()) {
                              $side        = ($msg['user_id'] == $admin_id) ? 'chat-end' : 'chat-start';
                              $name        = ($msg['user_id'] == $admin_id) ? 'Admin' : htmlspecialchars($msg['issue_owner_username']);
                              $text        = htmlspecialchars($msg['message']);
                              $time        = date("h:i A", strtotime($msg['time_sent']));
                              $prof        = !empty($msg['sender_profile']) ? 'uploads/' . $msg['sender_profile'] : 'uploads/defaultProfile.png';
                              $user_profile_comment = $prof;
                              $msgId       = $msg['message_id'];          // primary key for delete

                              /* delete button (visible only to admins) */
                              $delBtn = '<button class="delete-btn cursor-pointer absolute -top-2 -right-2 w-5 h-5 bg-red-600 text-white rounded-full text-xs opacity-0 group-hover:opacity-100 transition"
                                                data-id="' . $msgId . '" title="Delete comment">×</button>';

                              $comment .= '
                              <div class="chat ' . $side . ' mt-2 relative group" data-mid="' . $msgId . '">
                                  <div class="chat-image avatar">
                                      <div class="w-10 rounded-full">
                                          <img src="' . $user_profile_comment . '" alt="profile picture">
                                      </div>
                                  </div>
                                  <div class="chat-header">
                                      ' . $name . '
                                      <time class="text-xs opacity-50">' . $time . '</time>
                                  </div>
                                  <div class="chat-bubble relative">
                                      ' . $text . '
                                      ' . $delBtn . '
                                  </div>
                              </div>';
                          }
                      }
                      echo'
                      <div id="caption" class="text-sm ">
                  <div id="chat-messages-'.$issue_id.'" class="p-5">
                    '. $comment .'
                  </div>
              </div>
           <div class="absolute bottom-0 w-[98%] bg-dark-modeF py-2 pb-3 px-3">
                      <form class="comment-form-admin flex gap-2" data-issue-id="'.$issue_id.'">
                        <input type="hidden" name="issue_id" value="'.$issue_id.'">
                        <input required
                              name="message"
                              type="text"
                              placeholder="Type a message"
                              class="flex-1 px-5 py-3 rounded-full text-sm bg-transparent border-none outline-none chatbox">
                        <button type="submit"
                                class="w-9 h-9 rounded-full chatbox-button grid place-items-center outline-none border-none">
                          <i class="fa-solid fa-arrow-up text-sm"></i>
                        </button>
                      </form>
                    </div>
                        </div>
        </div>';
        ?>
    </div>
      </main>

    <script src="admin_other.js?v=40"></script>
    <script src="other.js?v=40"></script>
  </body>

<?php if (isset($_GET['status'])): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            <?php if ($_GET['status'] === 'approved'): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Post Approved!',
                    text: 'The issue has been successfully approved.',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    const url = new URL(window.location);
                    url.searchParams.delete("status");
                    window.history.replaceState({}, document.title, url);
                    window.location.href = "admin_reviewPost.php";
                });

            <?php elseif ($_GET['status'] === 'rejected'): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Post Rejected',
                    text: 'The issue has been rejected.',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    const url = new URL(window.location);
                    url.searchParams.delete("status");
                    window.history.replaceState({}, document.title, url);
                    window.location.href = "admin_reviewPost.php";
                });
            <?php endif; ?>
        });
    </script>
<?php endif; ?>



</html>
