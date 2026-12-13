<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Pakistan Flood Response</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="css/global.css">
    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .auth-card {
            max-width: 500px;
            width: 100%;
        }

        .role-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .role-option {
            padding: 20px;
            background: var(--bg-card);
            border: 2px solid transparent;
            border-radius: var(--radius-md);
            cursor: pointer;
            text-align: center;
            transition: all 0.3s ease;
        }

        .role-option:hover {
            border-color: var(--primary-green);
            transform: scale(1.05);
        }

        .role-option.active {
            border-color: var(--primary-green);
            background: linear-gradient(135deg, rgba(10, 110, 62, 0.2), rgba(78, 205, 196, 0.2));
        }

        .role-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .auth-links {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="auth-container fade-in">
        <div class="card auth-card">
            <h2 class="card-title text-center">Create Your Account</h2>

            <div id="alertBox"></div>

            <form id="registerForm">
                <!-- Full Name -->
                <div class="input-group">
                    <label for="fullName">Full Name *</label>
                    <input type="text" id="fullName" name="full_name" required>
                </div>

                <!-- Phone Number -->
                <div class="input-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" placeholder="03001234567" required>
                </div>

                <!-- Email -->
                <div class="input-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <!-- Password -->
                <div class="input-group">
                    <label for="password">Password * (min 6 characters)</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <!-- Confirm Password -->
                <div class="input-group">
                    <label for="confirmPassword">Confirm Password *</label>
                    <input type="password" id="confirmPassword" name="confirm_password" required>
                </div>

                <!-- Role Selection -->
                <div class="input-group">
                    <label>Select Your Role *</label>
                    <div class="role-selector">
                        <div class="role-option active" data-role="user">
                            <div class="role-icon">🙋</div>
                            <div>Affected Person</div>
                        </div>
                        <div class="role-option" data-role="volunteer">
                            <div class="role-icon">🤝</div>
                            <div>Volunteer</div>
                        </div>
                    </div>
                    <input type="hidden" id="role" name="role" value="user">
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
            </form>

            <div class="auth-links">
                <p>Already have an account? <a href="/login">Login here</a></p>
            </div>
        </div>
    </div>

    <script>
        // Handle role selection
        const roleOptions = document.querySelectorAll('.role-option');
        const roleInput = document.getElementById('role');

        roleOptions.forEach(option => {
            option.addEventListener('click', function () {
                // Remove active class from all
                roleOptions.forEach(opt => opt.classList.remove('active'));
                // Add active to clicked
                this.classList.add('active');
                // Update hidden input
                roleInput.value = this.getAttribute('data-role');
            });
        });

        // Handle form submission
        document.getElementById('registerForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const alertBox = document.getElementById('alertBox');

            // Client-side validation
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            if (password !== confirmPassword) {
                alertBox.innerHTML = '<div class="alert alert-danger">Passwords do not match!</div>';
                return;
            }

            if (password.length < 6) {
                alertBox.innerHTML = '<div class="alert alert-danger">Password must be at least 6 characters!</div>';
                return;
            }

            try {
                const response = await fetch('/api/auth/register', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const responseText = await response.text();
                // console.log('Response:', responseText); 

                let data;
                try {
                    data = JSON.parse(responseText);
                } catch (e) {
                    console.error('JSON Parse Error:', e);
                    alertBox.innerHTML = '<div class="alert alert-danger">Server error (Invalid JSON). Check console.</div>';
                    return;
                }

                if (response.ok && data.success) {
                     alertBox.innerHTML = '<div class="alert alert-success">Registration successful! Redirecting to login...</div>';
                    setTimeout(() => {
                        window.location.href = '/login';
                    }, 1500);
                } else {
                    // Check for validation errors (Laravel standard)
                    if (data.errors) {
                        let errorMsg = '<ul>';
                        for (const [key, messages] of Object.entries(data.errors)) {
                            errorMsg += `<li>${messages[0]}</li>`;
                        }
                        errorMsg += '</ul>';
                        alertBox.innerHTML = `<div class="alert alert-danger">${errorMsg}</div>`;
                    } else {
                        // Custom or other errors
                        alertBox.innerHTML = `<div class="alert alert-danger">${data.message || 'Registration failed.'}</div>`;
                    }
                }
            } catch (error) {
                console.error('Registration error:', error);
                alertBox.innerHTML = `<div class="alert alert-danger">Error: ${error.message}</div>`;
            }
        });

        // Check for role parameter in URL
        const urlParams = new URLSearchParams(window.location.search);
        const roleParam = urlParams.get('role');
        if (roleParam === 'volunteer') {
            document.querySelector('[data-role="volunteer"]').click();
        }
    </script>
</body>

</html>
