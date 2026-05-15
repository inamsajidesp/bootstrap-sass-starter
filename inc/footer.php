<footer id="footer" aria-label="Site Footer">
    <div class="upper-footer">
        <div class="needhelp-section text-start">
            <div class="container d-flex align-items-center">
                <div class="text">
                    <h2>need help?</h2>
                    <p class="m-0">Austin Seal Company is committed to provide the highest quality sealing and gasket
                        solutions.</p>
                </div>
                <img src="./images/technical-support.png" class="img-fluid" alt="">
            </div>
        </div>
    </div>
    <div class="mid-footer">
        <div class="container">
            <div class="row text-start">
                <div class="col-xl-4 col-sm-12 pe-xl-5 pb-4 pb-xl-0 text-center text-xl-start">
                    <h3>Company overview</h3>
                    <p class="pe-xl-5 text-justify text-capitalize">Austin Seal Company has experienced and knowledgeable
                        account managers and customer service representatives, as well as a large, local inventory to
                        help you with all of your sealing needs.</p>
                    <img src="./images/iso9001-2.png" class="img-fluid iso9001" alt="iso9001">
                </div>
                <div class="col-xl-2 col-sm-6 col-md-4 text-center text-sm-start">
                    <h3>Quick links</h3>
                    <nav aria-label="Quick links footer navigation">
                        <ul class="list-unstyled p-0 m-0">
                            <li><a href="index.php">Home</a></li>
                            <li><a href="about.php">About Us</a></li>
                            <li><a href="authorized-distributor.php">Authorized Distributor</a></li>
                            <li><a href="markets-served.php">Markets Served</a></li>
                            <li><a href="get-quote.php">Get Quote</a></li>
                            <li><a href="get-info.php">Get Info</a></li>
                            <li><a href="technical-info.php">Technical Info</a></li>
                            <li><a href="contact.php">Contact Us</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="col-xl-3 col-sm-6 col-md-4 text-center text-sm-start">
                    <h3>Our products</h3>
                    <nav aria-label="Our products footer navigation">
                        <ul class="list-unstyled p-0 m-0">
                            <li><a href="kalrez.php">Kalrez®</a></li>
                            <li><a href="#">O-Rings</a></li>
                            <li><a href="#">Spliced O-Rings</a></li>
                            <li><a href="#">Custom Molded Shapes</a></li>
                            <li><a href="#">Gaskets</a></li>
                            <li><a href="#">Spring Energized (PTFE) Seals</a></li>
                            <li><a href="#">Extrusions</a></li>
                            <li><a href="#">Specialty Products and Services</a></li>
                            <li><a href="#">Materials</a></li>
                            <li><a href="#">EMI / RFI Shielding</a></li>
                            <li><a href="#">Vacuum</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="col-xl-3 col-sm-12 col-md-4 text-center text-md-start">
                    <h3>Get in Touch</h3>
                    <ul class="list-unstyled p-0 m-0 mx-auto mx-md-0 text-start site-info">
                        <li class="d-flex gap-3 mb-3">
                            <i class="myiconfont myiconfont-location-fill fs-3 mt-2 text-primary"></i>
                            <address class="m-0">9400 Business Dr. Austin, <br>TX 78758</address>
                        </li>
                        <li class="mb-3">
                            <a class="d-flex gap-3 align-items-center" href="mailto:sales@austinseal.com">
                                <i class="myiconfont myiconfont-email-fill text-primary"></i>
                                <span>sales@austinseal.com</span>
                            </a>
                        </li>
                        <li class="mb-3">
                            <a class="d-flex gap-3 align-items-center" href="tel:5128320047">
                                <i class="myiconfont myiconfont-phone-fill fs-5 text-primary"></i>
                                <span>512.832.0047</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="lower-footer">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <span class="copyright">©2025, <strong>Austin Seal Company</strong>. All Rights Reserved.</span>
            <span class="designby">Design by: <a href="https://www.espinspire.com/" target="_blank" aria-label="Design by Espinspire - Opens in a new window"><img src="images/espinspire.png" alt="Espinspire"></a></span>
        </div>
    </div>
</footer>
<div class="footer-text text-center">
    <div class="container py-4 text-justify">
        <p class="m-0">The information set forth here in is furnished free of charge and is based on technical data that Austin Seal Company believes to be reliable. It is intended for use by persons having technical skill, at their own discretion and risk. The handling precaution information contained herein is given with the understanding that those using it will satisfy themselves that their particular conditions of use present no health or safety hazards. Because conditions of product use and disposal are outside our control, we make no warranties, express or implied, and assume no liability in connection with any use of this information. As with any material, evaluation of any compound under end-use conditions prior to specification is essential. Nothing herein is to be taken as a license to operate under or a recommendation to infringe or any patents.</p>
    </div>
</div>
</div>
<!-- Option 1: Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<script src="https://code.jquery.com/jquery-2.2.4.min.js"
    integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44=" crossorigin="anonymous"></script>
<script src="./js/splide.min.js"></script>
<script src="js/jquery.countTo.js"></script>
<script src="./js/scripts.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper(".mySwiper", {
        effect: "coverflow",
        grabCursor: true,
        centeredSlides: true,
        slidesPerView: "auto",
        coverflowEffect: {
            rotate: 50,
            stretch: 0,
            depth: 100,
            modifier: 1,
            slideShadows: true,
        },
        loop: true,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
</script>
</body>

</html>