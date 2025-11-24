<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Victoria's Lodge and Recreational Park</title>

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

<!-- Swiper -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>

<!-- AOS Animations -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />

<style>
    * { font-family: 'Inter', sans-serif; }
    .h-font { font-family: 'Playfair Display', serif; letter-spacing: 0.5px; }
    body { background: #f8f9fa; scroll-behavior: smooth; }
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button { -webkit-appearance: none; }
    input[type=number] { -moz-appearance: textfield; }

    /* NAVBAR */
    .navbar { font-family: 'Inter', sans-serif; backdrop-filter: blur(6px); }
    .navbar .nav-link { color: #333; font-size: 1rem; transition: 0.2s ease; }
    .navbar .nav-link:hover { color: #8b6f47; }
    .navbar-brand { color: #222; }
    .dropdown-menu { border-radius: 10px; padding: 10px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.15); }
    .dropdown-item { padding: 8px 15px; border-radius: 6px; transition: background 0.2s ease; }
    .dropdown-item:hover { background: #f1ece2; }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3 fixed-top">
<div class="container">
    <a class="navbar-brand h-font fs-3 fw-bold" href="#">Victoria's Lodge</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link px-3 fw-semibold" href="#home">Home</a></li>
            <li class="nav-item"><a class="nav-link px-3 fw-semibold" href="#about">About Us</a></li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle px-3 fw-semibold" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown">Services</a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#event">Event Venue</a></li>
                    <li><a class="dropdown-item" href="#apartelle">Apartelle</a></li>
                </ul>
            </li>
            <li class="nav-item"><a class="nav-link px-3 fw-semibold" href="#gallery">Gallery</a></li>
            <li class="nav-item"><a class="nav-link px-3 fw-semibold" href="#contact">Contact</a></li>
        </ul>
    </div>
</div>
</nav>
<div style="height: 90px;"></div>

<!-- HERO SECTION -->
<section id="home" class="container mt-5">
<div class="row g-4">
    <div class="col-lg-6" data-aos="fade-up">
        <div class="p-4 bg-white shadow rounded text-center">
            <h3 class="h-font fw-bold">Celebrate With Elegance</h3>
            <p class="mt-2">A refined venue ideal for weddings, reunions, birthdays, corporate gatherings, and more.</p>
            <button class="btn btn-dark px-4" data-bs-toggle="modal" data-bs-target="#eventInquiryModal">Inquire Now</button>
        </div>
    </div>
    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="150">
        <div class="p-4 bg-white shadow rounded text-center">
            <h3 class="h-font fw-bold">Your Serene Getaway</h3>
            <p class="mt-2">Unwind in peaceful surroundings and enjoy a relaxing stay in our cozy lodge.</p>
            <a href="#" class="btn btn-dark px-4" data-bs-toggle="modal" data-bs-target="#bookNowModal">Book Now</a>
        </div>
    </div>
</div>
</section>

<!-- ABOUT US -->
<section id="about" class="container mt-5" data-aos="fade-up">
<div class="text-center">
    <h2 class="h-font fw-bold">About Victoria's Lodge</h2>
    <p class="mt-3">Experience a serene retreat where luxury meets nature. Perfect for events, weekend stays, and tranquil getaways.</p>
</div>
</section>

<!-- SERVICES -->
<section id="event" class="container mt-5" data-aos="fade-up">
<div class="row g-4">
    <div class="col-lg-6">
        <div class="p-4 bg-white shadow rounded text-center">
            <h4 class="h-font fw-bold">Event Venue</h4>
            <p class="mt-2">Spacious, elegant, and fully equipped for your memorable events.</p>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="p-4 bg-white shadow rounded text-center">
            <h4 class="h-font fw-bold">Apartelle</h4>
            <p class="mt-2">Comfortable accommodations for overnight and weekend stays, perfect for families and groups.</p>
        </div>
    </div>
</div>
</section>

<!-- GALLERY -->
<section id="gallery" class="container-fluid px-lg-4 mt-5" data-aos="fade-up">
<div class="swiper swiper-container">
    <div class="swiper-wrapper">
        <div class="swiper-slide"><img src="images/carousel/1.jpg" class="w-100"></div>
        <div class="swiper-slide"><img src="images/carousel/2.jpg" class="w-100"></div>
        <div class="swiper-slide"><img src="images/carousel/3.jpg" class="w-100"></div>
        <div class="swiper-slide"><img src="images/carousel/4.jpg" class="w-100"></div>
        <div class="swiper-slide"><img src="images/carousel/5.jpg" class="w-100"></div>
        <div class="swiper-slide"><img src="images/carousel/6.jpg" class="w-100"></div>
    </div>
</div>
</section>

<!-- CONTACT -->
<section id="contact" class="container mt-5" data-aos="fade-up">
<div class="text-center">
    <h2 class="h-font fw-bold">Contact Us</h2>
    <p class="mt-3">Email: info@victoriaslodge.com | Phone: +63 912 345 6789</p>
</div>
</section>

<!-- LOGIN MODAL -->
<div class="modal fade" id="loginModal">
<div class="modal-dialog">
    <div class="modal-content">
        <form>
            <div class="modal-header">
                <h5><i class="bi bi-person-circle fs-3 me-2"></i> User Login</h5>
                <button type="reset" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label>Email</label>
                <input type="email" class="form-control shadow-none mb-3">
                <label>Password</label>
                <input type="password" class="form-control shadow-none mb-4">
                <div class="d-flex justify-content-between">
                    <button class="btn btn-dark">LOGIN</button>
                    <a href="#" class="text-secondary">Forgot Password?</a>
                </div>
            </div>
        </form>
    </div>
</div>
</div>

<!-- REGISTER MODAL -->
<div class="modal fade" id="registerModal">
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <form>
            <div class="modal-header">
                <h5><i class="bi bi-person-lines-fill fs-3 me-2"></i> User Registration</h5>
                <button type="reset" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-light">Your details must match your valid ID upon check-in.</div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label>Name</label><input type="text" class="form-control shadow-none"></div>
                    <div class="col-md-6 mb-3"><label>Email</label><input type="email" class="form-control shadow-none"></div>
                    <div class="col-md-6 mb-3"><label>Phone Number</label><input type="number" class="form-control shadow-none"></div>
                    <div class="col-md-6 mb-3"><label>Picture</label><input type="file" class="form-control shadow-none"></div>
                    <div class="col-md-12 mb-3"><label>Address</label><textarea class="form-control shadow-none"></textarea></div>
                    <div class="col-md-6 mb-3"><label>Pincode</label><input type="number" class="form-control shadow-none"></div>
                    <div class="col-md-6 mb-3"><label>Date of Birth</label><input type="date" class="form-control shadow-none"></div>
                    <div class="col-md-6 mb-3"><label>Password</label><input type="password" class="form-control shadow-none"></div>
                    <div class="col-md-6 mb-3"><label>Confirm Password</label><input type="password" class="form-control shadow-none"></div>
                </div>
                <div class="text-center"><button class="btn btn-dark">REGISTER</button></div>
            </div>
        </form>
    </div>
</div>
</div>

<!-- EVENT INQUIRY MODAL -->
<div class="modal fade" id="eventInquiryModal">
<div class="modal-dialog modal-xl">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="h-font fw-bold">Event Inquiry Form</h4>
            <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div class="mb-4">
                <div class="progress">
                    <div id="progressBar" class="progress-bar bg-dark" style="width:14%;"></div>
                </div>
            </div>
            <form id="eventForm">
                <div class="step">
                    <h5>Select your preferred date</h5>
                    <input type="date" class="form-control mt-3 shadow-none" required>
                </div>
                <div class="step d-none">
                    <h5>Event Type</h5>
                    <select class="form-select mt-3 shadow-none" required>
                        <option value="">Select type</option>
                        <option>Birthday</option>
                        <option>Wedding</option>
                        <option>Reunion</option>
                        <option>Team Building</option>
                        <option>Corporate Event</option>
                        <option>Anniversary</option>
                    </select>
                </div>
                <div class="step d-none">
                    <h5>Expected Number of Guests</h5>
                    <input type="number" class="form-control mt-3 shadow-none" required>
                </div>
                <div class="step d-none">
                    <h5>Select Venue</h5>
                    <select class="form-select mt-3 shadow-none" required>
                        <option value="">Choose venue</option>
                        <option>Garden Area</option>
                        <option>Pavillion</option>
                        <option>Poolside</option>
                        <option>Function Hall</option>
                    </select>
                </div>
                <div class="step d-none">
                    <h5>Theme (Optional)</h5>
                    <input type="text" class="form-control mt-3 shadow-none" placeholder="e.g., Rustic, Boho, Elegant">
                </div>
                <div class="step d-none">
                    <h5>Contact Information</h5>
                    <label>Email</label><input type="email" class="form-control shadow-none" required>
                    <label class="mt-3">Phone Number</label><input type="number" class="form-control shadow-none" required>
                </div>
                <div class="step d-none">
                    <h5>Additional Information</h5>
                    <textarea class="form-control mt-3 shadow-none" rows="4"></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" id="prevBtn">Previous</button>
            <button class="btn btn-dark" id="nextBtn">Next</button>
        </div>
    </div>
</div>
</div>

<!-- BOOK NOW MODAL -->
<div class="modal fade" id="bookNowModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="h-font fw-bold">Staycation Booking Form</h4>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-4">
                    <div class="progress">
                        <div id="bookingProgressBar" class="progress-bar bg-dark" style="width:25%;"></div>
                    </div>
                </div>
                <form id="bookingForm">
                    <div class="step">
                        <h5>Select Check-in and Check-out</h5>
                        <label>Check-in</label>
                        <input type="date" class="form-control mt-2 shadow-none" id="checkin" required>
                        <label class="mt-3">Check-out</label>
                        <input type="date" class="form-control mt-2 shadow-none" id="checkout" required>
                    </div>
                    <div class="step d-none">
                        <h5>Select Number of Rooms</h5>
                        <input type="number" class="form-control mt-2 shadow-none" id="roomCount" min="1" max="14" placeholder="Max 14 rooms" required>
                        <small id="availableRoomsInfo" class="text-muted">Available rooms: 14</small>
                    </div>
                    <div class="step d-none">
                        <h5>Guest Information</h5>
                        <label>Name</label>
                        <input type="text" class="form-control mt-2 shadow-none" required>
                        <label class="mt-3">Email</label>
                        <input type="email" class="form-control mt-2 shadow-none" required>
                        <label class="mt-3">Phone Number</label>
                        <input type="number" class="form-control mt-2 shadow-none" required>
                    </div>
                    <div class="step d-none">
                        <h5>Additional Requests</h5>
                        <textarea class="form-control mt-2 shadow-none" rows="4" placeholder="Any special requests?"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" id="bookingPrevBtn">Previous</button>
                <button class="btn btn-dark" id="bookingNextBtn">Next</button>
            </div>
        </div>
    </div>
</div>

<!-- JS LIBRARIES -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

<script>
AOS.init({ duration:900, easing:"ease-in-out", once:true });
var swiper = new Swiper(".swiper-container", {spaceBetween:30,effect:"fade",loop:true,autoplay:{delay:3500,disableOnInteraction:false}});
</script>

<!-- MULTI-STEP EVENT FORM -->
<script>
let currentStep = 0;
const steps = document.querySelectorAll("#eventInquiryModal .step");
const progressBar = document.getElementById("progressBar");
const nextBtn = document.getElementById("nextBtn");
const prevBtn = document.getElementById("prevBtn");

prevBtn.style.display = "none";
function updateSteps(){
    steps.forEach((s,i)=>s.classList.toggle("d-none",i!==currentStep));
    progressBar.style.width=((currentStep+1)*14)+"%";
    prevBtn.style.display=currentStep===0?"none":"inline-block";
    nextBtn.innerText=currentStep===steps.length-1?"Submit":"Next";
}
nextBtn.addEventListener("click",()=>{
    if(currentStep<steps.length-1){currentStep++;updateSteps();}
    else{alert("Your inquiry has been submitted!");document.getElementById("eventForm").reset();currentStep=0;updateSteps();bootstrap.Modal.getInstance(document.getElementById("eventInquiryModal")).hide();}
});
prevBtn.addEventListener("click",()=>{currentStep--;updateSteps();});
updateSteps();
</script>

<!-- MULTI-STEP BOOKING FORM WITH DYNAMIC ROOMS -->
<script>
let bookings = [
    {checkin: '2025-11-24', checkout: '2025-11-26', rooms: 5},
    {checkin: '2025-11-28', checkout: '2025-11-30', rooms: 3}
]; // example existing bookings

let bookingStep = 0;
const bookingSteps = document.querySelectorAll("#bookNowModal .step");
const bookingProgressBar = document.getElementById("bookingProgressBar");
const bookingNextBtn = document.getElementById("bookingNextBtn");
const bookingPrevBtn = document.getElementById("bookingPrevBtn");
const availableRoomsInfo = document.getElementById("availableRoomsInfo");
const roomCountInput = document.getElementById("roomCount");

bookingPrevBtn.style.display="none";
function updateBookingSteps(){
    bookingSteps.forEach((s,i)=>s.classList.toggle("d-none",i!==bookingStep));
    bookingProgressBar.style.width=((bookingStep+1)*25)+"%";
    bookingPrevBtn.style.display=bookingStep===0?"none":"inline-block";
    bookingNextBtn.innerText=bookingStep===bookingSteps.length-1?"Submit":"Next";
    updateAvailableRooms();
}
function updateAvailableRooms(){
    const checkin = new Date(document.getElementById("checkin").value);
    const checkout = new Date(document.getElementById("checkout").value);
    let booked = 0;
    if(checkin && checkout && checkin < checkout){
        bookings.forEach(b=>{
            const bIn = new Date(b.checkin), bOut = new Date(b.checkout);
            if(!(checkout <= bIn || checkin >= bOut)) booked += b.rooms;
        });
    }
    let available = 14 - booked;
    availableRoomsInfo.innerText = "Available rooms: "+available;
    roomCountInput.max = available;
}
bookingNextBtn.addEventListener("click",()=>{
    if(bookingStep<bookingSteps.length-1){bookingStep++;updateBookingSteps();}
    else{alert("Your booking has been submitted!");document.getElementById("bookingForm").reset();bookingStep=0;updateBookingSteps();bootstrap.Modal.getInstance(document.getElementById("bookNowModal")).hide();}
});
bookingPrevBtn.addEventListener("click",()=>{bookingStep--;updateBookingSteps();});
updateBookingSteps();
</script>

</body>
</html>
