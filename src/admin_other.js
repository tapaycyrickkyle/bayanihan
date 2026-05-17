document.addEventListener("DOMContentLoaded", function () {
  const tabs = document.querySelectorAll(
    "#reviewTabs label.tab input[type='radio']"
  );

  // Restore active tab from localStorage
  const savedTab = localStorage.getItem("activeTab");
  if (savedTab) {
    const input = document.querySelector(
      `#reviewTabs input[value="${savedTab}"]`
    );
    if (input) input.checked = true;
  }

  // Save active tab on change
  tabs.forEach((input) => {
    input.addEventListener("change", () => {
      if (input.checked) {
        localStorage.setItem("activeTab", input.value);
      }
    });
  });
});

function deleteUser(userId) {
  console.log("User ID to delete:", userId);

  Swal.fire({
    title: "Confirm Account Ban",
    text: "Are you sure you want to ban this user?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Yes, ban user!",
    cancelButtonText: "Cancel",
  }).then((result) => {
    if (!result.isConfirmed) return;

    Swal.showLoading();

    fetch("delete_user.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "user_id=" + encodeURIComponent(userId),
    })
      .then((res) => res.json())
      .then((data) => {
        console.log("Delete response:", data);
        if (data.success) {
          Swal.fire({
            icon: "success",
            title: "User Banned!",
            text: "The account has been successfully removed.",
            showConfirmButton: false,
            timer: 2000,
          });

          setTimeout(() => {
            location.reload();
          }, 2000);
        } else {
          Swal.fire("Error", data.message, "error");
        }
      })
      .catch((err) => {
        console.error(err);
        Swal.fire("Error", "Network or server error.", "error");
      });
  });
}

document.querySelectorAll(".comment-form-admin").forEach((form) => {
  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(this);
    const issueId = formData.get("issue_id");
    const message = formData.get("message").trim();

    if (!message) return;

    fetch("admin_comment.php", {
      method: "POST",
      body: formData,
    })
      .then((res) => res.json())
      .then((data) => {
        if (data.success) {
          const chatContainer = document.getElementById(
            `chat-messages-${issueId}`
          );

          // Remove "No comment yet" message if it exists
          const noCommentDiv = document.getElementById(
            `admin-no-comment-${issueId}`
          );
          if (noCommentDiv) {
            noCommentDiv.remove();
          }

          const newComment = document.createElement("div");
          newComment.classList.add("chat", "chat-end", "mt-2"); // admin always on chat-end
          newComment.innerHTML = `
            <div class="chat-image avatar">
              <div class="w-10 rounded-full">
                <img src="${data.profile}" alt="profile picture">
              </div>
            </div>
            <div class="chat-header">
              ${data.username} <time class="text-xs opacity-50">${data.time}</time>
            </div>
            <div class="chat-bubble">${data.message}</div>
          `;
          chatContainer.prepend(newComment);

          this.querySelector('input[name="message"]').value = "";
          chatContainer.scrollTop = 0;

          location.reload();
        } else {
          Swal.fire("Error", data.error || "Failed to post comment.", "error");
          console.error(data);
        }
      })
      .catch((err) => {
        Swal.fire("Error", "Network or server error.", "error");
        console.error(err);
      });
  });
});

// Admin Logout confirmation
/* ---- safe logout button ---- */
const logoutBtn = document.getElementById("admin_signOutBtn");
if (logoutBtn) {
  // ← add this line
  logoutBtn.addEventListener("click", function () {
    Swal.fire({
      title: "Are you sure?",
      text: "You’ll be signed out from your account.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Yes",
      cancelButtonText: "No",
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = "admin_signOut.php";
      }
    });
  });
}

/* ----------------------------------------------------------
   Admin delete comment – with SweetAlert2
---------------------------------------------------------- */
document.addEventListener("click", function (e) {
  if (!e.target.matches(".delete-btn")) return;

  const btn = e.target;
  const mid = btn.dataset.id;
  const bubble = btn.closest(".chat");

  Swal.fire({
    title: "Delete comment?",
    text: "You won't be able to revert this!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Yes, delete it!",
  }).then((result) => {
    if (!result.isConfirmed) return;

    Swal.showLoading(); // little spinner

    fetch("admin_delete_comment.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "message_id=" + encodeURIComponent(mid),
    })
      .then((r) => r.json())
      .then((res) => {
        if (res.success) {
          Swal.fire({
            title: "Deleted!",
            text: "Comment has been removed.",
            icon: "success",
            timer: 2000,
            showConfirmButton: false, // <- no OK button,
          }).then(() => {
            // Reload the page after popup
            location.reload();
          });
        } else {
          Swal.fire(
            "Error",
            res.reason || "Could not delete the comment.",
            "error"
          );
        }
      })
      .catch((err) => {
        console.error(err);
        Swal.fire("Network error", "Please try again later.", "error");
      });
  });
});

// Function to filter table rows
function filterTable(inputId, tableId) {
  const input = document.getElementById(inputId);
  const table = document.getElementById(tableId);
  if (!input || !table) return;

  input.addEventListener("keyup", function () {
    const filter = input.value.toLowerCase();
    const rows = table
      .getElementsByTagName("tbody")[0]
      .getElementsByTagName("tr");
    for (let i = 0; i < rows.length; i++) {
      let text = rows[i].innerText.toLowerCase();
      rows[i].style.display = text.includes(filter) ? "" : "none";
    }
  });
}

// Apply to both tables
filterTable("searchUsers", "usersTable");
filterTable("searchFlagged", "flaggedTable");
