document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("registerForm");
  const sendOtpBtn = document.getElementById("sendOtpBtn");
  const otpSection = document.getElementById("otpSection");
  const phoneInput = document.getElementById("phone");
  const otpInput = document.getElementById("otp");
  const timerDisplay = document.getElementById("otp-timer");

  let generatedOtp = "";
  let isOtpVerified = false;
  let timer, otpTimeout;

  function startTimer(duration) {
    let timeLeft = duration;
    sendOtpBtn.disabled = true;
    timerDisplay.textContent = `Resend OTP in ${timeLeft}`;

    timer = setInterval(() => {
      timeLeft--;
      timerDisplay.textContent = `Resend OTP in ${timeLeft}`;
      if (timeLeft <= 0) {
        clearInterval(timer);
        timerDisplay.textContent = "";
        sendOtpBtn.disabled = false;
        sendOtpBtn.textContent = "Resend OTP";
      }
    }, 1000);
  }

  sendOtpBtn.addEventListener("click", () => {
    const phone = phoneInput.value.trim();
    if (!/^\d{10}$/.test(phone)) {
      alert("Enter a valid 10-digit phone number.");
      return;
    }

    generatedOtp = Math.floor(1000 + Math.random() * 9000).toString();
    alert("📩 OTP Sent: " + generatedOtp); // For testing

    otpSection.style.display = "block";
    otpInput.value = "";
    isOtpVerified = false;

    startTimer(30);
  });

  otpInput.addEventListener("input", () => {
    clearTimeout(otpTimeout);
    const enteredOtp = otpInput.value.trim();

    if (enteredOtp.length === 4) {
      otpTimeout = setTimeout(() => {
        if (enteredOtp === generatedOtp) {
          alert("✅ OTP Verified");
          isOtpVerified = true;
          phoneInput.readOnly = true;
          sendOtpBtn.style.display = "none";
          otpSection.style.display = "none";
          timerDisplay.style.display = "none";
        } else {
          alert("❌ Incorrect OTP");
          isOtpVerified = false;
          otpInput.style.borderColor = "red";
        }
      }, 1000);
    }
  });

  form.addEventListener("submit", (e) => {
    e.preventDefault();

    const firstname = document.getElementById("firstname").value.trim();
    const lastname = document.getElementById("lastname").value.trim();
    const phone = phoneInput.value.trim();
    const email = document.getElementById("reg-email").value.trim();
    const password = document.getElementById("reg-password").value;
    const confirmPassword = document.getElementById("confirm-password").value;
    const termsAgreed = form.querySelector('input[type="checkbox"]').checked;

    if (
      !firstname ||
      !lastname ||
      !phone ||
      !email ||
      !password ||
      !confirmPassword
    ) {
      alert("Please fill in all fields.");
      return;
    }

    if (password !== confirmPassword) {
      alert("Passwords do not match.");
      return;
    }

    if (!isOtpVerified) {
      alert("Please verify OTP.");
      return;
    }

    if (!termsAgreed) {
      alert("You must agree to the terms.");
      return;
    }

    const data = { firstname, lastname, phone, email, password };

    fetch("../php/register_check.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(data),
    })
      .then((res) => res.json())
      .then((response) => {
        if (response.success) {
          alert("🎉 Registered successfully!");
          window.location.href = "../php/login.php";
        } else {
          alert("❌ " + response.message);
        }
      })
      .catch((err) => {
        console.error(err);
        alert("❌ Something went wrong.");
      });
  });
});
