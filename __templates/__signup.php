<div class="signup-page">

    <!-- LEFT SIDE -->

    <div class="signup-left">

        <div class="image-section">

            <img
                src="assets/signup-bg.png"
                alt="Photogram Community"
                class="signup-image">

        </div>


        <div class="left-content">

            <h1>Share what<br>matters</h1>

            <p>Capture. Share. Connect.</p>

            <div class="slider-dots">
                <span class="active"></span>
                <span></span>
                <span></span>
            </div>

        </div>

    </div>


    <!-- RIGHT SIDE -->

    <div class="signup-right">

        <div class="signup-form">

            <h1 class="logo">Photogram</h1>

            <div class="form-heading">

                <h2>Create Your Account</h2>

                <p>Join the Photogram community today</p>

            </div>
            <?php if (!empty($errors)) { ?>

                <div class="error-box">

                    <?php foreach ($errors as $error) { ?>

                        <p><?= htmlspecialchars($error) ?></p>

                    <?php } ?>

                </div>

            <?php } ?>


            <form method="POST">

                <!-- Username -->

                <div class="input-group">

                    <span class="input-icon">👤</span>

                    <input
                        type="text"
                        name="username"
                        placeholder="Username"
                        required>

                </div>


                <!-- Email -->

                <div class="input-group">

                    <span class="input-icon">✉</span>

                    <input
                        type="email"
                        name="email"
                        placeholder="Email"
                        required>

                </div>


                <!-- Phone -->

                <div class="input-group">

                    <span class="input-icon">☎</span>

                    <input
                        type="tel"
                        name="phone"
                        placeholder="Phone number"
                        required>

                </div>


                <!-- Password -->

                <div class="input-group">

                    <span class="input-icon">🔒</span>

                    <input
                        type="password"
                        name="password"
                        placeholder="Password"
                        required>

                </div>


                <button type="submit" class="signup-button">

                    Create Account

                </button>

            </form>


            <p class="login-text">

                Already have an account?

                <a href="login.php">
                    Login
                </a>

            </p>

        </div>

    </div>

</div>