// Mobile menu toggle
document.addEventListener("DOMContentLoaded", function () {
  const menuBtn = document.getElementById("menuBtn");
  const mobileMenu = document.getElementById("mobileMenu");

  menuBtn?.addEventListener("click", function () {
    // toggle class hidden
    if (mobileMenu.classList.contains("hidden")) {
      mobileMenu.classList.remove("hidden");
    } else {
      mobileMenu.classList.add("hidden");
    }
  });

  const searchBtn = document.getElementById("searchBtn");
  const serchall = document.getElementById("serchall");
  searchBtn?.addEventListener("click", function () {
    // toggle class hidden
    if (serchall.classList.contains("hidden")) {
      serchall.classList.remove("hidden");
    } else {
      serchall.classList.add("hidden");
    }
  });

  const scrollContainer = document.querySelector(".no-scrollbar");
  const scrollRight = document.getElementById("scrollRight");
  scrollRight?.addEventListener("click", () => {
    scrollContainer.scrollBy({
      left: 200,
      behavior: "smooth",
    });
  });
  const scrollLeft = document.getElementById("scrollLeft");
  scrollLeft?.addEventListener("click", () => {
    scrollContainer.scrollBy({
      right: 200,
      behavior: "smooth",
    });
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const likeBtn = document.getElementById("like-btn");
  if (!likeBtn) return;
  const postId = likeBtn.dataset.postId;
  const likeCount = document.getElementById("like-count");

  if (localStorage.getItem("liked_" + postId)) {
    likeBtn.disabled = true;
    likeBtn.innerHTML = "💗 ถูกใจแล้ว";
  }

  likeBtn.addEventListener("click", function () {
    fetch(like_ajax_obj.ajax_url, {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: new URLSearchParams({
        action: "increase_like",
        post_id: postId,
      }),
    })
      .then((res) => res.json())
      .then((data) => {
        if (data.success) {
          likeCount.textContent = data.new_likes.toLocaleString();
          localStorage.setItem("liked_" + postId, true);
          likeBtn.innerHTML = "💗 ถูกใจแล้ว";
          likeBtn.disabled = true;
        }
      });
  });
});
