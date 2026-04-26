/*
    File Name: part2.js
    Author: Pei-Yao Liu
    Student ID: 105685208
    Target: enquiry.html file is reference by the JS file
    Purpose: This file is for payment page functionality
    Created: 29/09/2025
    Last updated: 27/10/2025
    Description: this is used for index.html, product.html, enquiry.html, payment.html, about.html, enhancements.html, enhancements2.html
*/

"use strict";

// set to false to disable validation
var debug = false;

//initialize function
function init() {
    var bodyClass = document.body.className;
    if (bodyClass.indexOf("enquiry_page") !== -1) {
        initEnquiryPage();
    } 
    else if (bodyClass.indexOf("payment") !== -1) {
        initPaymentPage();
    }
}

//enquiry page initialization
function initEnquiryPage() {
    var enquiryForm = document.getElementById("enquiryForm");
    if (!enquiryForm) return;
    
    // Initialize order summary update listeners
    initOrderSummary();
    
    // Only attach validation if debug mode is enabled
    if (debug) {
        enquiryForm.onsubmit = validateEnquiry;
    } else {
        // Still need to store data for payment page
        enquiryForm.onsubmit = function() {
            storeBooking();
            return true; // Allow form submission without validation
        };
    }
}

// Initialize order summary functionality
function initOrderSummary() {
    var productSelect = document.getElementById("product_range");
    var quantityInput = document.getElementById("quantity");
    var featureCheckboxes = document.querySelectorAll('input[name="product1_features"], input[name="product2_features"], input[name="product3_features"]');
    
    if (productSelect) {
        productSelect.addEventListener("change", updateOrderSummary);
    }
    if (quantityInput) {
        quantityInput.addEventListener("input", updateOrderSummary);
    }
    featureCheckboxes.forEach(function(checkbox) {
        checkbox.addEventListener("change", updateOrderSummary);
    });
    
    // Initial update
    updateOrderSummary();
}

// Update order summary display
function updateOrderSummary() {
    var productSelect = document.getElementById("product_range");
    var quantityInput = document.getElementById("quantity");
    var featureCheckboxes = document.querySelectorAll('input[name="product1_features"], input[name="product2_features"], input[name="product3_features"]');
    
    // Product prices
    var prices = {
        "product1": 79,
        "product2": 29,
        "product3": 54
    };
    
    // Feature prices
    var featurePrices = {
        "co": 19,
        "battery": 15,
        "detection": 49
    };
    
    // Get selected values
    var selectedProduct = productSelect ? productSelect.value : "";
    var quantity = parseInt(quantityInput ? quantityInput.value : 0) || 0;
    
    // Get selected features total
    var featuresTotal = 0;
    featureCheckboxes.forEach(function(checkbox) {
        if (checkbox.checked) {
            var featureValue = checkbox.value;
            featuresTotal += featurePrices[featureValue] || 0;
        }
    });
    
    // Calculate total
    var productPrice = selectedProduct ? (prices[selectedProduct] || 0) : 0;
    var subtotal = productPrice * quantity;
    var total = subtotal + featuresTotal;
    
    // Update display
    var estimatedTotal = document.getElementById("estimated_total");
    if (estimatedTotal) {
        estimatedTotal.textContent = total.toFixed(2);
    }
}

//validate enquiry form
function validateEnquiry() {
    var errMsg = "";
    var result = true;

    //get values
    var firstName = document.getElementById("first_name").value;
    var lastName = document.getElementById("last_name").value;
    var phone = document.getElementById("phone").value;
    var email = document.getElementById("email").value;
    var address = document.getElementById("address").value;
    var suburb = document.getElementById("suburb").value;
    var state = document.getElementById("state").value;
    var postcode = document.getElementById("postcode").value;
    var productRange = document.getElementById("product_range").value;
    var quantity = document.getElementById("quantity").value;


    //first name (required, max 25 characters, alpha characters and hyphens only)
    if (firstName == "") {
        errMsg = errMsg + "Please enter your first name.\n";
        result = false;
    }
    else if (firstName.length > 25) {
        errMsg = errMsg + "First name must be less than 25 characters.\n";
        result = false;
    }
    else if (!firstName.match(/^[a-zA-Z\s-]+$/)) {
        errMsg = errMsg + "First name must only contain alpha characters or hyphens.\n";
        result = false;
    }

    //last name (required, max 25 characters, alpha characters and hyphens only)
    if (lastName == "") {
        errMsg = errMsg + "Please enter your last name.\n";
        result = false;
    }
    else if (lastName.length > 25) {
        errMsg = errMsg + "Last name must be less than 25 characters.\n";
        result = false;
    }
    else if (!lastName.match(/^[a-zA-Z-]+$/)) {
        errMsg = errMsg + "Last name must only contain alpha characters or hyphens.\n";
        result = false;
    }

    //phone (required, 10 digits)
    if (phone == "") {
        errMsg = errMsg + "Please enter your phone number.\n";
        result = false;
    }
    else if (!phone.match(/^[0-9]{10}$/)) {
        errMsg = errMsg + "Phone number must be 10 digits.\n";
        result = false;
    }

    //email (required, email format)
    if (email == "") {
        errMsg = errMsg + "Please enter your email address.\n";
        result = false;
    }
    else if (!email.match(/^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i)) {
        errMsg = errMsg + "Please enter a valid email address.\n";
        result = false;
    }

    //street address (required, max 40 characters, alphanumeric and spaces only)
    if (address == "") {
        errMsg = errMsg + "Please enter your street address.\n";
        result = false;
    }
    else if (address.length > 40) {
        errMsg = errMsg + "Street address must be less than 40 characters.\n";
        result = false;
    }
    else if (!address.match(/^[a-zA-Z0-9\s]+$/)) {
        errMsg = errMsg + "Street address must only contain alphanumeric and spaces.\n";
        result = false;
    }

    //suburb (required, max 20 characters, alphanumeric and spaces only)
    if (suburb == "") {
        errMsg = errMsg + "Please enter your suburb/town.\n";
        result = false;
    }
    else if (suburb.length > 20) {
        errMsg = errMsg + "Suburb/town must be less than 20 characters.\n";
        result = false;
    }
    else if (!suburb.match(/^[a-zA-Z0-9\s]+$/)) {
        errMsg = errMsg + "Suburb/town must only contain alphanumeric and spaces.\n";
        result = false;
    }

    //state (required)
    if (state == "") {
        errMsg = errMsg + "Please select a state.\n";
        result = false;
    }

    //postcode (required, 4 digits)
    if (postcode == "") {
        errMsg = errMsg + "Please enter your postcode.\n";
        result = false;
    }
    else if (!postcode.match(/^\d{4}$/)) {
        errMsg = errMsg + "Postcode must be 4 digits.\n";
        result = false;
    }
    //matches selected state
    else {
        var tempMsg = checkStatePostcode(state, postcode);
        if (tempMsg != "") {
            errMsg = errMsg + tempMsg;
            result = false;
        }
    }

    //preferred contact radio (required)
    var contact = getPreferredContact();
    if (contact == "Unknown") {
        errMsg = errMsg + "Please select your preferred contact.\n";
        result = false;
    }

    //product range (required)
    if (productRange == "" || productRange == "none") {
        errMsg = errMsg + "Please select a product.\n";
        result = false;
    }

    //quantity (required, must be positive integer)
    if (quantity == "" || quantity == "0") {
        errMsg = errMsg + "Please enter a quantity (must be greater than 0).\n";
        result = false;
    }
    else if (!quantity.match(/^\d+$/) || parseInt(quantity) <= 0) {
        errMsg = errMsg + "Product Quantity must be Positive integer.\n";
        result = false;
    }

    if (errMsg != "") {
        alert(errMsg);
        return false;
    }
    else {
        storeBooking();
        return false;
    }
}

//match state and postcode
function checkStatePostcode(state, postcode) {
    var errMsg = "";
    var validPostcode = false;
    switch(state) {
        case 'VIC':
            if (!postcode.match(/^[38]\d{3}$/)) {
                errMsg = "Postcode does not match the state. VIC postcodes start with 3 or 8.\n";
            }
            break;
        case 'NSW':
            if (!postcode.match(/^[12]\d{3}$/)) {
                errMsg = "Postcode does not match the state. NSW postcodes start with 1 or 2.\n";
            }
            break;
        case 'QLD':
            if (!postcode.match(/^[49]\d{3}$/)) {
                errMsg = "Postcode does not match the state. QLD postcodes start with 4 or 9.\n";
            }
            break;
        case 'NT':
            if (!postcode.match(/^0\d{3}$/)) {
                errMsg = "Postcode does not match the state. NT postcodes start with 0.\n";
            }
            break;
        case 'WA':
            if (!postcode.match(/^6\d{3}$/)) {
                errMsg = "Postcode does not match the state. WA postcodes start with 6.\n";
            }
            break;
        case 'SA':
            if (!postcode.match(/^5\d{3}$/)) {
                errMsg = "Postcode does not match the state. SA postcodes start with 5.\n";
            }
            break;
        case 'TAS':
            if (!postcode.match(/^7\d{3}$/)) {
                errMsg = "Postcode does not match the state. TAS postcodes start with 7.\n";
            }
            break;
        case 'ACT':
            if (!postcode.match(/^0\d{3}$/)) {
                errMsg = "Postcode does not match the state. ACT postcodes start with 0 or 2.\n";
            }
            break;
        default:
            errMsg = "Please select a valid state.\n";
    }
    
    return errMsg;
}

//get selected preferred contact
function getPreferredContact() {
    var contactName = "Unknown";
    var contactArray = document.getElementsByName("contact");
    for (var i = 0; i < contactArray.length; i++) {
        if (contactArray[i].checked) {
            contactName = contactArray[i].value;
        }
    }
    return contactName;
}
//get the selected of features for a product
function getProductFeatures(productNum) {
    var features = [];
    var checkboxes = document.querySelectorAll('input[name="product' + productNum + '_features"]:checked');
    for (var i = 0; i < checkboxes.length; i++) {
        features.push(checkboxes[i].value);
    }
    return features.join(',');
}

//save to session storage
function storeBooking() {
    sessionStorage.firstName = document.getElementById("first_name").value;
    sessionStorage.lastName = document.getElementById("last_name").value;
    sessionStorage.phone = document.getElementById("phone").value;
    sessionStorage.email = document.getElementById("email").value;
    sessionStorage.address = document.getElementById("address").value;
    sessionStorage.suburb = document.getElementById("suburb").value;
    sessionStorage.state = document.getElementById("state").value;
    sessionStorage.postcode = document.getElementById("postcode").value;
    sessionStorage.contact = getPreferredContact();
    sessionStorage.comment = document.getElementById("comment").value || "";
    sessionStorage.productRange = document.getElementById("product_range").value;
    sessionStorage.quantity = document.getElementById("quantity").value || "0";
    
    sessionStorage.features1 = getProductFeatures(1);
    sessionStorage.features2 = getProductFeatures(2);
    sessionStorage.features3 = getProductFeatures(3);

    //redirect to payment page
    window.location.href = 'payment.php';
}

//payment page initialization
function initPaymentPage() {
    if (sessionStorage.firstName == undefined) {
        alert('No order data found. Please fill in the enquiry form first.');
        window.location.href = 'enquiry.php';
        return;
    }
    //the submit button event
    var paymentForm = document.getElementById('paymentForm');
    if (paymentForm) {
        // Only attach validation if debug mode is enabled
        if (debug) {
            paymentForm.onsubmit = validatePaymentForm;
        }
        // If debug is false, form submits without client-side validation
    }
    getBooking();

    //the cancel button event
    var cancelBtn = document.querySelector('.btn_cancel');
    if (cancelBtn) {
        cancelBtn.onclick = cancelOrder;
    }
}

//calculate total cost (products, features, shipping, and tax)
function calcCost() {
    var prices = {
        'product1': 79,
        'product2': 29,
        'product3': 54
    };
    var featurePrices = {
        'co': 19, //feature1
        'battery': 15, //feature2
        'detection': 49 //feature3
    };
    //product subtotal
    var subtotal = 0;
    var productRange = sessionStorage.productRange || '';
    var quantity = Number(sessionStorage.quantity) || 0;
    
    if (productRange && quantity > 0) {
        var price = prices[productRange] || 0;
        subtotal = price * quantity;
    }
    
    //features cost
    var featuresCost = 0;
    var features1 = sessionStorage.features1 ? sessionStorage.features1.split(',').filter(function(f) { return f != ""; }) : [];
    var features2 = sessionStorage.features2 ? sessionStorage.features2.split(',').filter(function(f) { return f != ""; }) : [];
    var features3 = sessionStorage.features3 ? sessionStorage.features3.split(',').filter(function(f) { return f != ""; }) : [];
    
    for (var i = 0; i < features1.length; i++) {
        featuresCost += featurePrices[features1[i]] || 0;
    }
    for (var i = 0; i < features2.length; i++) {
        featuresCost += featurePrices[features2[i]] || 0;
    }
    for (var i = 0; i < features3.length; i++) {
        featuresCost += featurePrices[features3[i]] || 0;
    }
    //shipping & tax cost
    var shippingCost = 20;
    var tax = (subtotal + featuresCost) * 0.1;
    var total = subtotal + featuresCost + shippingCost + tax;

    return {
        subtotal: subtotal,
        featuresCost: featuresCost,
        features1: features1,
        features2: features2,
        features3: features3,
        shippingCost: shippingCost,
        tax: tax,
        total: total
    };
}

//display shipping info on payment page
function getBooking() {
    var costs = calcCost();
    var shippingInfoEl = document.querySelector('.shipping_info');
    if (shippingInfoEl) {
        shippingInfoEl.innerHTML = 
            '<h3>Shipping Information</h3>' +
            '<p>' + sessionStorage.firstName + ' ' + sessionStorage.lastName + '</p>' +
            '<p>' + sessionStorage.phone + '</p>' +
            '<p>' + sessionStorage.email + '</p>' +
            '<p>' + sessionStorage.address + '</p>' +
            '<p>' + sessionStorage.suburb + ', ' + sessionStorage.state + ' ' + sessionStorage.postcode + '</p>';
    }
    
    // Display customer comment - hide section if no comment
    var customerComment = sessionStorage.comment || '';
    var commentSection = document.querySelector('.comment_section');
    if (commentSection) {
        if (customerComment && customerComment.trim() !== '') {
            commentSection.style.display = 'block';
            var commentEl = document.getElementById('customer_comment');
            if (commentEl) {
                commentEl.textContent = customerComment;
            }
        } else {
            commentSection.style.display = 'none';
        }
    }
    
    var productNames = {
        'product1': 'INKBIRDPLUS Portable Carbon Monoxide Detector',
        'product2': 'Fire Pro Carbon Monoxide Alarm',
        'product3': 'Quell Worry-Free Carbon Monoxide Alarm'
    };
    var prices = {
        'product1': 79,
        'product2': 29,
        'product3': 54
    };
    //display product if quantity > 0
    var tbody = document.querySelector('.product_table tbody');
    if (tbody) {
        tbody.innerHTML = '';
        var productRange = sessionStorage.productRange || '';
        var quantity = Number(sessionStorage.quantity) || 0;
        
        if (productRange && quantity > 0) {
            var productName = productNames[productRange] || 'Unknown Product';
            var price = prices[productRange] || 0;
            tbody.innerHTML = 
                '<tr>' +
                '<td>' + productName + '</td>' +
                '<td style="text-align:center;">' + quantity + '</td>' +
                '<td style="text-align:right;">$' + price.toFixed(2) + '</td>' +
                '</tr>';
        }
    }
    
    //display selected features
    var featurePrices = {
        'co': 19,
        'battery': 15,
        'detection': 49
    };
    var featureNames = {
        'co': 'Constant CO reminders',
        'battery': '10-year battery with digital display',
        'detection': 'Temperature and humidity detection'
    };
    
    var featuresListHtml = '';
    
    // Combine all features
    var allFeatures = [];
    if (costs.features1.length > 0) {
        allFeatures = allFeatures.concat(costs.features1);
    }
    if (costs.features2.length > 0) {
        allFeatures = allFeatures.concat(costs.features2);
    }
    if (costs.features3.length > 0) {
        allFeatures = allFeatures.concat(costs.features3);
    }
    
    if (allFeatures.length > 0) {
        // Use table format like product details
        featuresListHtml = '<table class="product_table" style="margin-top: 1em;">';
        featuresListHtml += '<tbody>';
        for (var i = 0; i < allFeatures.length; i++) {
            var featureKey = allFeatures[i];
            var featureName = featureNames[featureKey] || 'Unknown Feature';
            var cost = featurePrices[featureKey] || 0;
            featuresListHtml += '<tr>';
            featuresListHtml += '<td colspan="2">' + featureName + '</td>';
            featuresListHtml += '<td style="text-align:right;">$' + cost.toFixed(2) + '</td>';
            featuresListHtml += '</tr>';
        }
        featuresListHtml += '</tbody>';
        featuresListHtml += '</table>';
    }
    
    var featureDetailsEl = document.querySelector('.feature_details');
    if (featureDetailsEl) {
        if (allFeatures.length > 0) {
            featureDetailsEl.innerHTML = featuresListHtml;
            featureDetailsEl.style.display = 'block';
        } else {
            featureDetailsEl.style.display = 'none';
        }
    }

    //display costs
    document.getElementById('subtotal').textContent = '$' + costs.subtotal.toFixed(2);
    var featuresCostEl = document.getElementById('features_cost');
    if (featuresCostEl) {
        var featuresCostRow = featuresCostEl.closest('p');
        if (costs.featuresCost > 0) {
            featuresCostEl.textContent = '$' + costs.featuresCost.toFixed(2);
            if (featuresCostRow) {
                featuresCostRow.style.display = 'flex';
            }
        } else {
            if (featuresCostRow) {
                featuresCostRow.style.display = 'none';
            }
        }
    }
    document.getElementById('shipping').textContent = '$' + costs.shippingCost.toFixed(2);
    document.getElementById('tax').textContent = '$' + costs.tax.toFixed(2);
    document.getElementById('total').textContent = '$' + costs.total.toFixed(2);
    
    //fill the hidden fields for form submission
    document.getElementById('hidden_firstName').value = sessionStorage.firstName;
    document.getElementById('hidden_lastName').value = sessionStorage.lastName;
    document.getElementById('hidden_phone').value = sessionStorage.phone;
    document.getElementById('hidden_email').value = sessionStorage.email;
    document.getElementById('hidden_address').value = sessionStorage.address;
    document.getElementById('hidden_suburb').value = sessionStorage.suburb;
    document.getElementById('hidden_state').value = sessionStorage.state;
    document.getElementById('hidden_postcode').value = sessionStorage.postcode;
    document.getElementById('hidden_contact').value = sessionStorage.contact;
    document.getElementById('hidden_comment').value = sessionStorage.comment || '';
    
    //fill product range selection and quantity
    document.getElementById('hidden_product_range').value = sessionStorage.productRange || '';
    document.getElementById('hidden_quantity').value = sessionStorage.quantity || '0';
    
    //fill features
    document.getElementById('hidden_product1_features').value = sessionStorage.features1 || '';
    document.getElementById('hidden_product2_features').value = sessionStorage.features2 || '';
    document.getElementById('hidden_product3_features').value = sessionStorage.features3 || '';
}

//cancel order (clear the info in sessionStorage and return to homepage)
function cancelOrder() {
    sessionStorage.clear();
    window.location.href = 'index.php';
}

//validate payment form
function validatePaymentForm() {
    var errMsg = "";
    var result = true;

    var cardType = document.getElementById('card_type').value;
    var cardName = document.getElementById('card_name').value;
    var cardNumber = document.getElementById('card_number').value.replace(/\s/g, '');
    var cardExpiry = document.getElementById('card_expiry').value;
    var cardCvv = document.getElementById('card_cvv').value;

    //card type (required)
    if (cardType == "") {
        errMsg = errMsg + "Please select the credit card type.\n";
        result = false;
    }

    //card name (required, max 40 characters, alphabetic characters and spaces only)
    if (cardName == "") {
        errMsg = errMsg + "Please enter the cardholder name.\n";
        result = false;
    }
    else if (cardName.length > 40) {
        errMsg = errMsg + "Cardholder name must be less than 40 characters.\n";
        result = false;
    }
    else if (!cardName.match(/^[a-zA-Z\s]+$/)) {
        errMsg = errMsg + "Cardholder name must only contain alphabetic characters and spaces.\n";
        result = false;
    }

    //card number (required, 15-16 digits)
    if (cardNumber == "") {
        errMsg = errMsg + "Please enter your credit card number.\n";
        result = false;
    }
    else if (!cardNumber.match(/^\d{15,16}$/)) {
        errMsg = errMsg + "Credit card number must be 15 or 16 digits.\n";
        result = false;
    }
    else {
        var tempMsg = checkCardNumber(cardType, cardNumber);
        if (tempMsg != "") {
            errMsg = errMsg + tempMsg;
            result = false;
        }
    }

    //expiry date (required, MM/YY format where MM is 01-12 and YY >= 25)
    if (cardExpiry == "") {
        errMsg = errMsg + "Please enter the expiry date.\n";
        result = false;
    }
    else if (!cardExpiry.match(/^(0[1-9]|1[0-2])\/(\d{2})$/)) {
        errMsg = errMsg + "Expiry date must be in MM/YY format where MM is 01-12 and YY is two digits (e.g., 10/26).\n";
        result = false;
    }
    else {
        // Check if year is valid and not in the past
        var parts = cardExpiry.split('/');
        var month = parseInt(parts[0]);
        var year = parseInt(parts[1]);
        
        // Check year is at least 25
        if (year < 25) {
            errMsg = errMsg + "Card expiry year must be 25 or later (current year is 2025).\n";
            result = false;
        }
        else {
            var currentDate = new Date();
            var currentMonth = currentDate.getMonth() + 1; // JavaScript months are 0-11
            var currentYear = currentDate.getFullYear() % 100; // Get last 2 digits
            
            if (year < currentYear || (year === currentYear && month < currentMonth)) {
                errMsg = errMsg + "Card expiry date cannot be in the past.\n";
                result = false;
            }
        }
    }

    //CVV (required, 3 or 4 digits)
    if (cardCvv == "") {
        errMsg = errMsg + "Please enter the CVV.\n";
        result = false;
    }
    else {
        var tempMsg = checkCVV(cardType, cardCvv);
        if (tempMsg != "") {
            errMsg = errMsg + tempMsg;
            result = false;
        }
    }

    if (errMsg != "") {
        alert(errMsg);
    }
    return result;
}

//match credit card type and card number
function checkCardNumber(cardType, cardNumber) {
    var errMsg = "";
    switch(cardType) {
        case 'Visa':
            if (!cardNumber.match(/^4\d{15}$/)) {
                errMsg = "Visa cards must be 16 digits and start with 4.\n";
            }
            break;
        case 'Mastercard':
            if (!cardNumber.match(/^5[1-5]\d{14}$/)) {
                errMsg = "Mastercard must be 16 digits and start with 51-55.\n";
            }
            break;
        case 'Amex':
            if (!cardNumber.match(/^3[47]\d{13}$/)) {
                errMsg = "American Express must be 15 digits and start with 34 or 37.\n";
            }
            break;
        default:
            errMsg = "Please select a valid card type.\n";
    }
    return errMsg;
}

//CVV (required, 3 digits)
function checkCVV(cardType, cardCvv) {
    var errMsg = "";
    if (!cardCvv.match(/^\d{3}$/)) {
        errMsg = "CVV must be exactly 3 digits.\n";
    }
    return errMsg;
}

window.onload = init;