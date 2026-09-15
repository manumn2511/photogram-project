<div class="login-page">

    <!-- LEFT SIDE -->

    <div class="login-left">

        <img
            src="assets/signup-bg.png"
            alt="Photogram Community"
            class="login-image">

        <div class="left-content">

            <h1>Welcome back!</h1>

            <p>
                Your moments, your memories,
                and your community are waiting for you.
            </p>

        </div>

    </div>


    <!-- RIGHT SIDE -->

    <div class="login-right">

        <div class="login-form">

            <h1 class="logo">
                Photogram
            </h1>


            <div class="form-heading">

                <h2>WELCOME BACK</h2>

                <p>
                    Log in to continue sharing your moments
                </p>

            </div>
            <?php if (!empty($errors)) { ?>

                <div class="error-box">

                    <?php foreach ($errors as $error) { ?>

                        <p><?= htmlspecialchars($error) ?></p>

                    <?php } ?>

                </div>

            <?php } ?>

            <form method="POST">

                <!-- USERNAME / EMAIL -->

                <div class="input-group">

                    <span class="input-icon">👤</span>

                    <input
                        type="text"
                        name="email"
                        placeholder="Email"
                        required>

                </div>


                <!-- PASSWORD -->

                <div class="input-group">

                    <span class="input-icon">🔒</span>

                    <input
                        type="password"
                        name="password"
                        placeholder="Password"
                        required>

                </div>





                <button
                    type="submit"
                    class="login-button">

                    Log In

                </button>

            </form>


            <p class="signup-text">

                Don't have an account?

                <a href="signup.php">
                    Sign Up
                </a>

            </p>

        </div>

    </div>

</div>