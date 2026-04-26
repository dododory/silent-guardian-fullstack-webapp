/*
File Name: enhancements.js
Author: Pei-Yao Liu
Student ID: 105685208
Purpose: This file is for the enhancements of JavaScript
Created: 04/10/2025
Last updated: 04/10/2025
Description: The first enhancement is use for all pages on mobile screen, and the second enhancement is use for check out buttom in payment.html
*/

"use strict";

/*enhancement1 - hamburger menu*/
function initResponsiveMenu() {
    var toggleMenu = document.querySelector('.toggle_menu');
    var navLinks = document.querySelector('.nav_links');
    var menuOverlay = document.querySelector('.overlay_menu');
    if (!toggleMenu || !navLinks || !menuOverlay) {
        return;
    }

    //open & close the toggle menu
    toggleMenu.addEventListener('click', function() {
        navLinks.classList.toggle('active');
        toggleMenu.classList.toggle('active');
        menuOverlay.classList.toggle('active');
        
        //prevent the body scrolling when open the menu
        if (navLinks.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    });

    //close the menu when click the overlay
    menuOverlay.addEventListener('click', function() {
        navLinks.classList.remove('active');
        toggleMenu.classList.remove('active');
        menuOverlay.classList.remove('active');
        document.body.style.overflow = '';
    });

    //close menu when click the nav links
    var links = navLinks.querySelectorAll('a');
    links.forEach(function(link) {
        link.addEventListener('click', function() {
            navLinks.classList.remove('active');
            toggleMenu.classList.remove('active');
            menuOverlay.classList.remove('active');
            document.body.style.overflow = '';
        });
    });

    //close hamburger menu when the screen >767px
    var mobileMediaQuery = window.matchMedia('(max-width: 767px)');
    function handleScreenChange(e) {
        if (!e.matches) {
            navLinks.classList.remove('active');
            toggleMenu.classList.remove('active');
            menuOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    //listen for screen size changes
    mobileMediaQuery.addEventListener('change', handleScreenChange);
}

/*enhancement2 - successful payment notification & modal control*/
function initPaymentNotification() {
    var paymentForm = document.getElementById('paymentForm');
    var modal = document.getElementById('paymentSuccessModal');  
    var closeBtn = document.getElementById('closeSuccessModalBtn');
    if (!paymentForm || !modal || !closeBtn) return;
    
    var originalSubmitHandler = paymentForm.onsubmit;

    paymentForm.onsubmit = function(event) {
        event.preventDefault(); //prevent the form submitted immediately
        var isValid = originalSubmitHandler ? originalSubmitHandler.call(this, event) : true;
        if (isValid) {
            modal.style.display = 'block'; //display successful payment
        }
        return false;
    };

    closeBtn.addEventListener('click', function() {
        modal.style.display = 'none'; //hide the notification window
        paymentForm.submit(); //submit the payment form when click the close buttom
    });
}
//initialize the enhancements when page loads
window.addEventListener('load', function() {
    initResponsiveMenu();
    initPaymentNotification();
});
