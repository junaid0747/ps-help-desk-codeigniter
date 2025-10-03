<div class="mdc-layout-grid__cell--span-12" id="customerFormContainer" style="display:none;">
    <div class="mdc-card">
        <h6 class="card-title">Create End-user Login</h6>
        <input type="hidden" id="text-field-type-input" value="add">
        <input type="hidden" id="text-field-cid-input" value="">
        <div class="mdc-layout-grid__inner">
            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-6-desktop">
                <div class="mdc-text-field mdc-text-field--outlined">
                    <input class="mdc-text-field__input" type="text" id="text-field-name-input">
                    <div class="mdc-notched-outline mdc-notched-outline--upgraded">
                        <div class="mdc-notched-outline__leading"></div>
                        <div class="mdc-notched-outline__notch" style="">
                            <label for="text-field-hero-input" class="mdc-floating-label" style="">Name</label>
                        </div>
                        <div class="mdc-notched-outline__trailing"></div>
                    </div>
                </div>
            </div>
            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-6-desktop d-none">
                <div class="mdc-text-field mdc-text-field--outlined">
                    <input class="mdc-text-field__input" type="tel" id="text-field-phone-input">
                    <div class="mdc-notched-outline mdc-notched-outline--upgraded">
                        <div class="mdc-notched-outline__leading"></div>
                        <div class="mdc-notched-outline__notch" style="">
                            <label for="text-field-hero-input" class="mdc-floating-label" style="">Phone</label>
                        </div>
                        <div class="mdc-notched-outline__trailing"></div>
                    </div>
                </div>
            </div>
            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-6-desktop">
                <div class="mdc-text-field mdc-text-field--outlined">
                    <input class="mdc-text-field__input" type="text" id="text-field-cutomerno-input">
                    <div class="mdc-notched-outline mdc-notched-outline--upgraded">
                        <div class="mdc-notched-outline__leading"></div>
                        <div class="mdc-notched-outline__notch" style="">
                            <label for="text-field-hero-input" class="mdc-floating-label" style="">End-user Number</label>
                        </div>
                        <div class="mdc-notched-outline__trailing"></div>
                    </div>
                </div>
            </div>
            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-6-desktop">
                <div class="mdc-text-field mdc-text-field--outlined">
                    <input class="mdc-text-field__input" type="email" id="text-field-email-input">
                    <div class="mdc-notched-outline mdc-notched-outline--upgraded">
                        <div class="mdc-notched-outline__leading"></div>
                        <div class="mdc-notched-outline__notch" style="">
                            <label for="text-field-hero-input" class="mdc-floating-label" style="">Login Email</label>
                        </div>
                        <div class="mdc-notched-outline__trailing"></div>
                    </div>
                </div>
            </div>
            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-6-desktop">
                <div class="mdc-text-field mdc-text-field--outlined password-field">
                    <input class="mdc-text-field__input" type="password" id="text-field-password-input">
                    
                     <a  class="action toggle-password  justify-center items-center p-2" ><i class="ti-eye"></i></a>
                    <div class="mdc-notched-outline mdc-notched-outline--upgraded">
                        <div class="mdc-notched-outline__leading"></div>
                        <div class="mdc-notched-outline__notch">
                            <label for="text-field-password-input" class="mdc-floating-label">Login Password</label>
                        </div>
                        <div class="mdc-notched-outline__trailing"></div>
                    </div>
                </div>

            </div>

            <div class="mdc-layout-grid__cell stretch-card mdc-layout-grid__cell--span-12-desktop">
                <button class="mdc-button mdc-button--raised filled-button--dark mdc-ripple-upgraded" style="--mdc-ripple-fg-size:56px; --mdc-ripple-fg-scale:1.96936; --mdc-ripple-fg-translate-start:34.8px, -6.79999px; --mdc-ripple-fg-translate-end:18.8px, -10px;" id="cancelSave">
                    Cancel
                </button>
                <button class="mdc-button mdc-button--unelevated filled-button--success mdc-ripple-upgraded" style="--mdc-ripple-fg-size:56px; --mdc-ripple-fg-scale:1.96936; --mdc-ripple-fg-translate-start:34.8px, -6.79999px; --mdc-ripple-fg-translate-end:18.8px, -10px; margin: 0 0 0 auto" id="saveCustomer">
                    Save
                </button>
                <img src="<?php echo base_url('assets/images/spinner.gif'); ?>" class="btn-loader d-none">
            </div>
        </div>
    </div>
</div>

<div class="alert alert-warning d-none" role="alert">
    <button type="button" class="close-alert">×</button>
    <p class='message'></p>
</div>
<div class="alert alert-success d-none" role="alert">
    <button type="button" class="close-alert">×</button>
    <p class='message'></p>
</div>

<script>
    $(document).on('click', '.toggle-password', function() {
            const input = $('#text-field-password-input');
            const type = input.attr('type') === 'password' ? 'text' : 'password';
            input.attr('type', type);

            // Optionally toggle icon class
            // $(this).toggleClass('ti-eye ti-eye-off');
        });
</script>