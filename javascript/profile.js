document.addEventListener("DOMContentLoaded", () => {
  fetch("../php/profile_check.php", {
    method: "GET",
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.success) {
        document.getElementById("firstName").value = data.firstname;
        document.getElementById("lastName").value = data.lastname;
        document.getElementById("email").value = data.email;
        document.getElementById("phone").value = data.phone;
      } else {
        alert(data.message);
        window.location.href = "../php/login.php";
      }
    })
    .catch((err) => {
      console.error("Profile fetch error:", err);
      alert("Something went wrong.");
    });

  document.getElementById("logoutBtn").addEventListener("click", () => {
    fetch("../php/logout.php").then(() => {
      window.location.href = "../php/login.php";
    });
  });
});
