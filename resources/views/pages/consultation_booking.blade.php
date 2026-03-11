@extends('app')
@section('title','home')

@section('style')

@endsection

@section('content')

<section class="page-hero">
    <div class="container">
        <h1>Schedule Booking</h1>
        <p class="breadcrumb">Home / Schedule Booking</p>
    </div>
</section>



<div class="booking-wrapper">

    <!-- HEADER -->
    <div class="booking-header">
        <h1>Schedule Your Astrology Consultation</h1>
        <p>Book a personalized session with our expert astrologers</p>
    </div>

    <!-- BODY -->
    <div class="booking-body">

        <!-- YOUR FORM -->
        <form id="bookingForm" novalidate>

            <div class="grid">

                <div>
                    <label>Full Name</label>
                    <input type="text" placeholder="Your full name" required>
                </div>

                <div>
                    <label>Phone</label>
                    <input type="tel" placeholder="+91 98765 43210" required>
                </div>

                <div>
                    <label>Email (optional)</label>
                    <input type="email" placeholder="you@example.com">
                </div>

                <div>
                    <label>Consultation Type</label>
                    <select>
                        <option>Video Call</option>
                        <option>Phone Call</option>
                        <option>In-person</option>
                    </select>
                </div>

                <div>
                    <label>Birth Date</label>
                    <input type="date">
                    <div class="muted">Optional — improves chart accuracy</div>
                </div>

                <div>
                    <label>Birth Time</label>
                    <input type="time">
                </div>

                <div class="full">
                    <label>Place of Birth / Current City</label>
                    <input type="text" placeholder="City, Country">
                </div>

                <div>
                    <label>Choose Astrologer</label>
                    <select>
                        <option>Astro Raju Maharaj</option>
                        <option>Pt. Suresh Sharma</option>
                        <option>Acharya Meera</option>
                    </select>
                </div>

                <div>
                    <label>Duration</label>
                    <select>
                        <option>15 minutes</option>
                        <option selected>30 minutes</option>
                        <option>60 minutes</option>
                    </select>
                </div>

                <div>
                    <label>Preferred Date</label>
                    <input type="date" required>
                </div>

                <div>
                    <label>Available Slots</label>


                    <label for="slotSelect">Select Time Slot:</label>
                    <select id="slotSelect" name="slot_time">
                        <option value="">-- Choose a Slot --</option>
                        <option value="10:00 AM">10:00 AM</option>
                        <option value="11:00 AM">11:00 AM</option>
                        <option value="1:00 PM">1:00 PM</option>
                        <option value="4:00 PM">4:00 PM</option>
                    </select>

                    <p class="selected-text">Selected Slot: <strong id="slotText">None</strong></p>



                </div>

                <div class="full">
                    <label>Notes / Questions</label>
                    <textarea placeholder="Briefly describe your concern"></textarea>
                </div>

                <div>
                    <label>Payment Method</label>
                    <select>
                        <option>UPI</option>
                        <option>Card</option>
                        <option>Pay on Arrival</option>
                    </select>
                </div>

                <div>
                    <label>Promo Code</label>
                    <input type="text" placeholder="Enter promo code">
                </div>

            </div>

            <!-- SUMMARY + CTA -->
            <div style="display:flex;gap:16px;margin-top:26px;flex-wrap:wrap">
                <div style="flex:1">
                    <div class="summary">
                        <strong>Booking Summary</strong>
                        <div style="margin-top:6px">No slot selected</div>
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:10px">
                    <button type="button" class="btn ghost">Preview</button>
                    <button type="submit" class="btn">Book Appointment</button>
                </div>
            </div>

        </form>

    </div>
</div>
@endsection

@section('script')
@endsection