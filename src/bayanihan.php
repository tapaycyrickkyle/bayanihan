<?php
session_start();
include 'database_connection.php';

if (!isset($_SESSION['user_id'])) {
    // Redirect if not logged in
    header("Location: signIn_page.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// Initialize filters at the top
$statusFilter = isset($_GET['status']) ? $_GET['status'] : 'All';
$categoryFilter = isset($_GET['category']) ? $_GET['category'] : 'All';
$timeframeFilter = isset($_GET['timeframe']) ? $_GET['timeframe'] : 'All';
$locationFilter = isset($_GET['location']) ? $_GET['location'] : 'All';
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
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
        class="navbar app-topbar bg-dark-modeF pl-10 pr-10 flex items-center fixed top-0 z-50 w-full profile-drop"
      >
      <a href="bayanihan.php" class="brand-mark text-4xl font-black font-baloo">B</a>
        <div class="flex-1 ml-8 relative">      
              <form method="GET" action="bayanihan.php">
              <!-- Keep current filters -->
              <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter) ?>">
              <input type="hidden" name="category" value="<?= htmlspecialchars($categoryFilter) ?>">
              <input type="hidden" name="timeframe" value="<?= htmlspecialchars($timeframeFilter) ?>">
              <input type="hidden" name="location" value="<?= htmlspecialchars($locationFilter) ?>">

              <!-- Search input -->
              <input
                type="text"
                name="search"
                class="app-search-field text-sm w-70 h-10 chatbox border-none outline-none pl-11 rounded-xl"
                placeholder="Search Issue"
                value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
              />
              <i class="fa-solid fa-magnifying-glass absolute top-3 left-4 text-sm z-50 opacity-30"></i>
            </form>
        </div>
        <label
          class="swap swap-rotate theme-toggle js-theme-toggle mr-3 transform hover:scale-120 transition duration-300 "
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
          <!-- Notification -->
          <div class="dropdown dropdown-bottom dropdown-end">
            <div
              tabindex="0"
              role="button"
              class="btn btn-ghost w-6 border-none shadow-none bg-icon-dark-mode hover-bg-icon-dark-mode transform hover:scale-110 transition duration-300"
            >
              <i class="text-xl bx bxs-bell text-emerald-400"></i>
            </div>

            <ul class="dropdown-content menu app-popover w-[28rem] rounded-box z-50 pl-1 mt-4 bg-dark-modeF border-dark-mode">
              <div class="notif-scroll max-h-120 overflow-y-auto overflow-x-hidden break-words whitespace-normal p-2">
                <?php
                // Fetch comments on your posts, excluding your own comments
                $sql = "
                    SELECT 
                        m.message,
                        m.time_sent,
                        m.username,
                        f.issue,
                        f.issue_id
                    FROM messages m
                    JOIN flag_issue f ON m.issue_id = f.issue_id
                    WHERE f.user_id = ?
                      AND m.user_id != ?
                    ORDER BY m.time_sent DESC
                ";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param('ss', $user_id, $user_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $shortMsg = strlen($row['message']) > 50
                            ? substr($row['message'], 0, 50) . "..."
                            : $row['message'];

                        echo '
                            
                              <li class="profile-drop">
                                  <button class="w-full h-full" onclick="document.getElementById(\'my_chat_' . $row['issue_id'] . '\').showModal()">
                                        <div class="flex flex-col cursor-default py-2 w-full break-words whitespace-normal">
                                          <p class="text-sm w-full break-words whitespace-normal">
                                            <strong>'.$row['username'].'</strong> commented on your post: "<em>'.$row['issue'].'</em>"
                                          </p>
                                          <p class="w-full break-words whitespace-normal">
                                            "<em>'.$shortMsg.'</em>"
                                          </p>
                                          <p class="text-xs w-full">'.date("M d, Y h:i A", strtotime($row['time_sent'])).'</p>
                                        </div>
                                    </button>
                              </li>';
                            
                    }
                } else {
                    echo '
                    <li>
                      <div class="text-center text-gray-500 py-4">
                        No notifications
                      </div>
                    </li>';
                }
                ?>
              </div>
            </ul>
          </div>
          
          <!-- Profile -->
          <?php
          
          // Prepare query to get user data
          $sql = "SELECT * FROM users WHERE user_id = ?";
          $stmt = $conn->prepare($sql);
          $stmt->bind_param("s", $user_id);
          $stmt->execute();
          $result = $stmt->get_result();
          if ($result->num_rows > 0) {
              $row = $result->fetch_assoc();
              $firstname = $row['firstname'];
              $middlename = $row['middlename'];
              $middle_initial = strtoupper(substr($middlename, 0, 1)) . '.';
              $lastname = $row['lastname'];
              $profile = $row['profile'];
              $email = $row['email'];
              $municipality = $row['municipality'];
              $barangay = $row['barangay'];
              $password = $row['password'];
              $userName = $firstname . ' ' . $middle_initial . ' ' . $lastname;
          
              // Determine profile image path with proper fallback
              if (!empty($profile) && file_exists('uploads/' . $profile)) {
                  $profileImage = 'uploads/' . $profile;
              } else {
                  $profileImage = './uploads/defaultProfile.png'; // Make sure this file exists
              }
              echo '<div class="dropdown dropdown-bottom dropdown-end">
            <div
              tabindex="0"
              role="button"
              class="btn btn-ghost border-none shadow-none hover-bg-icon-dark-mode transform hover:scale-120 transition duration-300"
            >
              <img
                class="w-7 h-7 rounded-full object-cover border-2 border-gray-300 hover:border-blue-500"
                src="' . $profileImage .'"
                alt="Profile Picture"
              />
            </div>
            <ul
              tabindex="-1"
              class="dropdown-content menu app-popover rounded-box z-1 w-80 p-3 shadow-md mt-4 bg-dark-modeF border-dark-mode"
            >
              <div class="flex items-center gap-2 ml-1 mt-1 pb-3 profile-drop">
                    <div class="avatar">
                      <div class="w-9 rounded-full object-cover">
                        <img src="' . $profileImage .'" />
                      </div>
                    </div>
                    <p class="text-sm font-medium ml-2">' . $userName . '</p>
                  </div>
          
              <li>
                <a
                  href="profile.php"
                  class="py-2 mt-2 hover:bg-base-200 hover:text-blue-400 active:bg-base-300 focus:bg-base-300 font-medium rounded-md"
                  ><i class="fa-solid fa-user"></i><p class="text-sm">Profile</p></a
                </a>
              </li>
              <li>
                <a
                  id="signOutBtn"
                  class="py-2 mt-2 hover:bg-base-200 hover:text-blue-400 active:bg-base-300 focus:bg-base-300 font-medium rounded-md"
                  ><i class="bx bx-log-out-circle text-xl"></i><p class="text-sm">Sign Out</p></a
                >
              </li>
            </ul>
          </div>';
          }
                ?>
        </div>
      </header>

      <!-- Main -->
    <main class="px-[10%] py-21 flex-1">
      
      <!-- Filter -->
      <?php
      // Capture filter values from GET (default to "All")
      $statusFilter = isset($_GET['status']) ? $_GET['status'] : 'All';
      $categoryFilter = isset($_GET['category']) ? $_GET['category'] : 'All';
      $timeframeFilter = isset($_GET['timeframe']) ? $_GET['timeframe'] : 'All';
      $locationFilter = isset($_GET['location']) ? $_GET['location'] : 'All';

      // Helper to build URL with current filters
      function buildFilterLink($key, $value) {
          $params = $_GET;
          $params[$key] = $value;
          return '?' . http_build_query($params);
      }
      ?>

      <section class="filter-dock bottom-5 left-6 z-50 fixed flex gap-1">
          <!-- Status Filter -->
          <div class="dropdown dropdown-top">
              <div tabindex="0" role="button" class="btn btn-ghost app-fab bg-blue-500 rounded-full p-3" title="Status">
                  <i class="fa-regular fa-flag text-white"></i>
              </div>
              <ul tabindex="-1" class="dropdown-content menu bg-dark-mode-B rounded-box z-1 mb-2 shadow-md">
                  <li><a class="<?= $statusFilter==='All'?'bg-blue-500 text-white':'' ?>" href="<?= buildFilterLink('status','All') ?>">All</a></li>
                  <li><a class="<?= $statusFilter==='Approved'?'bg-blue-500 text-white':'' ?>" href="<?= buildFilterLink('status','Approved') ?>">Unresolve</a></li>
                  <li><a class="<?= $statusFilter==='Resolved'?'bg-blue-500 text-white':'' ?>" href="<?= buildFilterLink('status','Resolved') ?>">Resolved</a></li>
              </ul>
          </div>

          <!-- Category Filter -->
          <div class="dropdown dropdown-top">
              <div tabindex="0" role="button" class="btn btn-ghost app-fab bg-orange-600 rounded-full p-3" title="Category">
                  <i class="fa-solid fa-layer-group text-white"></i>
              </div>
              <ul tabindex="-1" class="dropdown-content menu bg-dark-mode-B rounded-box z-1 w-60 mb-2 shadow-md">
                  <li><a class="<?= $categoryFilter==='All'?'bg-orange-500 text-white':'' ?>" href="<?= buildFilterLink('category','All') ?>">All</a></li>
                  <li><a class="<?= $categoryFilter==='Infrastructure'?'bg-orange-500 text-white':'' ?>" href="<?= buildFilterLink('category','Infrastructure') ?>">Infrastructure</a></li>
                  <li><a class="<?= $categoryFilter==='Sanitation / Environment'?'bg-orange-500 text-white':'' ?>" href="<?= buildFilterLink('category','Sanitation / Environment') ?>">Sanitation / Environment</a></li>
                  <li><a class="<?= $categoryFilter==='Safety & Security'?'bg-orange-500 text-white':'' ?>" href="<?= buildFilterLink('category','Safety & Security') ?>">Safety & Security</a></li>
                  <li><a class="<?= $categoryFilter==='Utilities / Services'?'bg-orange-500 text-white':'' ?>" href="<?= buildFilterLink('category','Utilities / Services') ?>">Utilities / Services</a></li>
                  <li><a class="<?= $categoryFilter==='Public Facilities'?'bg-orange-500 text-white':'' ?>" href="<?= buildFilterLink('category','Public Facilities') ?>">Public Facilities</a></li>
                  <li><a class="<?= $categoryFilter==='Others / Miscellaneous'?'bg-orange-500 text-white':'' ?>" href="<?= buildFilterLink('category','Others / Miscellaneous') ?>">Others / Miscellaneous</a></li>
              </ul>
          </div>

          <!-- Timeframe Filter -->
          <div class="dropdown dropdown-top">
              <div tabindex="0" role="button" class="btn btn-ghost app-fab bg-emerald-600 rounded-full p-3" title="Timeframe">
                  <i class="fa-regular fa-calendar text-white"></i>
              </div>
              <ul tabindex="-1" class="dropdown-content menu bg-dark-mode-B rounded-box z-1 w-52 p-2 mb-2 shadow-md">
                  <li><a class="<?= $timeframeFilter==='All'?'bg-emerald-500 text-white':'' ?>" href="<?= buildFilterLink('timeframe','All') ?>">All</a></li>
                  <li><a class="<?= $timeframeFilter==='Recent'?'bg-emerald-500 text-white':'' ?>" href="<?= buildFilterLink('timeframe','Recent') ?>">Recent</a></li>
                  <li><a class="<?= $timeframeFilter==='Past Issue'?'bg-emerald-500 text-white':'' ?>" href="<?= buildFilterLink('timeframe','Past Issue') ?>">Past Issue</a></li>
              </ul>
          </div>

          <!-- Location Filter -->
          <div class="dropdown dropdown-top">
              <div tabindex="0" role="button" class="btn btn-ghost app-fab bg-yellow-500 rounded-full p-3" title="Location">
                  <i class="fa-solid fa-location-dot text-white"></i>
              </div>
              <ul tabindex="-1" class="dropdown-content menu bg-dark-mode-B rounded-box z-1 w-52 p-2 mb-2 shadow-md">
                  <li><a class="<?= $locationFilter==='All'?'bg-yellow-500 text-white':'' ?>" href="<?= buildFilterLink('location','All') ?>">All</a></li>
                  <li><a class="<?= $locationFilter==='My Barangay'?'bg-yellow-500 text-white':'' ?>" href="<?= buildFilterLink('location','My Barangay') ?>">My Barangay</a></li>
                  <li><a class="<?= $locationFilter==='My Municipality'?'bg-yellow-500 text-white':'' ?>" href="<?= buildFilterLink('location','My Municipality') ?>">My Municipality</a></li>
              </ul>
          </div>
      </section>


        <!-- Feed -->
        <section
          id="feed-container"
          class="grid grid-cols-1 gap-5 place-items-center"
        >
          <!-- Post -->
          <?php
              // Array to hold conditions
              $conditions = [];

              // Get logged-in user's barangay
              $userBarangay = '';
              $sql_user = "SELECT barangay FROM users WHERE user_id = ?";
              $stmt_user = $conn->prepare($sql_user);
              $stmt_user->bind_param("s", $user_id);
              $stmt_user->execute();
              $result_user = $stmt_user->get_result();
              if ($result_user->num_rows > 0) {
                  $userBarangay = $result_user->fetch_assoc()['barangay'];
              }
              $stmt_user->close();

              // Capture filter values from GET (default to "All")
              $statusFilter = isset($_GET['status']) ? $_GET['status'] : 'All';
              $categoryFilter = isset($_GET['category']) ? $_GET['category'] : 'All';
              $timeframeFilter = isset($_GET['timeframe']) ? $_GET['timeframe'] : 'All';
              $locationFilter = isset($_GET['location']) ? $_GET['location'] : 'All';
              $searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';

              // Apply filters
              if ($statusFilter !== 'All') {
                  $conditions[] = "f.status = '" . $conn->real_escape_string(strtolower($statusFilter)) . "'";
              }

              if ($categoryFilter !== 'All') {
                  $conditions[] = "f.category = '" . $conn->real_escape_string($categoryFilter) . "'";
              }

              if ($locationFilter !== 'All') {
              if ($locationFilter === 'My Barangay') {
                  $conditions[] = "f.location LIKE '%" . $conn->real_escape_string($userBarangay) . "%'";
              } elseif ($locationFilter === 'My Municipality') {
                  // Get user's municipality
                  $sql_muni = "SELECT municipality FROM users WHERE user_id = ?";
                  $stmt_muni = $conn->prepare($sql_muni);
                  $stmt_muni->bind_param("s", $user_id);
                  $stmt_muni->execute();
                  $result_muni = $stmt_muni->get_result();
                  $userMunicipality = '';
                  if ($result_muni->num_rows > 0) {
                      $userMunicipality = $result_muni->fetch_assoc()['municipality'];
                  }
                  $stmt_muni->close();

                  // Use LIKE to match all posts in the same municipality
                  $conditions[] = "f.location LIKE '%" . $conn->real_escape_string($userMunicipality) . "%'";
              } else {
                  $conditions[] = "f.location = '" . $conn->real_escape_string($locationFilter) . "'";
              }
          }



              if ($timeframeFilter !== 'All') {
                  if ($timeframeFilter === 'Recent') {
                      $conditions[] = "STR_TO_DATE(f.date_time, '%M %d, %Y at %h:%i %p') >= CURDATE() - INTERVAL 7 DAY";
                  } elseif ($timeframeFilter === 'Past Issue') {
                      $conditions[] = "STR_TO_DATE(f.date_time, '%M %d, %Y at %h:%i %p') < CURDATE() - INTERVAL 7 DAY";
                  }
              }

              if (!empty($searchTerm)) {
                  $searchTermEscaped = $conn->real_escape_string($searchTerm);
                  $conditions[] = "(f.issue LIKE '%$searchTermEscaped%' 
                                    OR f.description LIKE '%$searchTermEscaped%' 
                                    OR f.location LIKE '%$searchTermEscaped%'
                                    OR f.date_time LIKE '%$searchTermEscaped%' 
                                    OR f.status LIKE '%$searchTermEscaped%' 
                                    OR f.category LIKE '%$searchTermEscaped%')";
              }

              // Base SQL
              $sql = "SELECT f.*, 
                            u.profile,
                            u.firstname,
                            u.middlename,
                            u.lastname,
                            (SELECT COUNT(*) FROM upvotes uu WHERE uu.issue_id = f.issue_id) AS total_upvotes
                      FROM flag_issue f
                      JOIN users u ON f.user_id = u.user_id
                      WHERE f.status NOT IN ('pending','rejected')";

              // Combine all conditions
              if (!empty($conditions)) {
                  $sql .= " AND " . implode(" AND ", $conditions);
              }

              $sql .= " ORDER BY total_upvotes DESC, f.issue_id DESC";

              $result = $conn->query($sql);


              if ($result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {

                    $issue_id = $row['issue_id'];

                    $sql_chat = "
                          SELECT 
                              m.message,
                              m.time_sent,
                              m.user_id,
                              u.profile AS sender_profile,
                              m.username AS issue_owner_username,
                              a.admin_id
                          FROM messages m
                          LEFT JOIN users u ON m.user_id = u.user_id
                          LEFT JOIN flag_issue f ON m.issue_id = f.issue_id
                          LEFT JOIN admin a ON m.user_id = a.admin_id
                          WHERE m.issue_id = ?
                          ORDER BY m.time_sent DESC
                      ";


                      $stmt = $conn->prepare($sql_chat);
                      $stmt->bind_param("s", $issue_id);
                      $stmt->execute();
                      $result_chat = $stmt->get_result();

                       $comment = '';
                      if ($result_chat->num_rows == 0) {
                          // No comments found
                          $comment = '<div id="no-comment-'.$issue_id.'" class="flex items-center justify-center w-full h-100">
                                        <h2 class="opacity-50">No comment yet</h2>
                                      </div>
                                      ';
                      } else {
                          // Loop through all comments
                          while ($msg = $result_chat->fetch_assoc()) {
                              $profile_pic = !empty($msg['sender_profile']) ? $msg['sender_profile'] : "defaultProfile.png";
                              $user_profile_comment = 'uploads/' . $profile_pic;

                               // Check if the message is from admin
                              $is_admin = !empty($msg['admin_id']);
                              if ($is_admin) {
                                    // Admin message (chat-end)
                                    $comment .= '<div class="chat chat-start mt-2">
                                        <div class="chat-image avatar">
                                            <div class="w-10 rounded-full">
                                                <img src="' . $user_profile_comment . '" alt="profile picture">
                                            </div>
                                        </div>
                                        <div class="chat-header">
                                            Admin
                                            <time class="text-xs opacity-50">' . date("h:i A", strtotime($msg['time_sent'])) . '</time>
                                        </div>
                                        <div class="chat-bubble">' . htmlspecialchars($msg['message']) . '</div>
                                    </div>';
                                }
                              else if ($msg['user_id'] == $_SESSION['user_id']) {
                                  $comment .= '<div class="chat chat-end mt-2">
                                      <div class="chat-image avatar">
                                          <div class="w-10 rounded-full">
                                              <img src="' . $user_profile_comment . '" alt="profile picture">
                                          </div>
                                      </div>
                                      <div class="chat-header">
                                          ' . htmlspecialchars($msg['issue_owner_username']) . '
                                          <time class="text-xs opacity-50">' . date("h:i A", strtotime($msg['time_sent'])) . '</time>
                                      </div>
                                      <div class="chat-bubble">' . htmlspecialchars($msg['message']) . '</div>
                                  </div>';
                              } else {
                                  $comment .= '<div class="chat chat-start mt-2">
                                      <div class="chat-image avatar">
                                          <div class="w-10 rounded-full">
                                              <img src="' . $user_profile_comment . '" alt="profile picture">
                                          </div>
                                      </div>
                                      <div class="chat-header">
                                          ' . htmlspecialchars($msg['issue_owner_username']) . '
                                          <time class="text-xs opacity-50">' . date("h:i A", strtotime($msg['time_sent'])) . '</time>
                                      </div>
                                      <div class="chat-bubble">' . htmlspecialchars($msg['message']) . '</div>
                                  </div>';
                              }
                          }
                      }



                    $status = strtolower($row['status']);
                    $username = (htmlspecialchars($row['username']));
                    $profilePost = (htmlspecialchars($row['profile']));

                    if (!empty($profilePost) && file_exists('uploads/' . $profilePost)) {
                          $userProfilePost = 'uploads/' . $profilePost;
                      } else {
                          $userProfilePost = './uploads/defaultProfile.png';
                      }

                    $statusIcon = '';
                    if ($status === 'pending') {
                        $statusIcon = '<i class="fa-solid fa-spinner text-orange-600 animate-spin"></i>';     
                    } elseif ($status === 'approved') {
                        $statusIcon = '<i class="fa-regular fa-flag text-orange-600 animate-bounce"></i>';               
                    } elseif ($status === 'resolved') {
                        $statusIcon = '<i class="bx bx-check-circle text-xl text-emerald-600 animate-bounce"></i>';
                    } else if($status === 'rejected') {
                        $statusIcon = '<i class="fa-solid fa-ban text-red-600"></i>';
                    }
                    
                    $issue_id = $row['issue_id'];

                    $fullDescription = $row['description']; // Full text from DB

                    $shortDescription = $fullDescription;
                    $showSeeMore = '';
                    if (strlen($fullDescription) > 610) {
                        $shortDescription = substr($fullDescription, 0, 610) . "...";
                        $showSeeMore = '<button class="cursor-pointer font-medium hover:underline opacity-50"
                            onclick="document.getElementById(\'my_modal_' . $issue_id . '\').showModal()">
                            See more
                        </button>';
                    }

                       // Check if user already upvoted this issue
                      $userHasUpvoted = false;
                      if ($user_id) {
                          $sql_check = "SELECT * FROM upvotes WHERE issue_id=? AND user_id=?";
                          $stmt_check = $conn->prepare($sql_check);
                          $stmt_check->bind_param("ss", $issue_id, $user_id);
                          $stmt_check->execute();
                          $result_check = $stmt_check->get_result();
                          $userHasUpvoted = $result_check->num_rows > 0;
                          $stmt_check->close();
                      }

                      

                      // Get total upvotes for this issue
                      $upvote_sql = "SELECT COUNT(*) as total FROM upvotes WHERE issue_id=?";
                      $stmt_upvote = $conn->prepare($upvote_sql);
                      $stmt_upvote->bind_param("s", $issue_id);
                      $stmt_upvote->execute();
                      $upvote_result = $stmt_upvote->get_result()->fetch_assoc();
                      $total_upvotes = (int)$upvote_result['total'];
                      $stmt_upvote->close();

                      $photo = $row['photo'];

                      if (!empty($photo) && file_exists('uploads/' . $photo)) {
                          $photoPost = 'uploads/' . $photo;
                      } else {
                          $photoPost = './uploads/defaultProfile.png';
                      }
                      
                    echo '
          <div
            class="app-post-card bg-dark-modeF rounded-xl w-full min-h-120 max-h-120 border-dark-mode mt-2 flex justify-center transform hover:scale-102 transition ease-in-out duration-300"
          >
            <div id="picture" class="w-[70rem]">
              <img
                class="w-full h-full object-cover rounded-l-lg"
                src="' . $photoPost . '"
                alt="Picture"
              />
            </div>
            <div id="details" class="w-full relative">
              <div class="w-full">
                <div class="px-4 py-4 flex items-center gap-3">
                  <a href="check_profile.php?clicked_user_id='.$row['user_id'].'">
                    <img class="rounded-full w-10 h-10 overflow-hidden object-cover" src="'.$userProfilePost.'" alt="">
                  </a>
                  <div>
                    <a href="check_profile.php?clicked_user_id='.$row['user_id'].'">
                      <p class="hover:underline">'. $username .'</p>
                      <p class="hover:underline text-xs opacity-80">
                        ' . htmlspecialchars($row['date_time']) . '
                      </p>
                    </a>
                  </div>
                </div>
                <div id="caption" class="text-sm px-4">
                  <p class="font-semibold text-xl text-center">' . htmlspecialchars($row['issue']) . '</p>
                  <br>
                  <p class="font-semibold"><i class="fa-solid fa-location-dot"></i> ' . htmlspecialchars($row['location']) . '</p>
                  <p class="font-semibold"><i class="fa-solid fa-layer-group"></i> ' . htmlspecialchars($row['category']) . '</p>
                  <br />
                  <p class="text-justify w-full leading-snug tracking-normal break-words hyphens-auto">
                    '. $shortDescription .' 
                    '.$showSeeMore.'
                  </p>
                  <br />
                </div>

                <dialog id="my_modal_'.$issue_id.'" class="modal">
                  <div class="modal-box max-w-[50rem] max-h-140 rounded-xl px-3 pt-6 pb-3 bg-dark-modeF border-dark-mode">
                    <form method="dialog">
                      <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                    </form>

                          <div id="caption" class="text-sm px-4">
                            <p class="font-semibold text-light text-xl text-center">' . htmlspecialchars($row['issue']) . '</p>
                            <br>
                            <p class="font-semibold"><i class="fa-solid fa-location-dot"></i> ' . htmlspecialchars($row['location']) . '</p>
                            <p class="font-semibold"><i class="fa-solid fa-layer-group"></i> ' . htmlspecialchars($row['category']) . '</p>
                            <br />
                            <p class="text-justify w-full leading-snug tracking-normal break-words hyphens-auto">
                              ' . nl2br(htmlspecialchars($row['description'])) . '
                            </p>
                            <br />
                          </div>
                  </div>
                </dialog>

                <!-- Status -->
                <div class="absolute top-4 right-4"> 
                  ' . $statusIcon . '
                </div>
                
                 <!-- Upvote Count -->
                <div class="absolute bottom-4 left-8">
                    <p class="text-md font-semibold text-emerald-400" id="upvote-count-' . addslashes($issue_id) . '">
                        ' . $total_upvotes . ' ' . ($total_upvotes != 1 ? 'Upvotes' : 'Upvote') . '
                    </p>
                </div>

                
                <div id="Interactions" class="flex justify-between absolute bottom-2 right-2">
                    <!-- Upvote Button -->
                    <button 
                        id="upvote-btn-' . addslashes($issue_id) . '" 
                        onclick="upvote(\'' . addslashes($issue_id) . '\')" 
                        class="btn btn-ghost ' . ($userHasUpvoted ? 'text-emerald-400' : '') . ' border-nones outline-none shadow-none rounded-md px-5 hover:text-emerald-400 focus:text-emerald-400"
                    >
                        <i class="bx bxs-up-arrow-alt text-2xl"></i> Upvote
                    </button>

                    <!-- Comment Button -->
                    <button class="btn btn-ghost border-none outline-none shadow-none rounded-md px-5 hover:text-blue-500 focus:text-blue-500 cursor-pointer"
                            onclick="document.getElementById(\'my_chat_' . $issue_id . '\').showModal()"
                            >
                            <i class="fa-regular fa-comment"></i> Comment 
                    </button>

                  <dialog id="my_chat_'.$issue_id.'" class="modal">
                  <div class="modal-box max-w-[50rem] h-[36rem] rounded-xl bg-dark-modeF border-dark-mode p-0 flex flex-col">

                    <!-- header -->
                    <form method="dialog" class="bg-dark-modeF w-full sticky top-0 z-40 shrink-0">
                      <div class="profile-drop p-1 flex">
                        <h2 class="text-center font-medium flex-1 my-2">Comments Section</h2>
                        <button class="btn btn-sm btn-circle btn-ghost">✕</button>
                      </div>
                    </form>

                    <!-- scrollable messages -->
                    <div id="caption" class="flex-1 overflow-y-auto min-h-0">
                      <div id="chat-messages-'.$issue_id.'" class="text-sm p-5 space-y-3">
                        '.$comment.'
                      </div>
                    </div>

                    <!-- input bar – flex child, always at bottom -->
                    <div class="shrink-0 bg-dark-modeF py-2 px-3">
                      <form class="comment-form flex gap-2" data-issue-id="'.$issue_id.'">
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
                </dialog>
                </div>
                </div>
              </div>
            </div>
          </div>';
                  }
              }
              else {
                   echo '<div class="w-full flex justify-center items-center h-[60vh]">
                     <p class="text-gray-500 text-center">No reports found.</p>
                   </div>';
              }
              $conn->close();
          ?>
        </section>
    </main>

    
 
      <!-- Flag Issue Button -->
      <div>
        <button
          class="btn app-primary-btn app-floating-cta text-sm text-white border-none fixed bottom-5 right-5 rounded-lg px-5 py-4 bg-blue-500 transform hover:bg-blue-700 hover:scale-110 transition ease-in-out duration-300 z-10"
          onclick="my_modal_flagging.showModal()"
        >
          <i class="fas fa-bullhorn text-lg"></i> Flag Issue
        </button>
      
          <dialog id="my_modal_flagging" class="modal">
            <div class="modal-box app-form-modal max-w-130 max-h-140 bg-dark-modeF border-dark-mode">
              <form method="dialog">
                <button
                  class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2"
                >
                  <i class="bx bx-x text-xl"></i>
                </button>
              </form>
              
            <form action="flagging_issue.php" method="POST" enctype="multipart/form-data">
              <div><input type="hidden" name="userName" value="<?php echo htmlspecialchars($userName); ?>"</div>
              <h3 class="text-xl font-bold text-center text-blue-500">
                <i class="fas fa-bullhorn text-xl text-blue-500"></i> Flag Issue
              </h3>
              <div class="flex justify-center mt-5">
                <fieldset class="fieldset w-full">

          <!-- Important Notice -->
            <p class="text-justify text-[13px] text-red-600 w-full leading-snug tracking-normal break-words hyphens-auto mb-1">
              <span class="uppercase font-bold text-red-700 tracking-wider text-[12px]">
                Important Notice
              </span>
              <span class="block mt-1 font-medium text-red-600 text-xs">
                Please fill out all required details carefully and do not leave any field blank. 
                For text fields that do not apply, write <span class="font-semibold text-red-700">N/A</span>. 
                For file uploads, simply select a file if applicable. Ensure all information is accurate to avoid delays.
              </span>
            </p>



                <!-- Image Preview Container -->
                <div id="imagePreviewContainer" class="hidden">
                  <div class="relative">
                    <img id="imagePreview" src="#" alt="Preview" class="w-full h-[30rem] rounded-lg border border-gray-300 object-cover"/>
                  </div>
                </div>

                  <div>
                    <legend class="fieldset-legend text-sm">Attach Photo</legend>
                    <input
                      type="file"
                      name="photo"
                      id="photoInput"
                      accept="image/*"
                      required
                      class="outline-none text-sm hover:border-blue-500 focus:border-blue-500 w-full bg-dark-modeF border-dark-mode file-input"
                    />
                  </div>
                  
                  <div>
                    <legend class="fieldset-legend text-sm">
                      What is the Issue?
                    </legend>
                    <input
                      type="text"
                      name="issue"
                      class="input rounded-md outline-none text-sm hover:border-blue-500 focus:border-blue-500 w-full py-2 px-3 bg-dark-modeF border-dark-mode"
                      placeholder="Issue"
                      required
                      oninput="formatInput2(this)"
                    />
                  </div>

                  <div>
                    <legend class="fieldset-legend text-sm">Municipality</legend>
                    <input
                      type="text"
                      name="municipality"
                      class="input rounded-md outline-none text-sm hover:border-blue-500 focus:border-blue-500 w-full py-2 px-3 bg-dark-modeF border-dark-mode"
                      placeholder="Municipality"
                      required
                      oninput="formatInput2(this)"
                    />
                  </div>
                  <div>
                    <legend class="fieldset-legend text-sm">Barangay</legend>
                    <input
                      type="text"
                      name="barangay"
                      class="input rounded-md outline-none text-sm hover:border-blue-500 focus:border-blue-500 w-full py-2 px-3 bg-dark-modeF border-dark-mode"
                      placeholder="Barangay"
                      required
                      oninput="formatInput2(this)"
                    />
                  </div>
                   <div>
                     <legend class="fieldset-legend text-sm">Category</legend>
                                       <select
                                       name="category"
                                       required
                                       class="select shadow-sm w-full select-ghost bg-base-100 hover:border-blue-500 cursor-pointer focus:border-blue-500 outline-none rounded-md bg-dark-modeF border-dark-mode"
                                       >
                                       <option class="focus:bg-base-300">Infrastructure</option>
                                       <option class="focus:bg-base-300">Sanitation / Environment</option>
                                       <option class="focus:bg-base-300">Safety & Security</option>
                                       <option class="focus:bg-base-300">Utilities / Services</option>
                                       <option class="focus:bg-base-300">Public Facilities</option>
                                       <option class="focus:bg-base-300">Others / Miscellaneous</option>
                                       </select>
                   </div>

                  <div>
                    <legend class="fieldset-legend text-sm">Description</legend>
                    <textarea
                      class="textarea placeholder-[#808080] text-justify w-full leading-snug tracking-normal break-words hyphens-auto rounded-md outline-none text-sm hover:border-blue-500 focus:border-blue-500 w-full py-2 px-3 bg-dark-modeF border-dark-mode"
                      placeholder="Issue Description"
                      rows="8"
                      cols="8"
                      name="description"
                      required
                      oninput="formatInput2(this)"
                    ></textarea>
                  </div>
                  
                  
                  <button
                    type="submit"
                    name="submit"
                    class="btn mt-3 border-none shadow-sm bg-blue-500 rounded-lg text-white hover:bg-blue-700 transition ease-in-out duration-300"
                  >
                      <i class="fas fa-bullhorn text-md"></i> Flag
                    </div>
                  </button>
                </fieldset>
              </div>
            </form>
            </div>
          </dialog>
      </div>


      <footer class="w-full bg-dark-modeF text-sm text-center"><p>&copy; 2025 | Bayanihan</p></footer>
    <script src="other.js?v=40"></script>
  </body>

<?php
if (isset($_GET['flag'])) {
    $flag = $_GET['flag'];
    if ($flag === 'success') {
        echo '<script>
            Swal.fire({
            title: "Issue Flagged!",
            text: "Thank you for helping your community!",
            icon: "success",
            timer: 2000,
            showConfirmButton: false
            }).then(() => {
                // Remove ?flag=success from URL to prevent popup on refresh
               const url = new URL(window.location);
               url.searchParams.delete("flag");
               window.history.replaceState({}, document.title, url);
            });
        </script>';
    } 
}
?>

</html>
