<?php include "header.php" ?>
<section class="contact-section">
    <h2>Get in Touch</h2>

    <div class="contact-cards">
        <div class="card">
            <div class="icon phone">📞</div>
            <h3>Call Us</h3>
            <p>+91 6390005308</p>
            <p>
               +91 8887521559
            </p>
        </div>

        <div class="card">
            <div class="icon email">✉️</div>
            <h3>Email</h3>
            <p>useandgrow@useandgrow.in</p>
        </div>

        <div class="card">
            <div class="icon location">📍</div>
            <h3>Visit Us</h3>
            <p>C-6 Vibhutikhand , Gomti Nagar Lucknow </p>
        </div>
    </div>
</section>

<section class="container">
    <div class="join-section">
        <div class="image-contect mt40">
            <img src="assats/img/lead-removebg-preview.png" alt="">
        </div>
        <div>
            <form class="join-form" action="save_form.php" method="POST">
                <h2 id="formTitle">Join as a Brand</h2>
                <p id="formLine">Grow your brand with Instagram influencers</p>

                <div class="type-switch">
                    <span class="active" onclick="changeType('Brand')">Brand</span>
                    <span onclick="changeType('Influencer')">Influencer</span>
                </div>

                <input type="text" name="name" placeholder="Your Name" minlength="2" maxlength="30" required>
                <input type="tel" name="number" placeholder="Contact Number" maxlength="10">
                <input type="email" name="email" placeholder="as@gmail.com" required>
                <input type="text" id="userType" name="type" value="Brand" readonly>

                <input type="text" name="website" placeholder="https://instagram.com/yourname" >
                <textarea name="message" placeholder="Your Message" minlength="5" maxlength="200" ></textarea>

                <button type="submit">Submit</button>
            </form>

        </div>
    </div>
</section>
<?php include "footer.php" ?>