// Theme Controller
const themeToggles = document.querySelectorAll(".js-theme-toggle input");

function applyTheme(theme) {
  document.documentElement.setAttribute("data-theme", theme);
  localStorage.setItem("theme", theme);

  themeToggles.forEach((toggle) => {
    toggle.checked = theme === "lofi";
  });
}

const savedTheme = localStorage.getItem("theme") || "dark";
applyTheme(savedTheme);

themeToggles.forEach((toggle) => {
  toggle.addEventListener("change", (e) => {
    applyTheme(e.target.checked ? "lofi" : "dark");
  });
});

// // Scroll Animation
// const posts = document.querySelectorAll(".post");

// const observer = new IntersectionObserver((entries) => {
//   entries.forEach((entry) => {
//     if (entry.isIntersecting) {
//       entry.target.classList.add("show");
//       entry.target.classList.remove("hide");
//     } else {
//       entry.target.classList.remove("show");
//       entry.target.classList.add("hide");
//     }
//   });
// });

// posts.forEach((post, index) => {
//   if (index === 0) {
//     post.classList.add("show"); // first post visible immediately
//   } else {
//     post.classList.add("hide"); // hide initially
//     observer.observe(post); // observe for fade-in
//   }
// });

// Upvote Function
function reorderPosts() {
  const feedContainer = document.getElementById("feed-container");
  const posts = Array.from(feedContainer.children);

  // Map posts with their upvote count
  const postsWithVotes = posts.map((post) => {
    const votes = parseInt(
      post.querySelector("[id^='upvote-count-']").textContent
    );
    return { post, votes };
  });

  // Sort posts by upvote count DESC
  postsWithVotes.sort((a, b) => b.votes - a.votes);

  // Only move posts that are out of order
  postsWithVotes.forEach((item, index) => {
    const currentPost = feedContainer.children[index];
    if (currentPost !== item.post) {
      feedContainer.insertBefore(item.post, currentPost);
    }
  });
}

function upvote(issueId) {
  fetch("upvote.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "issue_id=" + encodeURIComponent(issueId),
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.success) {
        const countEl = document.getElementById("upvote-count-" + issueId);
        const btnEl = document.getElementById("upvote-btn-" + issueId);

        // Update text count
        countEl.textContent = `${data.total_upvotes} ${
          data.total_upvotes != 1 ? "Upvotes" : "Upvote"
        }`;
        countEl.classList.add("pop");
        setTimeout(() => countEl.classList.remove("pop"), 300);

        // Toggle active button color
        if (data.userHasUpvoted) {
          btnEl.classList.add("text-emerald-400");
        } else {
          btnEl.classList.remove("text-emerald-400");
        }

        reorderPosts();
      }
    })
    .catch((err) => console.error("Error:", err));
}

// Image Preview Only
document.addEventListener("DOMContentLoaded", function () {
  const photoInput = document.getElementById("photoInput");
  const imagePreview = document.getElementById("imagePreview");
  const imagePreviewContainer = document.getElementById(
    "imagePreviewContainer"
  );

  function handleFileSelect(file) {
    if (!file.type.match("image.*")) {
      Swal.fire({
        title: "Invalid File",
        text: "Please select an image file (JPEG, PNG, GIF, etc.)",
        icon: "error",
        confirmButtonText: "OK",
      });
      return;
    }

    // if (file.size > 5 * 1024 * 1024) {
    //   Swal.fire({
    //     title: "File Too Large",
    //     text: "Please select an image smaller than 5MB",
    //     icon: "error",
    //     confirmButtonText: "OK",
    //   });
    //   return;
    // }

    const reader = new FileReader();
    reader.onload = function (e) {
      if (imagePreview) {
        imagePreview.src = e.target.result;
      }
      if (imagePreviewContainer) {
        imagePreviewContainer.classList.remove("hidden");
      }
    };
    reader.readAsDataURL(file);
  }

  // File input change event
  if (photoInput) {
    photoInput.addEventListener("change", function (event) {
      if (event.target.files[0]) {
        handleFileSelect(event.target.files[0]);
      }
    });
  }

  // Reset preview when modal closes
  const flaggingModal = document.getElementById("my_modal_flagging");
  if (flaggingModal) {
    flaggingModal.addEventListener("close", function () {
      if (photoInput) {
        photoInput.value = "";
      }
      if (imagePreviewContainer) {
        imagePreviewContainer.classList.add("hidden");
      }
      if (imagePreview) {
        imagePreview.src = "#";
      }
    });
  }
});

// Profile Preview Only
document.addEventListener("DOMContentLoaded", function () {
  const photoInput = document.getElementById("profileInput");
  const imagePreview = document.getElementById("profilePreview");

  function handleFileSelect(file) {
    if (!file.type.match("image.*")) {
      Swal.fire({
        title: "Invalid File",
        text: "Please select an image file (JPEG, PNG, GIF, etc.)",
        icon: "error",
        confirmButtonText: "OK",
      });
      return;
    }

    // if (file.size > 5 * 1024 * 1024) {
    //   Swal.fire({
    //     title: "File Too Large",
    //     text: "Please select an image smaller than 5MB",
    //     icon: "error",
    //     confirmButtonText: "OK",
    //   });
    //   return;
    // }

    const reader = new FileReader();
    reader.onload = function (e) {
      if (imagePreview) {
        imagePreview.src = e.target.result;
      }
    };
    reader.readAsDataURL(file);
  }

  // File input change event
  if (photoInput) {
    photoInput.addEventListener("change", function (event) {
      if (event.target.files[0]) {
        handleFileSelect(event.target.files[0]);
      }
    });
  }
});

// User Logout confirmation
const userSignOutButton = document.getElementById("signOutBtn");
if (userSignOutButton) {
  userSignOutButton.addEventListener("click", function () {
    Swal.fire({
      title: "Are you sure?",
      text: "You'll be signed out from your account.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Yes",
      cancelButtonText: "No",
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = "signOut.php";
      }
    });
  });
}

function passView() {
  const inputText = document.getElementById("inputText");
  const eyeIcon = document.getElementById("eyeIcon");

  if (inputText.type === "password") {
    inputText.type = "text";
    eyeIcon.classList.remove("fa-eye");
    eyeIcon.classList.add("fa-eye-slash");
  } else {
    inputText.type = "password";
    eyeIcon.classList.remove("fa-eye-slash");
    eyeIcon.classList.add("fa-eye");
  }
}

function toggleDropdown(id) {
  document.querySelectorAll('[id$="Dropdown"]').forEach((dropdown) => {
    if (dropdown.id === id) {
      dropdown.classList.toggle("hidden");
    } else {
      dropdown.classList.add("hidden");
    }
  });
}

// First tab group (blue)
const tabs1 = document.querySelectorAll("#statusTab1 .tab");
tabs1.forEach((tab) => {
  tab.addEventListener("click", () => {
    // Remove active styles from all
    tabs1.forEach((t) => t.classList.remove("bg-blue-500", "text-white"));
    // Add active style to the clicked one
    tab.classList.add("bg-blue-500", "text-white");
  });
});

// Second tab group (orange)
const tabs2 = document.querySelectorAll("#statusTab2 .tab");
tabs2.forEach((tab) => {
  tab.addEventListener("click", () => {
    // Remove active styles from all
    tabs2.forEach((t) => t.classList.remove("bg-orange-500", "text-white"));
    // Add active style to the clicked one
    tab.classList.add("bg-orange-500", "text-white");
  });
});

// For Emerald Tabs
const tabs3 = document.querySelectorAll("#statusTab3 .tab");
tabs3.forEach((tab) => {
  tab.addEventListener("click", () => {
    tabs3.forEach((t) => t.classList.remove("bg-emerald-500", "text-white"));
    tab.classList.add("bg-emerald-500", "text-white");
  });
});

// For Yellow Tabs
const tabs4 = document.querySelectorAll("#statusTab4 .tab");
tabs4.forEach((tab) => {
  tab.addEventListener("click", () => {
    tabs4.forEach((t) => t.classList.remove("bg-yellow-500", "text-white"));
    tab.classList.add("bg-yellow-500", "text-white");
  });
});

// Delete Post
function moveToTrash(issueId) {
  console.log("Issue ID to delete:", issueId);
  console.log("Type of issueId:", typeof issueId);
  Swal.fire({
    title: "Are you sure?",
    text: "This post will be permanently deleted!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Yes, delete it!",
    cancelButtonText: "Cancel",
  }).then((result) => {
    if (!result.isConfirmed) return;

    Swal.showLoading();

    fetch("delete_issue.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "issue_id=" + encodeURIComponent(issueId),
    })
      .then((res) => res.json())
      .then((data) => {
        console.log("Delete response:", data);
        if (data.success) {
          Swal.fire({
            icon: "success",
            title: "Post Deleted!",
            text: "The post has been removed successfully.",
            showConfirmButton: false,
            timer: 2000,
          });

          setTimeout(() => {
            location.reload();
          }, 2000);
        } else {
          Swal.fire("Error", "Failed to delete. (" + data + ")", "error");
        }
      })
      .catch((err) => {
        console.error(err);
        Swal.fire("Error", "Network or server error.", "error");
      });
  });
}

//Profile Post Photo Update
document.addEventListener("DOMContentLoaded", function () {
  // Find all file inputs that start with "photoInput-"
  const photoInputs = document.querySelectorAll(
    'input[type="file"][id^="photoInput-"]'
  );

  photoInputs.forEach((input) => {
    const issueId = input.id.split("-")[1]; // extract the issue ID
    const imagePreview = document.getElementById("imagePreview-" + issueId);
    const imagePreviewContainer = document.getElementById(
      "imagePreviewContainer-" + issueId
    );
    const removeImageBtn = document.getElementById("removeImage-" + issueId);

    function handleFileSelect(file) {
      if (!file.type.match("image.*")) {
        Swal.fire({
          title: "Invalid File",
          text: "Please select an image file (JPEG, PNG, GIF, etc.)",
          icon: "error",
          confirmButtonText: "OK",
        });
        return;
      }

      const reader = new FileReader();
      reader.onload = function (e) {
        imagePreview.src = e.target.result;
        imagePreviewContainer.classList.remove("hidden");
      };
      reader.readAsDataURL(file);
    }

    // File input change event
    input.addEventListener("change", function (event) {
      if (event.target.files[0]) {
        handleFileSelect(event.target.files[0]);
      }
    });
  });
});

// Comment Section
document.querySelectorAll(".comment-form").forEach((form) => {
  form.addEventListener("submit", function (e) {
    e.preventDefault(); // Prevent normal form submission

    const issueId = this.dataset.issueId;
    const message = this.querySelector('input[name="message"]').value;

    if (!message) return;

    fetch("user_comment.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: `issue_id=${encodeURIComponent(
        issueId
      )}&message=${encodeURIComponent(message)}`,
    })
      .then((res) => res.json())
      .then((data) => {
        if (data.success) {
          // Append the new comment to the chat
          const chatContainer = document.getElementById(
            `chat-messages-${issueId}`
          );

          // Remove "No comment yet" message if it exists
          const noCommentDiv = document.getElementById(`no-comment-${issueId}`);
          if (noCommentDiv) {
            noCommentDiv.remove();
          }

          // Add new comment
          const newComment = document.createElement("div");
          newComment.classList.add("chat", "chat-end", "mt-2");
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
          chatContainer.scrollTop = chatContainer.scrollHeight;
        } else {
          alert("Failed to post comment.");
        }
      })
      .catch((err) => console.error(err));
  });
});

document.addEventListener("DOMContentLoaded", () => {
  const forms = document.querySelectorAll(".resolveform");

  forms.forEach((form) => {
    form.addEventListener("submit", function (e) {
      e.preventDefault(); // Stop regular submit

      Swal.fire({
        title: "Are you sure?",
        text: "This issue will be marked as resolved.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, mark as resolved",
        cancelButtonText: "Cancel",
      }).then((result) => {
        if (result.isConfirmed) {
          form.submit(); // Submit only after confirmation
        }
      });
    });
  });
});

function formatInput(input) {
  // Remove special characters
  input.value = input.value.replace(/[^a-zA-Z0-9 ]/g, "");

  // Capitalize first letter
  if (input.value.length > 0) {
    input.value = input.value.charAt(0).toUpperCase() + input.value.slice(1);
  }
}

function formatInput2(input) {
  // Capitalize first letter
  if (input.value.length > 0) {
    input.value = input.value.charAt(0).toUpperCase() + input.value.slice(1);
  }
}

function formatInput3(input) {
  const prefix = "Barangay ";

  // If value doesn't start with the prefix, add it
  if (!input.value.startsWith(prefix)) {
    // Remove any extra "Barangay" or spaces, then re-add correct prefix
    input.value = prefix + input.value.replace(prefix, "").trimStart();
  }

  // Capitalize first letter AFTER the prefix only
  const afterPrefix = input.value.slice(prefix.length);
  if (afterPrefix.length > 0) {
    input.value =
      prefix + afterPrefix.charAt(0).toUpperCase() + afterPrefix.slice(1);
  }
}
