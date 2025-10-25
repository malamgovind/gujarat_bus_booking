document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("loginForm");

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;

    if (!email || !password) {
      alert("Please enter email and password.");
      return;
    }

    fetch("../php/login_check.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ email, password }),
    })
      .then((res) => {
        if (!res.ok) throw new Error("Server error");
        return res.json();
      })
      .then((data) => {
        if (data.success) {
          const prevPage = document.referrer;
          // Optional: check if referrer is not the login page itself
          if (prevPage && !prevPage.includes("login")) {
            // window.location.href = prevPage;
            window.location.href = data.redirect;
          }
        } else {
          alert(data.message);
        }
      })
      .catch((err) => {
        console.error("Fetch error:", err);
        alert("Something went wrong.");
      });
  });
});
