@extends('front.layouts.app')
@section('content')
<style link="https://cdn.jsdelivr.net/npm/sweetalert2@11"></style>
@php 
   $address = App\Models\Setting::where(['key' => 'Contact.address'])->first();
   $contact_number = App\Models\Setting::where(['key' => 'Contact.contact_number'])->first();
   $email = App\Models\Setting::where(['key' => 'Contact.contact_email'])->first();
   $whatsapp_number = App\Models\Setting::where(['key' => 'Contact.whatsapp_number'])->first();
   $thirdCategory = footerCategoryContent('thirdCategory');
   
@endphp
<section class="fw-contact-hero">
   <div class="container-fluid fw-shell fw-contact-hero-inner">
      <div>
         <p class="fw-eyebrow">WE’RE HERE TO HELP</p>
         <h1>Let’s start<br><em>a conversation.</em></h1>
      </div>
      <p>Questions about an order, a product or finding the right piece for your home? Our team would love to help.</p>
   </div>
</section>
<section class="fw-contact-section fw-section">
   <div class="container-fluid fw-shell fw-contact-layout">
      <div class="fw-contact-panel">
         <p class="fw-eyebrow">SEND US A MESSAGE</p>
         <h2>How can we help?</h2>
         <p class="fw-contact-intro">Share a few details and we’ll get back to you as soon as we can.</p>
         <form class="fw-contact-form"  id="contact">
               <div class="fw-form-row">
                  <label for="contact-name">Your name <span aria-hidden="true">*</span>
                     <input id="contact-name" name="name" type="text" placeholder="Enter your name" autocomplete="name" required>
                  </label>
                  <label for="contact-email">Email address <span aria-hidden="true">*</span>
                     <input id="contact-email" name="email" type="email" placeholder="you@example.com" autocomplete="email" required>
                  </label>
               </div>
               <label for="contact-phone">Phone number
                  <input id="contact-phone" name="phone_number" type="tel" placeholder="+91" autocomplete="tel">
               </label>
               <label for="contact-subject">What’s this about?
                  <select id="contact-subject" name="subject">
                     <option value="" selected disabled>Select a topic</option>
                     <option>Product enquiry</option>
                     <option>Order or delivery</option>
                     <option>Returns and support</option>
                     <option>Other</option>
                  </select>
               </label>
               <label for="contact-message">Your message <span aria-hidden="true">*</span>
                  <textarea id="contact-message" name="message" rows="5" placeholder="Tell us a little more..." required></textarea>
               </label>
               <button class="fw-button" type="submit">Send message <span aria-hidden="true">→</span></button>
         </form>
      </div>

      <aside class="fw-contact-aside">
         <div class="fw-contact-aside-heading">
               <p class="fw-eyebrow">CONTACT DETAILS</p>
               <h2>We’re just<br><em>a call away.</em></h2>
         </div>
         <div class="fw-contact-detail">
               <span class="material-symbols-outlined" aria-hidden="true">call</span>
               <div>
                  <h3>Call our team</h3>
                  <a href="tel:{{$contact_number->value}}">{{$contact_number->value}}</a>
                  <a href="tel:{{$whatsapp_number->value}}">{{$whatsapp_number->value}}</a>
               </div>
         </div>
         <div class="fw-contact-detail">
               <span class="material-symbols-outlined" aria-hidden="true">mail</span>
               <div><h3>Email us</h3><a href="mailto:{{$email->value}}">{{$email->value}}</a></div>
         </div>
         <div class="fw-contact-detail">
               <span class="material-symbols-outlined" aria-hidden="true">schedule</span>
               <div><h3>Visit or write to us</h3><p>Monday – Saturday<br>9:30 AM – 6:00 PM IST</p></div>
         </div>
         <div class="fw-contact-address">
               <span class="material-symbols-outlined" aria-hidden="true">location_on</span>
               <div>
                  {!! $thirdCategory['thirdCategory']->description !!}
                  
               </div>
         </div>
         <div class="fw-contact-note"><span class="material-symbols-outlined" aria-hidden="true">favorite</span>Helping you make a home you love.</div>
      </aside>
   </div>
</section>
@endsection
      
@push("scripts")
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {
    $('#contact').on('submit', function (e) {
        e.preventDefault();

        let formData = $(this).serialize();

        $.ajax({
            url: "{{ route('contact') }}",
            type: "POST",
            data: formData,
            success: function (response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    showConfirmButton: false,
                    timer: 2000
                }).then(() => {
        window.location.href = response.redirect_url; // back ho jayega
    });

            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let firstError = Object.values(errors)[0][0];

                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: firstError,
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Server Error',
                        text: 'Something went wrong. Please try again later.',
                    });
                }
            }
        });
    });
});
</script>
@endpush