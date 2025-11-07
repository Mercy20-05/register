document.getElementById('regForm').addEventListener('submit', function(e) {
  const phone = document.querySelector('[name="phone"]').value;
  const pass = document.querySelector('[name="password"]').value;
  const cpass = document.querySelector('[name="confirm_password"]').value;

  if (!/^\d{10}$/.test(phone)) {
    alert("Phone number must be 10 digits!");
    e.preventDefault();
  }

  if (pass !== cpass) {
    alert("Passwords do not match!");
    e.preventDefault();
  }
});
