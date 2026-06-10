<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>

    </header>

    <main role="main">
        <section>
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-container">
                            <form id="registrationForm" method="post">
                                <div class="form-banner p-0">
                                    <img src="images/form_banner.jpg" alt="form-banner" class="img-fluid">
                                </div>

                                <!-- PAGE 1: Personal Details -->
                                <div class="container p-4" id="form-data-pg1">

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-heading bg-primary text-white text-center mb-3">
                                                <h4 class="p-2">Personal Details</h4>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="full-name d-flex justify-content-center align-items-start flex-column">
                                                <label for="full_name">Full Name*</label>
                                                <input type="text" id="full_name" class="w-100" name="full_name" pattern="^[a-zA-Z\s.]+$" placeholder="John Doe" title="Only letters, spaces, and periods are allowed." required>
                                                <span class="error-message" style="color: red; font-size: 0.85em; min-height: 1.2em;"></span>
                                                <i>Note* - Special Characters are not Allowed.</i>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="company-name d-flex justify-content-center align-items-start flex-column">
                                                <label for="company_name">Company Name*</label>
                                                <input type="text" id="company_name" name="company_name" class="w-100" pattern="^[a-zA-Z0-9\s.&-]+$" placeholder="Acme Corp" title="Letters, numbers, spaces, periods, ampersands, and hyphens allowed." required>
                                                <span class="error-message" style="color: red; font-size: 0.85em; min-height: 1.2em;"></span>
                                                <i>Note* - Special Characters are not Allowed.</i>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="email-id d-flex justify-content-center align-items-start flex-column mt-2">
                                                <label for="email_id">Email ID*</label>
                                                <input type="email" id="email_id" name="email_id" class="w-100" placeholder="name@example.com" required>
                                                <span class="error-message" style="color: red; font-size: 0.85em; min-height: 1.2em;"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="country-code d-flex justify-content-center align-items-start flex-column mt-2">
                                                <label for="countryCode">Country Code*</label>
                                                <select id="countryCode" name="countryCode" class="p-1 w-100" required>
                                                    <option value="">Select Code</option>
                                                    <option value="+93">+93 - Afghanistan</option>
                                                    <option value="+355">+355 - Albania</option>
                                                    <option value="+213">+213 - Algeria</option>
                                                    <option value="+376">+376 - Andorra</option>
                                                    <option value="+244">+244 - Angola</option>
                                                    <option value="+54">+54 - Argentina</option>
                                                    <option value="+374">+374 - Armenia</option>
                                                    <option value="+61">+61 - Australia</option>
                                                    <option value="+43">+43 - Austria</option>
                                                    <option value="+994">+994 - Azerbaijan</option>
                                                    <option value="+973">+973 - Bahrain</option>
                                                    <option value="+880">+880 - Bangladesh</option>
                                                    <option value="+375">+375 - Belarus</option>
                                                    <option value="+32">+32 - Belgium</option>
                                                    <option value="+975">+975 - Bhutan</option>
                                                    <option value="+55">+55 - Brazil</option>
                                                    <option value="+1">+1 - Canada</option>
                                                    <option value="+86">+86 - China</option>
                                                    <option value="+57">+57 - Colombia</option>
                                                    <option value="+385">+385 - Croatia</option>
                                                    <option value="+420">+420 - Czech Republic</option>
                                                    <option value="+45">+45 - Denmark</option>
                                                    <option value="+20">+20 - Egypt</option>
                                                    <option value="+372">+372 - Estonia</option>
                                                    <option value="+251">+251 - Ethiopia</option>
                                                    <option value="+358">+358 - Finland</option>
                                                    <option value="+33">+33 - France</option>
                                                    <option value="+49">+49 - Germany</option>
                                                    <option value="+91">+91 - India</option>
                                                    <option value="+62">+62 - Indonesia</option>
                                                    <option value="+98">+98 - Iran</option>
                                                    <option value="+964">+964 - Iraq</option>
                                                    <option value="+353">+353 - Ireland</option>
                                                    <option value="+972">+972 - Israel</option>
                                                    <option value="+39">+39 - Italy</option>
                                                    <option value="+81">+81 - Japan</option>
                                                    <option value="+254">+254 - Kenya</option>
                                                    <option value="+965">+965 - Kuwait</option>
                                                    <option value="+60">+60 - Malaysia</option>
                                                    <option value="+52">+52 - Mexico</option>
                                                    <option value="+977">+977 - Nepal</option>
                                                    <option value="+31">+31 - Netherlands</option>
                                                    <option value="+234">+234 - Nigeria</option>
                                                    <option value="+47">+47 - Norway</option>
                                                    <option value="+92">+92 - Pakistan</option>
                                                    <option value="+63">+63 - Philippines</option>
                                                    <option value="+48">+48 - Poland</option>
                                                    <option value="+351">+351 - Portugal</option>
                                                    <option value="+974">+974 - Qatar</option>
                                                    <option value="+40">+40 - Romania</option>
                                                    <option value="+966">+966 - Saudi Arabia</option>
                                                    <option value="+65">+65 - Singapore</option>
                                                    <option value="+27">+27 - South Africa</option>
                                                    <option value="+82">+82 - South Korea</option>
                                                    <option value="+34">+34 - Spain</option>
                                                    <option value="+94">+94 - Sri Lanka</option>
                                                    <option value="+46">+46 - Sweden</option>
                                                    <option value="+41">+41 - Switzerland</option>
                                                    <option value="+66">+66 - Thailand</option>
                                                    <option value="+90">+90 - Turkey</option>
                                                    <option value="+971">+971 - United Arab Emirates</option>
                                                    <option value="+44">+44 - United Kingdom</option>
                                                    <option value="+1">+1 - United States</option>
                                                    <option value="+84">+84 - Vietnam</option>
                                                </select>
                                                <span class="error-message" style="color: red; font-size: 0.85em; min-height: 1.2em;"></span>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="mob-num d-flex justify-content-center align-items-start flex-column mt-2">
                                                <label for="mob_num">Mobile Number*</label>
                                                <input max="10" type="tel" id="mob_num" name="mob_num" class="w-100" maxlength="10" minlength="10" pattern="[0-9]{10}" placeholder="9890280123" required>
                                                <span class="error-message" style="color: red; font-size: 0.85em; min-height: 1.2em;"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="country-name d-flex justify-content-center align-items-start flex-column mt-2">
                                                <label for="country_name">Country*</label>
                                                <select id="country_name" name="country_name" class="p-1 w-100" required>
                                                    <option value="">Select Country</option>
                                                    <option value="Afghanistan">Afghanistan</option>
                                                    <option value="Albania">Albania</option>
                                                    <option value="Algeria">Algeria</option>
                                                    <option value="Andorra">Andorra</option>
                                                    <option value="Angola">Angola</option>
                                                    <option value="Argentina">Argentina</option>
                                                    <option value="Armenia">Armenia</option>
                                                    <option value="Australia">Australia</option>
                                                    <option value="Austria">Austria</option>
                                                    <option value="Azerbaijan">Azerbaijan</option>
                                                    <option value="Bahrain">Bahrain</option>
                                                    <option value="Bangladesh">Bangladesh</option>
                                                    <option value="Belarus">Belarus</option>
                                                    <option value="Belgium">Belgium</option>
                                                    <option value="Bhutan">Bhutan</option>
                                                    <option value="Brazil">Brazil</option>
                                                    <option value="Canada">Canada</option>
                                                    <option value="China">China</option>
                                                    <option value="Colombia">Colombia</option>
                                                    <option value="Croatia">Croatia</option>
                                                    <option value="Czech Republic">Czech Republic</option>
                                                    <option value="Denmark">Denmark</option>
                                                    <option value="Egypt">Egypt</option>
                                                    <option value="Estonia">Estonia</option>
                                                    <option value="Ethiopia">Ethiopia</option>
                                                    <option value="Finland">Finland</option>
                                                    <option value="France">France</option>
                                                    <option value="Germany">Germany</option>
                                                    <option value="India">India</option>
                                                    <option value="Indonesia">Indonesia</option>
                                                    <option value="Iran">Iran</option>
                                                    <option value="Iraq">Iraq</option>
                                                    <option value="Ireland">Ireland</option>
                                                    <option value="Israel">Israel</option>
                                                    <option value="Italy">Italy</option>
                                                    <option value="Japan">Japan</option>
                                                    <option value="Kenya">Kenya</option>
                                                    <option value="Kuwait">Kuwait</option>
                                                    <option value="Malaysia">Malaysia</option>
                                                    <option value="Mexico">Mexico</option>
                                                    <option value="Nepal">Nepal</option>
                                                    <option value="Netherlands">Netherlands</option>
                                                    <option value="Nigeria">Nigeria</option>
                                                    <option value="Norway">Norway</option>
                                                    <option value="Pakistan">Pakistan</option>
                                                    <option value="Philippines">Philippines</option>
                                                    <option value="Poland">Poland</option>
                                                    <option value="Portugal">Portugal</option>
                                                    <option value="Qatar">Qatar</option>
                                                    <option value="Romania">Romania</option>
                                                    <option value="Saudi Arabia">Saudi Arabia</option>
                                                    <option value="Singapore">Singapore</option>
                                                    <option value="South Africa">South Africa</option>
                                                    <option value="South Korea">South Korea</option>
                                                    <option value="Spain">Spain</option>
                                                    <option value="Sri Lanka">Sri Lanka</option>
                                                    <option value="Sweden">Sweden</option>
                                                    <option value="Switzerland">Switzerland</option>
                                                    <option value="Thailand">Thailand</option>
                                                    <option value="Turkey">Turkey</option>
                                                    <option value="United Arab Emirates">United Arab Emirates</option>
                                                    <option value="United Kingdom">United Kingdom</option>
                                                    <option value="United States">United States</option>
                                                    <option value="Vietnam">Vietnam</option>
                                                </select>
                                                <span class="error-message" style="color: red; font-size: 0.85em; min-height: 1.2em;"></span>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="state-name d-flex justify-content-center align-items-start flex-column mt-2">
                                                <label for="state_name">State*</label>
                                                <input type="text" id="state_name" name="state_name" class="w-100" required>
                                                <span class="error-message" style="color: red; font-size: 0.85em; min-height: 1.2em;"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="city-name d-flex justify-content-center align-items-start flex-column mt-2">
                                                <label for="city_name">City*</label>
                                                <input type="text" id="city_name" name="city_name" class="w-100" required>
                                                <span class="error-message" style="color: red; font-size: 0.85em; min-height: 1.2em;"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="next-btn mt-3 d-flex justify-content-center">
                                                <a href="" id="pg1-next" class="btn btn-primary w-50">Next</a>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <!-- PAGE 2: Profession Radio Selection -->
                                <div class="container p-3 hidden" id="form-data-pg2">

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-heading bg-primary text-white text-center mb-3">
                                                <h4 class="p-2">Which of the following best describes you or your professional representation?</h4>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Wrapped in a radio-group-container wrapper for easy target mapping -->
                                    <div class="radio-group-container">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="profession-check d-flex justify-content-center align-items-start flex-column">
                                                    <div class="d-flex">
                                                        <input type="radio" name="profession" id="prof-dentist" value="Dentist">
                                                        &nbsp;&nbsp;
                                                        <label for="prof-dentist">Dentist or Dental Professional</label>
                                                    </div>
                                                    <div class="d-flex">
                                                        <input type="radio" name="profession" id="prof-trader" value="Trader">
                                                        &nbsp;&nbsp;
                                                        <label for="prof-trader">Dental Trader or Distributor</label>
                                                    </div>
                                                    <div class="d-flex">
                                                        <input type="radio" name="profession" id="prof-academic" value="Academic">
                                                        &nbsp;&nbsp;
                                                        <label for="prof-academic">Academic Personnel</label>
                                                    </div>
                                                    <div class="d-flex">
                                                        <input type="radio" name="profession" id="prof-pharmacist" value="Pharmacist">
                                                        &nbsp;&nbsp;
                                                        <label for="prof-pharmacist">Pharmacist</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="profession-check d-flex justify-content-center align-items-start flex-column">
                                                    <div class="d-flex">
                                                        <input type="radio" name="profession" id="prof-hygienist" value="Hygienist">
                                                        &nbsp;&nbsp;
                                                        <label for="prof-hygienist">Dental Hygienist</label>
                                                    </div>
                                                    <div class="d-flex">
                                                        <input type="radio" name="profession" id="prof-technician" value="Technician">
                                                        &nbsp;&nbsp;
                                                        <label for="prof-technician">Dental Technician</label>
                                                    </div>
                                                    <div class="d-flex">
                                                        <input type="radio" name="profession" id="prof-association" value="Association">
                                                        &nbsp;&nbsp;
                                                        <label for="prof-association">Association</label>
                                                    </div>
                                                    <div class="d-flex flex-column">
                                                        <div class="d-flex align-items-center">
                                                            <input type="radio" name="profession" id="prof-others" value="Others">
                                                            &nbsp;&nbsp;
                                                            <label for="prof-others" class="mb-0">Others (Please specify)</label>
                                                        </div>

                                                        <!-- This conditional box starts hidden using Bootstrap's 'd-none' class -->
                                                        <div id="other-profession-container" class="d-none mt-2 pl-4">
                                                            <input type="text" id="other_profession" name="other_profession" class="form-control form-control-sm w-100" placeholder="Please specify your profession">
                                                            <span class="error-message" style="color: red; font-size: 0.85em; min-height: 1.2em; display: block;"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Placed unified group error message span below options -->
                                        <div class="text-center mt-2">
                                            <span class="error-message" style="color: red; font-size: 0.85em; min-height: 1.2em; display: block;"></span>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="nav-btns mt-3 d-flex justify-content-center align-items-center">
                                                <a href="" class="btn btn-primary w-100 m-2" id="pg2-prev">Prev</a>
                                                <a href="" class="btn btn-primary w-100 m-2" id="pg2-next">Next</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- PAGE 3: Terms & Agreement -->
                                <div class="container p-3 hidden" id="form-data-pg3">

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-heading bg-primary text-white text-center mb-3">
                                                <h4 class="p-2">The personal data you provide will be used to register you for the event. By completing this registration form, you accept the below condition</h4>
                                            </div>

                                            <div class="agreement d-flex justify-content-center align-items-center">
                                                <input type="checkbox" name="agreement" id="agreement">&nbsp;&nbsp;
                                                <label for="agreement">Yes, I understand that my information will be utilised in order to process my registration and can be further used by Messe Duesseldorf India.</label>
                                                <br>
                                            </div>
                                            <span class="error-message" style="color: red; font-size: 0.85em; min-height: 1.2em; display: block;"></span>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="nav-btn mt-3 d-flex justify-content-center align-items-center">
                                                <a href="" class="btn btn-primary w-100 m-2" id="pg3-prev">Prev</a>
                                                <button type="submit" name="save_registration" class="btn btn-primary w-100 m-2">Submit</button>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </form>

                            <div id="formAlert" style="display: none; padding: 12px; margin-top: 15px; border-radius: 4px; font-weight: bold;">
                            </div>
                            
                            <div id="result-container" style="display:none; margin-top:20px;padding: 20px">

                                <h2 id="success-message"></h2>

                                <p>
                                    Registration ID:
                                    <span id="registration-id"></span>
                                </p>

                                <img id="qr-image" src="" alt="QR Code" width="200">

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script src="js/main.js"></script>
    <!-- <script src="js/qrCode.js"></script> -->
</body>

</html>