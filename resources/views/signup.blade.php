<!DOCTYPE html>
<html>
<head>
  <title>Signup</title>
  <style>
    body { font-family: Arial; background: #f8f9fa; display: flex; justify-content: center; align-items: center; height: 100vh; }
    form { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 300px; }
    input { width: 100%; padding: 10px; margin: 8px 0; border-radius: 5px; border: 1px solid #ccc; }
    button { width: 100%; background: #007bff; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { background: #0056b3; }
    span.error { color: red; font-size: 12px; }
  </style>
</head>
<body>

  <form action="/signup" method="POST">
    @csrf
    <h2 style="text-align:center;">Create Account</h2>

    <input type="text" id="name" name="name" placeholder="Full Name" required>
    <span id="nameError" class="error"></span>

    <input type="email" id="email" name="email" placeholder="Email" required>
    <span id="emailError" class="error"></span>

    <input type="text" id="phone" name="phone" placeholder="Phone Number" required pattern="\d{10}" title="Enter 10 digit phone number">
    <span id="phoneError" class="error"></span>

    <input type="password" id="password" name="password" placeholder="Password" required>
    <span id="passwordError" class="error"></span>

    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required>
    <span id="confirmPasswordError" class="error"></span>

    <button type="submit">Sign Up</button>

    @if (session('success'))
      <p style="color:green; text-align:center;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
      <ul style="color:red;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    @endif
  </form>

  <script>
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('password_confirmation');

    nameInput.addEventListener('input', () => {
        document.getElementById('nameError').innerText = nameInput.value.length < 3 ? 'Name must be at least 3 characters' : '';
    });

    emailInput.addEventListener('input', () => {
        const regex = /^\S+@\S+\.\S+$/;
        document.getElementById('emailError').innerText = regex.test(emailInput.value) ? '' : 'Enter a valid email';
    });

    phoneInput.addEventListener('input', () => {
        const regex = /^\d{10}$/;
        document.getElementById('phoneError').innerText = regex.test(phoneInput.value) ? '' : 'Enter a 10-digit phone number';
    });

    passwordInput.addEventListener('input', () => {
        document.getElementById('passwordError').innerText = passwordInput.value.length < 6 ? 'Password must be at least 6 characters' : '';
    });

    confirmPasswordInput.addEventListener('input', () => {
        document.getElementById('confirmPasswordError').innerText = confirmPasswordInput.value !== passwordInput.value ? 'Passwords do not match' : '';
    });
  </script>

</body>
</html>
